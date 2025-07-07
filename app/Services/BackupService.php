<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Spatie\DbDumper\Databases\MySql;
use ZipArchive;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

class BackupService
{
    public function createBackup(): string
    {
        $timestamp = now()->format('Y-m-d-H-i-s');
        $backupDir = storage_path('app/backups');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        $backupPath = "$backupDir/backup-$timestamp.zip";
        $tempSql = "$backupDir/temp.sql";

        $connection = config('database.default');
        $config = config("database.connections.$connection");

        // attempt to dump database using spatie/db-dumper
        MySql::create()
            ->setDbName($config['database'])
            ->setUserName($config['username'] ?? '')
            ->setPassword($config['password'] ?? '')
            ->setHost($config['host'] ?? 'localhost')
            ->setPort($config['port'] ?? 3306)
            ->dumpToFile($tempSql);

        $zip = new ZipArchive();
        if ($zip->open($backupPath, ZipArchive::CREATE) === true) {
            $zip->addFile($tempSql, 'database.sql');
            $this->addDirectoryToZip(storage_path('app/public'), $zip, 'storage');
            $zip->close();
        }

        @unlink($tempSql);

        return $backupPath;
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
