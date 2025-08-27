<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use ZipArchive;

class RestoreService
{
    private const CHUNK_SIZE = 500;
    private const MAX_STATEMENT_SIZE = 1048576; // 1MB
    private const SUPPORTED_VERSIONS = ['1.0', '2.0'];
    
    private array $restoredTables = [];
    private array $errors = [];
    private string $backupPath = '';
    private array $manifest = [];
    
    public function validateAndRestore(string $backupPath): array
    {
        $this->backupPath = $backupPath;
        $this->restoredTables = [];
        $this->errors = [];
        
        try {
            // Step 1: Validate backup file
            $validationResult = $this->validateBackupFile();
            
            // Step 2: Create database backup before restore
            $preRestoreBackup = $this->createPreRestoreBackup();
            
            // Step 3: Extract and prepare restore
            $extractPath = $this->extractBackup();
            
            try {
                // Step 4: Restore database with transaction safety
                $this->restoreDatabase($extractPath);
                
                // Step 5: Restore files
                $this->restoreFiles($extractPath);
                
                // Step 6: Validate restoration
                $this->validateRestoration();
                
                // Step 7: Clear caches and refresh application
                $this->refreshApplication();
                
                // Success - cleanup temp backup
                if (File::exists($preRestoreBackup)) {
                    File::delete($preRestoreBackup);
                }
                
                return [
                    'success' => true,
                    'message' => 'Backup restored successfully',
                    'tables_restored' => count($this->restoredTables),
                    'restored_tables' => $this->restoredTables,
                    'backup_version' => $this->manifest['version'] ?? 'unknown',
                    'restored_at' => now()->toDateTimeString(),
                ];
                
            } catch (Exception $e) {
                // Restore failed - rollback to pre-restore state
                Log::error('Restore failed, attempting rollback: ' . $e->getMessage());
                $this->rollbackRestore($preRestoreBackup);
                throw $e;
            } finally {
                // Always cleanup extraction directory
                if (File::isDirectory($extractPath)) {
                    File::deleteDirectory($extractPath);
                }
            }
            
        } catch (Exception $e) {
            Log::error('Restore process failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Restore failed: ' . $e->getMessage(),
                'errors' => $this->errors,
                'tables_restored' => $this->restoredTables,
            ];
        }
    }
    
    private function validateBackupFile(): array
    {
        if (!File::exists($this->backupPath)) {
            throw new Exception('Backup file does not exist');
        }
        
        $zip = new ZipArchive;
        $result = $zip->open($this->backupPath, ZipArchive::CHECKCONS);
        
        if ($result !== TRUE) {
            throw new Exception("Invalid or corrupted backup file (ZIP error: $result)");
        }
        
        // Check required files
        $requiredFiles = ['manifest.json', 'database.sql'];
        foreach ($requiredFiles as $file) {
            if ($zip->locateName($file) === false) {
                $zip->close();
                throw new Exception("Invalid backup: missing $file");
            }
        }
        
        // Validate manifest
        $manifestContent = $zip->getFromName('manifest.json');
        if (!$manifestContent) {
            $zip->close();
            throw new Exception('Cannot read backup manifest');
        }
        
        $this->manifest = json_decode($manifestContent, true);
        if (!$this->manifest || !isset($this->manifest['version'])) {
            $zip->close();
            throw new Exception('Invalid backup manifest format');
        }
        
        // Check version compatibility
        if (!in_array($this->manifest['version'], self::SUPPORTED_VERSIONS)) {
            $zip->close();
            throw new Exception('Unsupported backup version: ' . $this->manifest['version']);
        }
        
        $zip->close();
        
        return [
            'valid' => true,
            'version' => $this->manifest['version'],
            'created_at' => $this->manifest['created_at'] ?? 'unknown',
            'tables' => count($this->manifest['tables'] ?? []),
        ];
    }
    
    private function createPreRestoreBackup(): string
    {
        try {
            $backupService = new BackupService();
            $result = $backupService->createBackup();
            Log::info('Pre-restore backup created: ' . $result['filename']);
            return $result['path'];
        } catch (Exception $e) {
            Log::warning('Could not create pre-restore backup: ' . $e->getMessage());
            // Continue without pre-restore backup but log the risk
            return '';
        }
    }
    
    private function extractBackup(): string
    {
        $extractPath = storage_path('app/restore-temp-' . time());
        
        if (File::isDirectory($extractPath)) {
            File::deleteDirectory($extractPath);
        }
        
        File::makeDirectory($extractPath, 0755, true);
        
        $zip = new ZipArchive;
        if ($zip->open($this->backupPath) === TRUE) {
            $zip->extractTo($extractPath);
            $zip->close();
        } else {
            throw new Exception('Failed to extract backup file');
        }
        
        return $extractPath;
    }
    
    private function restoreDatabase(string $extractPath): void
    {
        $sqlFile = $extractPath . '/database.sql';
        
        if (!File::exists($sqlFile)) {
            throw new Exception('Database SQL file not found in backup');
        }
        
        $sqlContent = File::get($sqlFile);
        if (empty($sqlContent)) {
            throw new Exception('Database SQL file is empty');
        }
        
        Log::info('Starting database restore, SQL file size: ' . File::size($sqlFile));
        
        // Use a single transaction for the entire restore
        DB::beginTransaction();
        
        try {
            // Disable foreign key checks and configure session
            $this->configureRestoreSession();
            
            // Parse and execute SQL statements
            $statements = $this->parseSqlStatements($sqlContent);
            Log::info('Parsed ' . count($statements) . ' SQL statements');
            
            $this->executeSqlStatements($statements);
            
            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
            
            // Validate restored tables
            $this->validateRestoredTables();
            
            DB::commit();
            Log::info('Database restore completed successfully');
            
        } catch (Exception $e) {
            DB::rollback();
            DB::statement('SET FOREIGN_KEY_CHECKS = 1'); // Ensure foreign keys are re-enabled
            throw new Exception('Database restore failed: ' . $e->getMessage());
        }
    }
    
    private function configureRestoreSession(): void
    {
        $sessionConfig = [
            'SET FOREIGN_KEY_CHECKS = 0',
            'SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO"',
            'SET AUTOCOMMIT = 0',
            'SET SESSION sql_notes = 0',
            'SET SESSION unique_checks = 0',
            'SET SESSION time_zone = "+00:00"',
        ];
        
        foreach ($sessionConfig as $statement) {
            try {
                DB::statement($statement);
            } catch (Exception $e) {
                Log::warning("Failed to set session config: $statement - " . $e->getMessage());
            }
        }
    }
    
    private function parseSqlStatements(string $sql): array
    {
        // Clean the SQL content first
        $sql = $this->cleanSqlContent($sql);
        
        $statements = [];
        $currentStatement = '';
        $inQuotes = false;
        $inComment = false;
        $quoteChar = '';
        $length = strlen($sql);
        
        for ($i = 0; $i < $length; $i++) {
            $char = $sql[$i];
            $nextChar = ($i + 1 < $length) ? $sql[$i + 1] : '';
            $prevChar = ($i > 0) ? $sql[$i - 1] : '';
            
            // Handle comments
            if (!$inQuotes && $char === '-' && $nextChar === '-') {
                $inComment = true;
                continue;
            }
            
            if ($inComment && $char === "\n") {
                $inComment = false;
                continue;
            }
            
            if ($inComment) {
                continue;
            }
            
            // Handle quotes
            if (!$inQuotes && ($char === '"' || $char === "'" || $char === '`')) {
                $inQuotes = true;
                $quoteChar = $char;
            } elseif ($inQuotes && $char === $quoteChar && $prevChar !== '\\') {
                $inQuotes = false;
                $quoteChar = '';
            }
            
            $currentStatement .= $char;
            
            // End of statement
            if (!$inQuotes && $char === ';' && !$inComment) {
                $statement = trim($currentStatement);
                if (!empty($statement) && strlen($statement) > 5) {
                    // Skip certain problematic statements
                    if (!$this->shouldSkipStatement($statement)) {
                        $statements[] = $statement;
                    }
                }
                $currentStatement = '';
            }
        }
        
        // Add final statement if it doesn't end with semicolon
        $currentStatement = trim($currentStatement);
        if (!empty($currentStatement)) {
            if (!$this->shouldSkipStatement($currentStatement)) {
                $statements[] = $currentStatement;
            }
        }
        
        return $statements;
    }
    
    private function cleanSqlContent(string $sql): string
    {
        // Remove BOM if present
        $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);
        
        // Remove MySQL specific comments that might cause issues
        $sql = preg_replace('/\/\*![0-9]+.*?\*\/;?/', '', $sql);
        
        // Normalize line endings
        $sql = str_replace(["\r\n", "\r"], "\n", $sql);
        
        return $sql;
    }
    
    private function shouldSkipStatement(string $statement): bool
    {
        $statement = strtoupper(trim($statement));
        
        // Skip empty statements
        if (empty($statement)) {
            return true;
        }
        
        // Skip certain MySQL specific statements that might cause issues
        $skipPatterns = [
            'LOCK TABLES',
            'UNLOCK TABLES',
            'START TRANSACTION',
            'SET SQL_MODE',
            'SET FOREIGN_KEY_CHECKS',
            'SET AUTOCOMMIT',
            'COMMIT',
            'SET SESSION',
            'SET NAMES',
            'SET CHARACTER SET',
        ];
        
        foreach ($skipPatterns as $pattern) {
            if (str_starts_with($statement, $pattern)) {
                return true;
            }
        }
        
        return false;
    }
    
    private function executeSqlStatements(array $statements): void
    {
        $totalStatements = count($statements);
        $executedCount = 0;
        $errorCount = 0;
        
        foreach ($statements as $index => $statement) {
            try {
                // Skip overly large statements that might cause memory issues
                if (strlen($statement) > self::MAX_STATEMENT_SIZE) {
                    Log::warning("Skipping oversized statement at index $index");
                    continue;
                }
                
                DB::unprepared($statement);
                $executedCount++;
                
                // Track restored tables
                if (preg_match('/DROP TABLE IF EXISTS `(.+?)`/', $statement, $matches)) {
                    $tableName = $matches[1];
                    if (!in_array($tableName, $this->restoredTables)) {
                        $this->restoredTables[] = $tableName;
                    }
                }
                
                // Progress logging every 100 statements
                if (($index + 1) % 100 === 0) {
                    Log::info("Executed " . ($index + 1) . "/$totalStatements statements");
                }
                
            } catch (Exception $e) {
                $errorCount++;
                $this->errors[] = [
                    'statement_index' => $index,
                    'error' => $e->getMessage(),
                    'statement_preview' => substr($statement, 0, 100),
                ];
                
                Log::warning("SQL execution error at statement $index: " . $e->getMessage());
                
                // Continue with non-critical errors
                if ($this->isCriticalError($e->getMessage())) {
                    throw new Exception("Critical SQL error at statement $index: " . $e->getMessage());
                }
            }
        }
        
        Log::info("SQL execution completed. Executed: $executedCount, Errors: $errorCount, Total: $totalStatements");
        
        if ($errorCount > $totalStatements * 0.1) { // More than 10% errors
            throw new Exception("Too many SQL errors during restore: $errorCount out of $totalStatements");
        }
    }
    
    private function isCriticalError(string $errorMessage): bool
    {
        $criticalErrors = [
            'Access denied',
            'Unknown database',
            'Out of memory',
            'Disk full',
            'Connection lost',
        ];
        
        foreach ($criticalErrors as $criticalError) {
            if (str_contains($errorMessage, $criticalError)) {
                return true;
            }
        }
        
        return false;
    }
    
    private function validateRestoredTables(): void
    {
        if (empty($this->restoredTables)) {
            throw new Exception('No tables were restored');
        }
        
        // Check that essential tables exist and have data
        $essentialTables = ['users', 'patients', 'services'];
        foreach ($essentialTables as $table) {
            if (Schema::hasTable($table)) {
                $count = DB::table($table)->count();
                Log::info("Table $table has $count rows after restore");
            } else {
                throw new Exception("Essential table $table was not restored");
            }
        }
    }
    
    private function restoreFiles(string $extractPath): void
    {
        $sourceStorage = $extractPath . '/storage';
        
        if (!File::isDirectory($sourceStorage)) {
            Log::info('No storage files to restore');
            return;
        }
        
        $targetStorage = storage_path('app/public');
        
        // Backup current storage
        $backupStorage = storage_path('app/storage_backup_' . time());
        if (File::isDirectory($targetStorage)) {
            File::moveDirectory($targetStorage, $backupStorage);
        }
        
        try {
            // Copy restored files
            File::copyDirectory($sourceStorage, $targetStorage);
            
            // Create storage link if it doesn't exist
            if (!File::exists(public_path('storage'))) {
                Artisan::call('storage:link');
            }
            
            // Remove backup storage after successful restore
            if (File::isDirectory($backupStorage)) {
                File::deleteDirectory($backupStorage);
            }
            
            Log::info('Storage files restored successfully');
            
        } catch (Exception $e) {
            // Restore original storage on failure
            if (File::isDirectory($backupStorage)) {
                if (File::isDirectory($targetStorage)) {
                    File::deleteDirectory($targetStorage);
                }
                File::moveDirectory($backupStorage, $targetStorage);
            }
            throw new Exception('Failed to restore storage files: ' . $e->getMessage());
        }
    }
    
    private function validateRestoration(): void
    {
        try {
            // Check database connectivity
            DB::connection()->getPdo();
            
            // Verify essential data exists
            $userCount = DB::table('users')->count();
            $patientCount = DB::table('patients')->count();
            
            if ($userCount === 0) {
                throw new Exception('No users found after restore');
            }
            
            Log::info("Restoration validation passed. Users: $userCount, Patients: $patientCount");
            
        } catch (Exception $e) {
            throw new Exception('Restoration validation failed: ' . $e->getMessage());
        }
    }
    
    private function refreshApplication(): void
    {
        try {
            // Clear all caches
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            
            // Recache configurations
            Artisan::call('config:cache');
            
            Log::info('Application caches refreshed after restore');
            
        } catch (Exception $e) {
            Log::warning('Failed to refresh application caches: ' . $e->getMessage());
            // Not critical, continue
        }
    }
    
    private function rollbackRestore(string $preRestoreBackup): void
    {
        if (empty($preRestoreBackup) || !File::exists($preRestoreBackup)) {
            Log::error('Cannot rollback: pre-restore backup not available');
            return;
        }
        
        try {
            Log::info('Attempting to rollback to pre-restore state');
            $rollbackResult = $this->validateAndRestore($preRestoreBackup);
            
            if ($rollbackResult['success']) {
                Log::info('Rollback completed successfully');
                // Remove the temporary backup
                File::delete($preRestoreBackup);
            } else {
                Log::error('Rollback failed: ' . json_encode($rollbackResult));
            }
            
        } catch (Exception $e) {
            Log::error('Rollback process failed: ' . $e->getMessage());
        }
    }
    
    public function getRestoreProgress(): array
    {
        return [
            'tables_restored' => $this->restoredTables,
            'error_count' => count($this->errors),
            'errors' => $this->errors,
        ];
    }
}