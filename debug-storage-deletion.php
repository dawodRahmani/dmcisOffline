<?php
/**
 * Debug script for storage link deletion issues
 * Run this on your production server to diagnose the exact problem
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Storage Link Deletion Debug Script\n";
echo "=================================\n\n";

$linkPath = public_path('storage');

echo "1. Environment Information:\n";
echo "   PHP Version: " . PHP_VERSION . "\n";
echo "   OS: " . PHP_OS_FAMILY . "\n";
echo "   User: " . (function_exists('get_current_user') ? get_current_user() : 'unknown') . "\n";
echo "   Working Directory: " . getcwd() . "\n";
echo "   Public Path: " . public_path() . "\n";
echo "   Storage Link Path: " . $linkPath . "\n";

echo "\n2. Path Analysis:\n";
if (file_exists($linkPath)) {
    echo "   ✓ Path exists\n";
    echo "   Type: ";
    if (is_link($linkPath)) {
        echo "Symbolic Link\n";
        echo "   Target: " . readlink($linkPath) . "\n";
    } elseif (is_dir($linkPath)) {
        echo "Directory\n";
    } elseif (is_file($linkPath)) {
        echo "File\n";
    } else {
        echo "Unknown\n";
    }
    
    echo "   Readable: " . (is_readable($linkPath) ? 'Yes' : 'No') . "\n";
    echo "   Writable: " . (is_writable($linkPath) ? 'Yes' : 'No') . "\n";
    
    $perms = fileperms($linkPath);
    echo "   Permissions: " . substr(sprintf('%o', $perms), -4) . "\n";
    
    if (is_dir($linkPath)) {
        $files = @scandir($linkPath);
        if ($files !== false) {
            $fileCount = count($files) - 2; // Subtract . and ..
            echo "   Directory Contents: $fileCount items\n";
            if ($fileCount > 0 && $fileCount <= 10) {
                $contents = array_diff($files, ['.', '..']);
                echo "   Items: " . implode(', ', array_slice($contents, 0, 5)) . "\n";
            }
        } else {
            echo "   Directory Contents: Cannot read\n";
        }
    }
} else {
    echo "   ✗ Path does not exist\n";
}

echo "\n3. Permission Tests:\n";
$testDir = public_path('test_permissions');
$canCreate = @mkdir($testDir);
if ($canCreate) {
    echo "   ✓ Can create directories in public path\n";
    @rmdir($testDir);
} else {
    echo "   ✗ Cannot create directories in public path\n";
}

$publicPath = public_path();
echo "   Public directory writable: " . (is_writable($publicPath) ? 'Yes' : 'No') . "\n";

echo "\n4. Function Availability:\n";
$functions = ['unlink', 'rmdir', 'scandir', 'chmod', 'shell_exec', 'exec'];
foreach ($functions as $func) {
    $available = function_exists($func);
    $disabled = in_array($func, explode(',', ini_get('disable_functions')));
    $status = $available && !$disabled ? '✓' : '✗';
    echo "   $func: $status" . ($disabled ? ' (disabled)' : '') . "\n";
}

echo "\n5. Safe Deletion Test (Dry Run):\n";
if (file_exists($linkPath)) {
    try {
        echo "   Testing deletion approaches...\n";
        
        if (is_link($linkPath)) {
            echo "   → Would use: unlink() for symbolic link\n";
        } elseif (is_dir($linkPath)) {
            echo "   → Would use: recursive directory deletion\n";
            
            // Test if we can read the directory
            $files = @scandir($linkPath);
            if ($files !== false) {
                echo "   → Can read directory contents\n";
                
                // Test permission changes
                $originalPerms = fileperms($linkPath);
                $chmodResult = @chmod($linkPath, 0755);
                echo "   → chmod test: " . ($chmodResult ? 'Success' : 'Failed') . "\n";
                
                // Restore original permissions
                @chmod($linkPath, $originalPerms);
            } else {
                echo "   → Cannot read directory contents - permission issue\n";
            }
        }
        
    } catch (Exception $e) {
        echo "   ✗ Test failed: " . $e->getMessage() . "\n";
    }
} else {
    echo "   No storage link to test\n";
}

echo "\n6. Recommendations:\n";
if (!file_exists($linkPath)) {
    echo "   ✓ No action needed - storage link doesn't exist\n";
} else {
    if (is_link($linkPath)) {
        echo "   → Try: Simple unlink() should work for symbolic links\n";
    } elseif (is_dir($linkPath)) {
        if (!is_writable($linkPath)) {
            echo "   ⚠ Permission issue detected - contact hosting provider\n";
            echo "   → Directory exists but is not writable\n";
            echo "   → May need hosting provider to delete it manually\n";
        } else {
            echo "   → Recursive deletion should work\n";
        }
    }
}

echo "\nDebug complete. Check the analysis above to understand the issue.\n";