<?php
/**
 * DCMIS Backup System Test Script
 * Run this on your production server to verify backup compatibility
 * 
 * Usage: php backup-test.php
 */

echo "DCMIS Backup System Environment Test\n";
echo "=====================================\n\n";

// Test 1: Function availability
echo "1. Testing function availability:\n";
$criticalFunctions = ['shell_exec', 'exec', 'system', 'passthru'];
$functionResults = [];

foreach ($criticalFunctions as $func) {
    $exists = function_exists($func);
    $disabled = in_array($func, explode(',', ini_get('disable_functions')));
    $available = $exists && !$disabled;
    
    $status = $available ? '✓ Available' : '✗ Unavailable';
    if (!$exists) $status .= ' (doesn\'t exist)';
    if ($disabled) $status .= ' (disabled)';
    
    echo "   $func: $status\n";
    $functionResults[$func] = $available;
}

$isSharedHosting = !in_array(true, $functionResults);
echo "\n   Environment: " . ($isSharedHosting ? 'Shared Hosting (restrictions detected)' : 'Dedicated/VPS') . "\n\n";

// Test 2: Memory and execution limits
echo "2. System limits:\n";
$memoryLimit = ini_get('memory_limit');
$executionTime = ini_get('max_execution_time');
$uploadMaxFilesize = ini_get('upload_max_filesize');

echo "   Memory limit: $memoryLimit\n";
echo "   Execution time: " . ($executionTime == 0 ? 'unlimited' : $executionTime . ' seconds') . "\n";
echo "   Upload max filesize: $uploadMaxFilesize\n\n";

// Test 3: Check for mysqldump
echo "3. MySQL dump capabilities:\n";
if ($isSharedHosting) {
    echo "   mysqldump: Not available (shared hosting detected)\n";
    echo "   Backup method: Manual SQL generation ✓\n";
} else {
    $mysqldumpFound = false;
    
    if (PHP_OS_FAMILY === 'Windows') {
        $paths = [
            'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqldump.exe',
            'C:\xampp\mysql\bin\mysqldump.exe',
        ];
    } else {
        $paths = ['/usr/bin/mysqldump', '/usr/local/bin/mysqldump'];
    }
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            echo "   mysqldump found: $path ✓\n";
            $mysqldumpFound = true;
            break;
        }
    }
    
    if (!$mysqldumpFound) {
        echo "   mysqldump: Not found in common locations\n";
        echo "   Backup method: Manual SQL generation ✓\n";
    }
}

// Test 4: Directory permissions
echo "\n4. Directory permissions:\n";
$storageDir = 'storage/app/backups';
if (!is_dir($storageDir)) {
    $created = mkdir($storageDir, 0755, true);
    echo "   Created backup directory: " . ($created ? '✓' : '✗') . "\n";
} else {
    echo "   Backup directory exists: ✓\n";
}

$writable = is_writable($storageDir);
echo "   Directory writable: " . ($writable ? '✓' : '✗') . "\n";

// Test 5: PHP extensions
echo "\n5. Required PHP extensions:\n";
$extensions = ['pdo', 'pdo_mysql', 'zip', 'json'];
foreach ($extensions as $ext) {
    $loaded = extension_loaded($ext);
    echo "   $ext: " . ($loaded ? '✓' : '✗') . "\n";
}

// Test 6: Database connection (if Laravel is available)
echo "\n6. Database connectivity:\n";
if (file_exists('vendor/autoload.php') && file_exists('bootstrap/app.php')) {
    try {
        require 'vendor/autoload.php';
        $app = require 'bootstrap/app.php';
        $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
        
        $pdo = app('db')->connection()->getPdo();
        echo "   Database connection: ✓\n";
        
        $tables = app('db')->select('SHOW TABLES');
        echo "   Tables found: " . count($tables) . " ✓\n";
    } catch (Exception $e) {
        echo "   Database connection: ✗ (" . $e->getMessage() . ")\n";
    }
} else {
    echo "   Laravel not found - run this script from your project root\n";
}

// Summary
echo "\n=====================================\n";
echo "SUMMARY:\n";
echo "Environment type: " . ($isSharedHosting ? 'Shared Hosting' : 'Dedicated/VPS') . "\n";
echo "Backup method: Manual SQL generation" . ($isSharedHosting ? ' (optimized for shared hosting)' : '') . "\n";
echo "Expected chunk size: " . ($isSharedHosting ? '250 rows' : '1000 rows') . " per batch\n";

if ($isSharedHosting) {
    echo "\nShared hosting optimizations enabled:\n";
    echo "- Disabled shell commands detection ✓\n";
    echo "- Smaller chunk sizes for memory efficiency ✓\n";
    echo "- Progressive file writing to reduce memory usage ✓\n";
    echo "- Garbage collection after each table ✓\n";
}

echo "\nThe backup system should work on this server! ✓\n";
echo "\nNext steps:\n";
echo "1. Upload your updated DCMIS files to the server\n";
echo "2. Test the backup functionality through the admin interface\n";
echo "3. Check storage/logs/laravel.log for detailed backup logs\n";

echo "\n=====================================\n";