<?php
/**
 * Debug script for restore functionality issues
 * Run this to diagnose restore problems on production
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "DCMIS Restore Functionality Debug\n";
echo "==================================\n\n";

echo "1. Environment Check:\n";
echo "   PHP Version: " . PHP_VERSION . "\n";
echo "   Laravel Version: " . app()->version() . "\n";
echo "   Storage Path: " . storage_path() . "\n";
echo "   Public Path: " . public_path() . "\n";

echo "\n2. Directory Permissions:\n";
$directories = [
    'storage' => storage_path(),
    'storage/app' => storage_path('app'),
    'storage/app/public' => storage_path('app/public'),
    'storage/logs' => storage_path('logs'),
    'public' => public_path(),
    'public/storage' => public_path('storage'),
];

foreach ($directories as $name => $path) {
    $exists = is_dir($path);
    $readable = $exists ? is_readable($path) : false;
    $writable = $exists ? is_writable($path) : false;
    
    echo "   $name: ";
    if ($exists) {
        echo "exists, ";
        echo "readable: " . ($readable ? 'yes' : 'no') . ", ";
        echo "writable: " . ($writable ? 'yes' : 'no');
        
        if ($exists) {
            $perms = fileperms($path);
            echo ", permissions: " . substr(sprintf('%o', $perms), -4);
        }
    } else {
        echo "does not exist";
    }
    echo "\n";
}

echo "\n3. File Operations Test:\n";
$testDir = storage_path('app/restore-test-' . time());
$testFile = $testDir . '/test.txt';

echo "   Creating test directory... ";
$dirCreated = @mkdir($testDir, 0755, true);
echo ($dirCreated ? "✓" : "✗") . "\n";

if ($dirCreated) {
    echo "   Writing test file... ";
    $fileWritten = @file_put_contents($testFile, 'test content');
    echo ($fileWritten ? "✓" : "✗") . "\n";
    
    if ($fileWritten) {
        echo "   Reading test file... ";
        $content = @file_get_contents($testFile);
        echo (($content === 'test content') ? "✓" : "✗") . "\n";
        
        echo "   Copying test file... ";
        $copyPath = $testDir . '/test-copy.txt';
        $copied = @copy($testFile, $copyPath);
        echo ($copied ? "✓" : "✗") . "\n";
        
        // Cleanup
        @unlink($testFile);
        @unlink($copyPath);
    }
    
    echo "   Removing test directory... ";
    $removed = @rmdir($testDir);
    echo ($removed ? "✓" : "✗") . "\n";
}

echo "\n4. Storage Link Check:\n";
$storageLinkPath = public_path('storage');
if (file_exists($storageLinkPath)) {
    if (is_link($storageLinkPath)) {
        echo "   Storage link: exists (symbolic link)\n";
        echo "   Target: " . readlink($storageLinkPath) . "\n";
    } elseif (is_dir($storageLinkPath)) {
        echo "   Storage link: exists (directory)\n";
        $files = @scandir($storageLinkPath);
        if ($files) {
            echo "   Contents: " . (count($files) - 2) . " items\n";
        }
    } else {
        echo "   Storage link: exists (unknown type)\n";
    }
} else {
    echo "   Storage link: does not exist\n";
}

echo "\n5. Database Connectivity:\n";
try {
    $pdo = DB::connection()->getPdo();
    echo "   Database connection: ✓\n";
    
    $tables = DB::select('SHOW TABLES');
    echo "   Tables found: " . count($tables) . "\n";
    
    // Test transaction
    DB::beginTransaction();
    $testResult = DB::select('SELECT 1 as test');
    DB::rollback();
    echo "   Transaction support: " . (isset($testResult[0]->test) ? "✓" : "✗") . "\n";
    
} catch (Exception $e) {
    echo "   Database connection: ✗ (" . $e->getMessage() . ")\n";
}

echo "\n6. Artisan Commands Test:\n";
$commands = ['config:clear', 'view:clear', 'route:clear'];
foreach ($commands as $command) {
    try {
        Artisan::call($command);
        echo "   $command: ✓\n";
    } catch (Exception $e) {
        echo "   $command: ✗ (" . $e->getMessage() . ")\n";
    }
}

echo "\n7. Session Configuration:\n";
echo "   Session driver: " . config('session.driver') . "\n";
echo "   Session lifetime: " . config('session.lifetime') . " minutes\n";
echo "   Session path: " . config('session.files') . "\n";
echo "   Session secure: " . (config('session.secure') ? 'yes' : 'no') . "\n";

echo "\n8. Memory and Execution Limits:\n";
echo "   Memory limit: " . ini_get('memory_limit') . "\n";
echo "   Execution time: " . ini_get('max_execution_time') . " seconds\n";
echo "   Upload max filesize: " . ini_get('upload_max_filesize') . "\n";
echo "   Post max size: " . ini_get('post_max_size') . "\n";

echo "\n9. Function Availability:\n";
$functions = ['file_get_contents', 'file_put_contents', 'copy', 'mkdir', 'rmdir', 'chmod'];
foreach ($functions as $func) {
    $available = function_exists($func);
    $disabled = in_array($func, explode(',', ini_get('disable_functions')));
    echo "   $func: " . ($available && !$disabled ? '✓' : '✗');
    if ($disabled) echo ' (disabled)';
    echo "\n";
}

echo "\n10. Restore-Specific Checks:\n";
// Check for backup files
$backupDir = storage_path('app/backups');
if (is_dir($backupDir)) {
    $backups = glob($backupDir . '/*.zip');
    echo "   Backup directory: exists with " . count($backups) . " backup files\n";
} else {
    echo "   Backup directory: does not exist\n";
}

// Check temp directory creation
$tempDir = storage_path('app/restore-temp-test');
if (@mkdir($tempDir)) {
    echo "   Can create temp directories: ✓\n";
    @rmdir($tempDir);
} else {
    echo "   Can create temp directories: ✗\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "RECOMMENDATIONS:\n";

if (!$dirCreated) {
    echo "⚠ Cannot create directories in storage - check permissions\n";
}

if (!file_exists($storageLinkPath)) {
    echo "ℹ Storage link doesn't exist - will be created during restore\n";
} elseif (is_dir($storageLinkPath) && !is_link($storageLinkPath)) {
    echo "⚠ Storage path is directory, not symlink - may cause issues\n";
}

echo "\nFor restore issues:\n";
echo "1. Check storage/logs/laravel.log for detailed error messages\n";
echo "2. Ensure backup files are valid ZIP files with manifest.json\n";
echo "3. Test with smaller backup files first\n";
echo "4. Monitor session during restore - avoid browser refresh\n";

echo "\nDebugging complete!\n";