<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\DB;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Spatie\DbDumper\Databases\MySql;
use ZipArchive;

class BackupService
{
    public function createBackup(): string
    {
        $timestamp = now()->format('Y-m-d-H-i-s');
        $backupDir = storage_path('app/backups');
        if (! is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        $backupPath = "$backupDir/backup-$timestamp.zip";
        $tempSql = "$backupDir/temp.sql";

        $connection = config('database.default');
        $config = config("database.connections.$connection");

        // Try to dump database with error handling
        try {
            $dumper = MySql::create()
                ->setDbName($config['database'])
                ->setUserName($config['username'] ?? '')
                ->setPassword($config['password'] ?? '')
                ->setHost($config['host'] ?? 'localhost')
                ->setPort($config['port'] ?? 3306);

            // Try to find mysqldump in common Windows locations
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
                        $dumper->setDumpBinaryPath($path);
                        break;
                    }
                }
            }

            $dumper->dumpToFile($tempSql);

        } catch (Exception $e) {
            // Fallback: Use Laravel's DB facade to create SQL dump
            $this->createManualDatabaseDump($tempSql);
        }

        $zip = new ZipArchive;
        if ($zip->open($backupPath, ZipArchive::CREATE) === true) {
            $zip->addFile($tempSql, 'database.sql');
            $this->addDirectoryToZip(storage_path('app/public'), $zip, 'storage');
            $zip->close();
        }

        @unlink($tempSql);

        return $backupPath;
    }

    private function createManualDatabaseDump(string $filePath): void
    {
        $connection = config('database.default');
        $config = config("database.connections.$connection");
        $database = $config['database'];

        $sqlContent = "-- Database backup created manually\n";
        $sqlContent .= '-- Date: '.now()->toDateTimeString()."\n\n";

        // Get all tables
        $tables = DB::select('SHOW TABLES');
        $tableColumn = "Tables_in_$database";

        foreach ($tables as $table) {
            $tableName = $table->$tableColumn;

            // Get table structure
            $createTable = DB::select("SHOW CREATE TABLE `$tableName`")[0];
            $sqlContent .= "\n-- Table structure for `$tableName`\n";
            $sqlContent .= "DROP TABLE IF EXISTS `$tableName`;\n";
            $sqlContent .= $createTable->{'Create Table'}.";\n\n";

            // Get table data
            $rows = DB::table($tableName)->get();
            if ($rows->count() > 0) {
                $sqlContent .= "-- Dumping data for table `$tableName`\n";
                $sqlContent .= "INSERT INTO `$tableName` VALUES\n";

                $values = [];
                foreach ($rows as $row) {
                    $rowData = array_map(function ($value) {
                        return is_null($value) ? 'NULL' : "'".addslashes($value)."'";
                    }, (array) $row);
                    $values[] = '('.implode(',', $rowData).')';
                }

                $sqlContent .= implode(",\n", $values).";\n\n";
            }
        }

        file_put_contents($filePath, $sqlContent);
    }

    private function addDirectoryToZip(string $dir, ZipArchive $zip, string $basePath): void
    {
        if (! is_dir($dir)) {
            return;
        }
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($files as $name => $file) {
            if (! $file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = $basePath.'/'.substr($filePath, strlen($dir) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
    }
}
