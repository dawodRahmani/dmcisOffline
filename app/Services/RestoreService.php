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
            
            $databaseRestored = false;
            $filesRestored = false;
            $restoreErrors = [];
            
            try {
                // Step 4: Restore database with transaction safety
                Log::info('Starting database restoration');
                $this->restoreDatabase($extractPath);
                $databaseRestored = true;
                Log::info('Database restoration completed successfully');
                
                // Step 5: Restore files (non-critical - don't fail entire restore if this fails)
                try {
                    Log::info('Starting file restoration');
                    $fileRestoreResult = $this->restoreFiles($extractPath);
                    $filesRestored = true;
                    Log::info('File restoration completed successfully', $fileRestoreResult);
                } catch (Exception $fileException) {
                    Log::error('File restoration failed: ' . $fileException->getMessage(), [
                        'extract_path' => $extractPath,
                        'storage_path' => storage_path('app/public'),
                        'trace' => $fileException->getTraceAsString()
                    ]);
                    $restoreErrors[] = [
                        'type' => 'file_restoration_failed',
                        'error' => $fileException->getMessage(),
                        'critical' => false,
                        'details' => [
                            'extract_path' => $extractPath,
                            'storage_exists' => File::isDirectory(storage_path('app/public')),
                            'backup_storage_exists' => File::isDirectory($extractPath . '/storage'),
                        ]
                    ];
                    $this->errors = array_merge($this->errors, $restoreErrors);
                }
                
                // Step 6: Validate restoration (critical)
                Log::info('Validating restoration');
                $this->validateRestoration();
                
                // Step 7: Clear caches and refresh application (non-critical)
                try {
                    Log::info('Refreshing application caches');
                    $this->refreshApplication();
                } catch (Exception $cacheException) {
                    Log::warning('Cache refresh failed: ' . $cacheException->getMessage());
                    $restoreErrors[] = [
                        'type' => 'cache_refresh_failed',
                        'error' => $cacheException->getMessage(),
                        'critical' => false,
                    ];
                    $this->errors = array_merge($this->errors, $restoreErrors);
                }
                
                // Success - cleanup temp backup
                try {
                    if (File::exists($preRestoreBackup)) {
                        File::delete($preRestoreBackup);
                        Log::info('Pre-restore backup cleaned up');
                    }
                } catch (Exception $cleanupException) {
                    Log::warning('Failed to cleanup pre-restore backup: ' . $cleanupException->getMessage());
                }
                
                $message = 'Backup restored successfully';
                if (!$filesRestored) {
                    $message .= ' (database only - file restoration failed)';
                }
                if (!empty($restoreErrors)) {
                    $message .= '. Some non-critical operations failed - check logs for details.';
                }
                
                return [
                    'success' => true,
                    'message' => $message,
                    'tables_restored' => count($this->restoredTables),
                    'restored_tables' => $this->restoredTables,
                    'backup_version' => $this->manifest['version'] ?? 'unknown',
                    'restored_at' => now()->toDateTimeString(),
                    'database_restored' => $databaseRestored,
                    'files_restored' => $filesRestored,
                    'warnings' => $restoreErrors,
                ];
                
            } catch (Exception $e) {
                // Critical restore failed - rollback database if it was restored
                Log::error('Critical restore failure, attempting rollback: ' . $e->getMessage());
                
                if ($databaseRestored) {
                    Log::info('Database was restored, attempting rollback');
                    $this->rollbackRestore($preRestoreBackup);
                } else {
                    Log::info('Database was not restored, no rollback needed');
                }
                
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
    
    private function restoreFiles(string $extractPath): array
    {
        $sourceStorage = $extractPath . '/storage';
        
        if (!File::isDirectory($sourceStorage)) {
            Log::info('No storage files to restore - storage directory not found in backup');
            return [
                'status' => 'skipped',
                'reason' => 'No storage directory found in backup',
                'source_path' => $sourceStorage
            ];
        }
        
        $targetStorage = storage_path('app/public');
        $backupStorage = storage_path('app/storage_backup_' . time());
        
        Log::info('Starting file restoration', [
            'source' => $sourceStorage,
            'target' => $targetStorage,
            'backup' => $backupStorage,
            'source_exists' => File::isDirectory($sourceStorage),
            'target_exists' => File::isDirectory($targetStorage),
        ]);
        
        try {
            // Step 1: Create backup of current storage (if exists)
            if (File::isDirectory($targetStorage)) {
                Log::info('Backing up current storage directory');
                if (!File::moveDirectory($targetStorage, $backupStorage)) {
                    throw new Exception('Failed to backup current storage directory');
                }
            }
            
            // Step 2: Create target directory if it doesn't exist
            if (!File::isDirectory(dirname($targetStorage))) {
                File::makeDirectory(dirname($targetStorage), 0755, true);
            }
            
            // Step 3: Copy restored files with enhanced error handling
            Log::info('Copying storage files from backup');
            $this->copyDirectoryWithPermissions($sourceStorage, $targetStorage);
            
            // Step 4: Verify the copy was successful
            if (!File::isDirectory($targetStorage)) {
                throw new Exception('Storage directory was not created successfully');
            }
            
            // Step 5: Try to create storage link (non-critical - don't fail restore if this fails)
            try {
                $publicStoragePath = public_path('storage');
                if (!File::exists($publicStoragePath)) {
                    Log::info('Creating storage link');
                    Artisan::call('storage:link');
                    
                    // Verify the link was created
                    if (!File::exists($publicStoragePath)) {
                        Log::warning('Storage link creation appeared to fail');
                    }
                } else {
                    Log::info('Storage link already exists');
                }
            } catch (Exception $linkException) {
                // Don't fail the entire restore for storage link issues
                Log::warning('Storage link creation failed (non-critical): ' . $linkException->getMessage());
                $this->errors[] = [
                    'type' => 'storage_link_warning',
                    'error' => 'Storage link creation failed: ' . $linkException->getMessage(),
                    'critical' => false,
                ];
            }
            
            // Step 6: Cleanup backup storage after successful restore
            if (File::isDirectory($backupStorage)) {
                Log::info('Cleaning up storage backup');
                try {
                    File::deleteDirectory($backupStorage);
                } catch (Exception $cleanupException) {
                    Log::warning('Failed to cleanup storage backup: ' . $cleanupException->getMessage());
                    // Don't fail restore for cleanup issues
                }
            }
            
            Log::info('Storage files restored successfully');
            
            return [
                'status' => 'success',
                'source' => $sourceStorage,
                'target' => $targetStorage,
                'files_copied' => true,
                'storage_link_created' => File::exists(public_path('storage'))
            ];
            
        } catch (Exception $e) {
            Log::error('File restoration failed: ' . $e->getMessage());
            
            // Try to restore original storage on failure
            try {
                if (File::isDirectory($backupStorage)) {
                    Log::info('Attempting to restore original storage');
                    
                    // Remove the failed target directory
                    if (File::isDirectory($targetStorage)) {
                        File::deleteDirectory($targetStorage);
                    }
                    
                    // Restore the backup
                    if (!File::moveDirectory($backupStorage, $targetStorage)) {
                        Log::error('Failed to restore original storage directory');
                    } else {
                        Log::info('Original storage directory restored');
                    }
                }
            } catch (Exception $rollbackException) {
                Log::error('Rollback of storage files failed: ' . $rollbackException->getMessage());
                $this->errors[] = [
                    'type' => 'storage_rollback_failed',
                    'error' => $rollbackException->getMessage(),
                    'critical' => true,
                ];
            }
            
            throw new Exception('Failed to restore storage files: ' . $e->getMessage());
        }
    }
    
    private function copyDirectoryWithPermissions(string $source, string $destination): void
    {
        if (!File::isDirectory($source)) {
            throw new Exception("Source directory does not exist: $source");
        }
        
        Log::info('Starting directory copy', [
            'source' => $source,
            'destination' => $destination,
            'source_exists' => File::isDirectory($source),
            'dest_parent_exists' => File::isDirectory(dirname($destination)),
            'dest_parent_writable' => is_writable(dirname($destination))
        ]);
        
        // Create destination directory
        if (!File::exists($destination)) {
            if (!File::makeDirectory($destination, 0755, true)) {
                throw new Exception("Cannot create destination directory: $destination");
            }
        }
        
        // Verify destination is writable
        if (!is_writable($destination)) {
            throw new Exception("Destination directory is not writable: $destination");
        }
        
        // Get all files and directories from source
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );
        
        $filesCopied = 0;
        $directoriesCreated = 0;
        $errors = [];
        
        foreach ($iterator as $item) {
            $destinationPath = $destination . DIRECTORY_SEPARATOR . $iterator->getSubPathName();
            
            if ($item->isDir()) {
                // Create directory
                if (!File::isDirectory($destinationPath)) {
                    if (File::makeDirectory($destinationPath, 0755)) {
                        $directoriesCreated++;
                    } else {
                        $error = "Failed to create directory: $destinationPath";
                        Log::warning($error);
                        $errors[] = $error;
                    }
                }
            } else {
                // Copy file
                $sourceFile = $item->getRealPath();
                
                // Ensure destination directory exists
                $destDir = dirname($destinationPath);
                if (!File::isDirectory($destDir)) {
                    File::makeDirectory($destDir, 0755, true);
                }
                
                // Copy with error handling
                if (@copy($sourceFile, $destinationPath)) {
                    $filesCopied++;
                    // Set file permissions
                    @chmod($destinationPath, 0644);
                } else {
                    // Try alternative method
                    $content = @file_get_contents($sourceFile);
                    if ($content !== false) {
                        if (@file_put_contents($destinationPath, $content)) {
                            $filesCopied++;
                            @chmod($destinationPath, 0644);
                        } else {
                            $error = "Failed to copy file (alternative method): $sourceFile to $destinationPath";
                            Log::warning($error);
                            $errors[] = $error;
                        }
                    } else {
                        $error = "Failed to read source file: $sourceFile";
                        Log::warning($error);
                        $errors[] = $error;
                    }
                }
            }
        }
        
        Log::info('Directory copy completed', [
            'files_copied' => $filesCopied,
            'directories_created' => $directoriesCreated,
            'errors_count' => count($errors)
        ]);
        
        if (!empty($errors) && count($errors) > ($filesCopied * 0.1)) {
            // If more than 10% of files failed to copy, consider it a failure
            throw new Exception('Too many file copy errors: ' . count($errors) . ' errors out of ' . ($filesCopied + count($errors)) . ' files');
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
            Log::info('Starting application refresh after restore');
            
            // Clear caches safely - avoid clearing session-related caches during active session
            $safeClearCommands = [
                'view:clear' => 'View cache cleared',
                'route:clear' => 'Route cache cleared',
            ];
            
            foreach ($safeClearCommands as $command => $message) {
                try {
                    Artisan::call($command);
                    Log::info($message);
                } catch (Exception $e) {
                    Log::warning("Failed to run $command: " . $e->getMessage());
                }
            }
            
            // Handle config cache more carefully
            try {
                // Only clear config cache if we can immediately rebuild it
                Artisan::call('config:clear');
                Artisan::call('config:cache');
                Log::info('Configuration cache refreshed');
            } catch (Exception $e) {
                Log::warning('Failed to refresh config cache: ' . $e->getMessage());
                // Try to at least clear it so app doesn't use stale cache
                try {
                    Artisan::call('config:clear');
                } catch (Exception $clearException) {
                    Log::warning('Could not even clear config cache: ' . $clearException->getMessage());
                }
            }
            
            // Handle general cache more carefully - avoid clearing session cache
            try {
                // Clear application cache but preserve session data
                if (function_exists('cache')) {
                    // Clear specific cache tags if supported
                    \Cache::tags(['views', 'routes', 'config'])->flush();
                }
            } catch (Exception $e) {
                // Fallback to general cache clear
                try {
                    Artisan::call('cache:clear');
                } catch (Exception $cacheException) {
                    Log::warning('Failed to clear application cache: ' . $cacheException->getMessage());
                }
            }
            
            Log::info('Application caches refreshed after restore');
            
        } catch (Exception $e) {
            Log::warning('Failed to refresh application caches: ' . $e->getMessage());
            // Not critical, continue - don't fail the restore for cache issues
            $this->errors[] = [
                'type' => 'cache_refresh_warning',
                'error' => 'Cache refresh failed: ' . $e->getMessage(),
                'critical' => false,
            ];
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