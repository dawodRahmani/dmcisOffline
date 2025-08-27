<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Spatie\DbDumper\Databases\MySql;
use ZipArchive;

class BackupService
{
    private const BACKUP_VERSION = '2.0';
    private const CHUNK_SIZE = 1000;
    private const SHARED_HOSTING_CHUNK_SIZE = 250; // Smaller chunks for shared hosting
    private const MAX_BACKUP_AGE_DAYS = 30;
    
    private bool $isSharedHosting = false;
    private int $currentChunkSize;
    private array $errors = [];
    
    public function createBackup(): array
    {
        // Reset errors for new backup
        $this->errors = [];
        
        // Detect server environment
        $this->detectServerEnvironment();
        
        $timestamp = now()->format('Y-m-d-H-i-s');
        $backupDir = storage_path('app/backups');
        
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        
        // Clean old backups first
        $this->cleanOldBackups();
        
        $backupPath = "$backupDir/backup-$timestamp.zip";
        $tempDir = "$backupDir/temp-$timestamp";
        
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        
        try {
            // Create comprehensive backup with validation
            $manifest = $this->createBackupManifest();
            $this->createDatabaseBackup($tempDir, $manifest);
            $this->createFilesBackup($tempDir);
            $this->createConfigBackup($tempDir);
            
            // Create final ZIP with validation
            $zipInfo = $this->createValidatedZip($tempDir, $backupPath, $manifest);
            
            // Cleanup temp directory
            File::deleteDirectory($tempDir);
            
            Log::info('Backup created successfully', $zipInfo);
            
            return $zipInfo;
            
        } catch (Exception $e) {
            // Track error
            $this->errors[] = [
                'type' => 'backup_creation',
                'error' => $e->getMessage(),
                'timestamp' => now()->toDateTimeString(),
            ];
            
            // Cleanup on failure
            if (File::exists($backupPath)) {
                File::delete($backupPath);
            }
            if (File::isDirectory($tempDir)) {
                File::deleteDirectory($tempDir);
            }
            
            Log::error('Backup creation failed: ' . $e->getMessage());
            throw $e;
        }
    }
    
    private function cleanOldBackups(): void
    {
        $backupDir = storage_path('app/backups');
        $cutoffDate = now()->subDays(self::MAX_BACKUP_AGE_DAYS);
        
        if (!is_dir($backupDir)) {
            return;
        }
        
        $files = File::files($backupDir);
        foreach ($files as $file) {
            if (str_ends_with($file->getFilename(), '.zip') && 
                $file->getMTime() < $cutoffDate->timestamp) {
                File::delete($file->getPathname());
                Log::info('Deleted old backup: ' . $file->getFilename());
            }
        }
    }
    
    private function createBackupManifest(): array
    {
        $connection = config('database.default');
        $config = config("database.connections.$connection");
        
        return [
            'version' => self::BACKUP_VERSION,
            'created_at' => now()->toISOString(),
            'laravel_version' => app()->version(),
            'php_version' => PHP_VERSION,
            'database' => [
                'type' => $connection,
                'name' => $config['database'],
                'charset' => $config['charset'] ?? 'utf8mb4',
                'collation' => $config['collation'] ?? 'utf8mb4_unicode_ci',
            ],
            'tables' => $this->getTableInfo(),
            'checksums' => [],
        ];
    }
    
    private function getTableInfo(): array
    {
        $tables = [];
        $tableNames = DB::select('SHOW TABLES');
        $database = config('database.connections.'.config('database.default').'.database');
        $tableColumn = "Tables_in_$database";
        
        foreach ($tableNames as $table) {
            $tableName = $table->$tableColumn;
            $count = DB::table($tableName)->count();
            $tables[$tableName] = [
                'row_count' => $count,
                'created_at' => now()->toISOString(),
            ];
        }
        
        return $tables;
    }
    
    private function createDatabaseBackup(string $tempDir, array &$manifest): void
    {
        $sqlFile = "$tempDir/database.sql";
        
        // On shared hosting, skip mysqldump and use manual backup directly
        if ($this->isSharedHosting) {
            Log::info('Using manual backup method due to shared hosting restrictions');
            $this->createManualDatabaseBackup($sqlFile, $manifest);
        } else {
            try {
                // Try mysqldump first on dedicated servers
                $this->createMysqlDump($sqlFile);
            } catch (Exception $e) {
                Log::warning('Mysqldump failed, using manual backup: ' . $e->getMessage());
                // Fallback to manual backup
                $this->createManualDatabaseBackup($sqlFile, $manifest);
            }
        }
        
        // Validate the SQL file
        if (!File::exists($sqlFile) || File::size($sqlFile) < 100) {
            throw new Exception('Database backup file is empty or corrupted');
        }
        
        $manifest['checksums']['database.sql'] = hash_file('sha256', $sqlFile);
    }
    
    private function createMysqlDump(string $sqlFile): void
    {
        $connection = config('database.default');
        $config = config("database.connections.$connection");

        // Check if we can find mysqldump before proceeding
        $mysqldumpPath = $this->findMysqldumpPath();
        if (!$mysqldumpPath) {
            throw new Exception('mysqldump binary not found, will use manual backup method');
        }

        $dumper = MySql::create()
            ->setDbName($config['database'])
            ->setUserName($config['username'] ?? '')
            ->setPassword($config['password'] ?? '')
            ->setHost($config['host'] ?? 'localhost')
            ->setPort($config['port'] ?? 3306)
            ->addExtraOption('--single-transaction')
            ->addExtraOption('--routines')
            ->addExtraOption('--triggers')
            ->addExtraOption('--add-drop-table')
            ->addExtraOption('--disable-keys')
            ->addExtraOption('--extended-insert')
            ->addExtraOption('--hex-blob')
            ->addExtraOption('--complete-insert')
            ->addExtraOption('--lock-tables=false');

        $dumper->setDumpBinaryPath($mysqldumpPath);

        try {
            $dumper->dumpToFile($sqlFile);
        } catch (Exception $e) {
            // If mysqldump fails, throw exception to trigger fallback
            throw new Exception('mysqldump execution failed: ' . $e->getMessage());
        }
    }

    private function findMysqldumpPath(): ?string
    {
        // Skip mysqldump entirely on shared hosting
        if ($this->isSharedHosting) {
            Log::info('Shared hosting detected, skipping mysqldump search');
            return null;
        }

        if (PHP_OS_FAMILY === 'Windows') {
            $possiblePaths = [
                'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqldump.exe',
                'C:\Program Files\MySQL\MySQL Server 8.4\bin\mysqldump.exe',
                'C:\Program Files\MySQL\MySQL Server 9.0\bin\mysqldump.exe',
                'C:\Program Files (x86)\MySQL\MySQL Server 8.0\bin\mysqldump.exe',
                'C:\xampp\mysql\bin\mysqldump.exe',
                'C:\wamp64\bin\mysql\mysql8.0.31\bin\mysqldump.exe',
                'C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqldump.exe',
            ];

            foreach ($possiblePaths as $path) {
                if (file_exists($path)) {
                    return $path;
                }
            }
        } else {
            // Check if shell_exec is available and enabled
            if (function_exists('shell_exec') && !in_array('shell_exec', explode(',', ini_get('disable_functions')))) {
                try {
                    $which = shell_exec('which mysqldump 2>/dev/null');
                    if ($which && file_exists(trim($which))) {
                        return trim($which);
                    }
                } catch (Exception $e) {
                    Log::warning('shell_exec failed: ' . $e->getMessage());
                }
            }
            
            // Fallback: Check common Linux paths manually
            $commonPaths = [
                '/usr/bin/mysqldump',
                '/usr/local/bin/mysqldump',
                '/opt/mysql/bin/mysqldump',
                '/usr/local/mysql/bin/mysqldump',
            ];
            
            foreach ($commonPaths as $path) {
                if (file_exists($path)) {
                    return $path;
                }
            }
        }
        
        return null;
    }
    
    private function detectServerEnvironment(): void
    {
        // Check if we're on shared hosting by looking for common restrictions
        $disabledFunctions = array_map('trim', explode(',', ini_get('disable_functions')));
        $restrictedFunctions = ['shell_exec', 'exec', 'system', 'passthru'];
        
        // Check both if functions are disabled OR don't exist
        $functionsUnavailable = false;
        foreach ($restrictedFunctions as $func) {
            if (!function_exists($func) || in_array($func, $disabledFunctions)) {
                $functionsUnavailable = true;
                break;
            }
        }
        
        $this->isSharedHosting = $functionsUnavailable;
        
        // Additional shared hosting indicators
        if (!$this->isSharedHosting) {
            // Check for other shared hosting indicators
            $memoryLimit = ini_get('memory_limit');
            $executionTime = ini_get('max_execution_time');
            
            if ($memoryLimit && (int)$memoryLimit < 128) {
                $this->isSharedHosting = true;
                Log::info("Low memory limit detected ($memoryLimit), assuming shared hosting");
            }
        }
        
        // Set appropriate chunk size based on environment
        $this->currentChunkSize = $this->isSharedHosting ? self::SHARED_HOSTING_CHUNK_SIZE : self::CHUNK_SIZE;
        
        if ($this->isSharedHosting) {
            Log::info('Detected shared hosting environment, using smaller chunks and fallback methods');
        } else {
            Log::info('Detected dedicated server environment, using optimized settings');
        }
    }

    private function createManualDatabaseBackup(string $sqlFile, array &$manifest): void
    {
        $connection = config('database.default');
        $config = config("database.connections.$connection");
        $database = $config['database'];

        $sqlContent = "-- DCMIS Database Backup\n";
        $sqlContent .= "-- Version: " . self::BACKUP_VERSION . "\n";
        $sqlContent .= "-- Date: " . now()->toDateTimeString() . "\n";
        $sqlContent .= "-- Laravel Version: " . app()->version() . "\n\n";
        $sqlContent .= "-- Disable foreign key checks and configure session\n";
        $sqlContent .= "SET FOREIGN_KEY_CHECKS = 0;\n";
        $sqlContent .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
        $sqlContent .= "SET AUTOCOMMIT = 0;\n";
        $sqlContent .= "START TRANSACTION;\n\n";

        // Get all tables in dependency order
        $tables = $this->getTablesInOrder();
        
        // For shared hosting, write to file progressively to manage memory
        if ($this->isSharedHosting) {
            file_put_contents($sqlFile, $sqlContent);
            
            foreach ($tables as $tableName) {
                try {
                    $tableContent = '';
                    $this->backupTable($tableName, $tableContent, $manifest);
                    file_put_contents($sqlFile, $tableContent, FILE_APPEND | LOCK_EX);
                    
                    // Force garbage collection on shared hosting
                    if (function_exists('gc_collect_cycles')) {
                        gc_collect_cycles();
                    }
                } catch (Exception $e) {
                    $this->errors[] = [
                        'type' => 'table_backup_shared',
                        'table' => $tableName,
                        'error' => $e->getMessage(),
                        'timestamp' => now()->toDateTimeString(),
                    ];
                    Log::error("Failed to backup table $tableName: " . $e->getMessage());
                    throw new Exception("Backup failed at table $tableName: " . $e->getMessage());
                }
            }
            
            $footer = "\n-- Re-enable foreign key checks\n";
            $footer .= "SET FOREIGN_KEY_CHECKS = 1;\n";
            $footer .= "COMMIT;\n";
            file_put_contents($sqlFile, $footer, FILE_APPEND | LOCK_EX);
        } else {
            // Regular backup for dedicated servers
            foreach ($tables as $tableName) {
                try {
                    $this->backupTable($tableName, $sqlContent, $manifest);
                } catch (Exception $e) {
                    $this->errors[] = [
                        'type' => 'table_backup_dedicated',
                        'table' => $tableName,
                        'error' => $e->getMessage(),
                        'timestamp' => now()->toDateTimeString(),
                    ];
                    Log::error("Failed to backup table $tableName: " . $e->getMessage());
                    throw new Exception("Backup failed at table $tableName: " . $e->getMessage());
                }
            }

            $sqlContent .= "\n-- Re-enable foreign key checks\n";
            $sqlContent .= "SET FOREIGN_KEY_CHECKS = 1;\n";
            $sqlContent .= "COMMIT;\n";

            file_put_contents($sqlFile, $sqlContent);
        }
    }
    
    private function getTablesInOrder(): array
    {
        $database = config('database.connections.'.config('database.default').'.database');
        $tables = DB::select('SHOW TABLES');
        $tableColumn = "Tables_in_$database";
        
        $allTables = [];
        foreach ($tables as $table) {
            $allTables[] = $table->$tableColumn;
        }
        
        // Sort tables to handle dependencies (put reference tables first)
        $priorityTables = [
            'users', 'roles', 'permissions', 'model_has_permissions', 
            'model_has_roles', 'role_has_permissions', 'patients', 
            'services', 'laboratories'
        ];
        
        $sortedTables = [];
        
        // Add priority tables first
        foreach ($priorityTables as $priorityTable) {
            if (in_array($priorityTable, $allTables)) {
                $sortedTables[] = $priorityTable;
            }
        }
        
        // Add remaining tables
        foreach ($allTables as $table) {
            if (!in_array($table, $sortedTables)) {
                $sortedTables[] = $table;
            }
        }
        
        return $sortedTables;
    }
    
    private function backupTable(string $tableName, string &$sqlContent, array &$manifest): void
    {
        // Skip certain system tables
        if (in_array($tableName, ['migrations', 'telescope_entries', 'telescope_entries_tags', 'telescope_monitoring'])) {
            return;
        }

        // Get table structure
        $createTable = DB::select("SHOW CREATE TABLE `$tableName`")[0];
        $sqlContent .= "\n-- Table structure for `$tableName`\n";
        $sqlContent .= "DROP TABLE IF EXISTS `$tableName`;\n";
        $sqlContent .= $createTable->{'Create Table'} . ";\n\n";

        // Get table data in chunks
        $totalRows = DB::table($tableName)->count();
        if ($totalRows > 0) {
            $sqlContent .= "-- Dumping data for table `$tableName`\n";
            $sqlContent .= "-- Total rows: $totalRows\n";
            
            $chunks = ceil($totalRows / $this->currentChunkSize);
            
            for ($chunk = 0; $chunk < $chunks; $chunk++) {
                $offset = $chunk * $this->currentChunkSize;
                $rows = DB::table($tableName)->offset($offset)->limit($this->currentChunkSize)->get();
                
                if ($rows->count() > 0) {
                    $this->insertChunkData($tableName, $rows, $sqlContent);
                }
            }
            
            $sqlContent .= "\n";
        }
        
        // Track table in manifest
        $manifest['tables'][$tableName]['backup_completed'] = true;
    }
    
    private function insertChunkData(string $tableName, $rows, string &$sqlContent): void
    {
        $values = [];
        
        foreach ($rows as $row) {
            $rowData = [];
            foreach ((array)$row as $value) {
                if (is_null($value)) {
                    $rowData[] = 'NULL';
                } else {
                    // Properly escape values
                    $escaped = str_replace(
                        ["\\", "'", "\n", "\r", "\t"],
                        ["\\\\", "''", "\\n", "\\r", "\\t"],
                        $value
                    );
                    $rowData[] = "'$escaped'";
                }
            }
            $values[] = '(' . implode(',', $rowData) . ')';
        }
        
        if (!empty($values)) {
            $sqlContent .= "INSERT INTO `$tableName` VALUES\n";
            $sqlContent .= implode(",\n", $values) . ";\n";
        }
    }
    
    private function createFilesBackup(string $tempDir): void
    {
        $storagePath = storage_path('app/public');
        $filesDir = "$tempDir/storage";
        
        if (is_dir($storagePath)) {
            File::copyDirectory($storagePath, $filesDir);
        }
    }
    
    private function createConfigBackup(string $tempDir): void
    {
        $configData = [
            'app_name' => config('app.name'),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'app_url' => config('app.url'),
            'database_connection' => config('database.default'),
            'backup_created_by' => auth()->id() ?? 'system',
            'locale' => config('app.locale'),
            'timezone' => config('app.timezone'),
        ];
        
        file_put_contents("$tempDir/config.json", json_encode($configData, JSON_PRETTY_PRINT));
    }
    
    private function createValidatedZip(string $tempDir, string $backupPath, array $manifest): array
    {
        $zip = new ZipArchive;
        $result = $zip->open($backupPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        
        if ($result !== TRUE) {
            throw new Exception("Cannot create ZIP file: $backupPath (Error: $result)");
        }
        
        try {
            // Add manifest first
            $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT));
            
            // Add all files from temp directory
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($tempDir, RecursiveDirectoryIterator::SKIP_DOTS)
            );
            
            foreach ($files as $name => $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen($tempDir) + 1);
                    $zip->addFile($filePath, $relativePath);
                }
            }
            
            $zip->close();
            
            // Validate the created ZIP
            if (!File::exists($backupPath)) {
                throw new Exception('Backup ZIP file was not created');
            }
            
            $fileSize = File::size($backupPath);
            if ($fileSize < 1000) { // Minimum reasonable size
                throw new Exception('Backup ZIP file is too small, likely corrupted');
            }
            
            // Test ZIP integrity
            $testZip = new ZipArchive;
            if ($testZip->open($backupPath, ZipArchive::CHECKCONS) !== TRUE) {
                throw new Exception('Created backup ZIP is corrupted');
            }
            $testZip->close();
            
            return [
                'path' => $backupPath,
                'filename' => basename($backupPath),
                'size' => $fileSize,
                'size_formatted' => $this->formatBytes($fileSize),
                'created_at' => now()->toDateTimeString(),
                'version' => self::BACKUP_VERSION,
                'tables_count' => count($manifest['tables']),
                'checksum' => hash_file('sha256', $backupPath),
            ];
            
        } catch (Exception $e) {
            $zip->close();
            throw $e;
        }
    }
    
    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
    
    public function validateBackup(string $backupPath): array
    {
        // Reset errors for new validation
        $this->errors = [];
        
        if (!File::exists($backupPath)) {
            throw new Exception('Backup file does not exist');
        }
        
        $zip = new ZipArchive;
        if ($zip->open($backupPath, ZipArchive::CHECKCONS) !== TRUE) {
            throw new Exception('Backup file is corrupted or invalid ZIP');
        }
        
        // Check for required files
        $requiredFiles = ['manifest.json', 'database.sql'];
        $missingFiles = [];
        
        foreach ($requiredFiles as $requiredFile) {
            if ($zip->locateName($requiredFile) === false) {
                $missingFiles[] = $requiredFile;
            }
        }
        
        if (!empty($missingFiles)) {
            $zip->close();
            throw new Exception('Invalid backup: missing files - ' . implode(', ', $missingFiles));
        }
        
        // Validate manifest
        $manifestContent = $zip->getFromName('manifest.json');
        if (!$manifestContent) {
            $zip->close();
            throw new Exception('Cannot read backup manifest');
        }
        
        $manifest = json_decode($manifestContent, true);
        if (!$manifest || !isset($manifest['version'])) {
            $zip->close();
            throw new Exception('Invalid backup manifest');
        }
        
        $zip->close();
        
        return [
            'valid' => true,
            'version' => $manifest['version'],
            'created_at' => $manifest['created_at'] ?? 'unknown',
            'tables_count' => count($manifest['tables'] ?? []),
            'file_size' => File::size($backupPath),
        ];
    }
    
    public function getBackupProgress(): array
    {
        return [
            'error_count' => count($this->errors),
            'errors' => $this->errors,
        ];
    }

    private function addDirectoryToZip(string $dir, ZipArchive $zip, string $basePath): void
    {
        if (!is_dir($dir)) {
            return;
        }
        
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($files as $name => $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = $basePath . '/' . substr($filePath, strlen($dir) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
    }
}