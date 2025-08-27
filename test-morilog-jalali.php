<?php
/**
 * Test script for morilog/jalali package integration
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\ShamsiDateConverter;
use Morilog\Jalali\Jalalian;

echo "Testing morilog/jalali Package Integration\n";
echo "=========================================\n\n";

echo "1. Direct morilog/jalali package test:\n";
try {
    $today = Jalalian::now();
    echo "Today (Jalalian::now()): " . $today->format('Y/m/d') . "\n";
    echo "Current year: " . $today->getYear() . "\n";
    echo "Current month: " . $today->getMonth() . "\n";
    echo "Current day: " . $today->getDay() . "\n";
} catch (Exception $e) {
    echo "❌ Direct package test failed: " . $e->getMessage() . "\n";
}

echo "\n2. ShamsiDateConverter using new package:\n";
try {
    echo "getCurrentShamsiDate(): " . ShamsiDateConverter::getCurrentShamsiDate() . "\n";
    echo "getCurrentShamsiYear(): " . ShamsiDateConverter::getCurrentShamsiYear() . "\n";
} catch (Exception $e) {
    echo "❌ ShamsiDateConverter failed: " . $e->getMessage() . "\n";
}

echo "\n3. Test date conversions that were showing 0782:\n";
$testDates = [
    '2025-03-25',
    '2025-03-26', 
    '2025-03-27',
    '2025-03-28',
    '2025-03-29'
];

foreach ($testDates as $date) {
    try {
        $converted = ShamsiDateConverter::toShamsi($date);
        echo "$date → $converted";
        
        if (strpos($converted, '0782') !== false) {
            echo " ❌ STILL SHOWS 0782!";
        } elseif (strpos($converted, '1403') !== false || strpos($converted, '1404') !== false) {
            echo " ✅ FIXED!";
        } else {
            echo " ⚠ Unknown result";
        }
        echo "\n";
    } catch (Exception $e) {
        echo "$date → ERROR: " . $e->getMessage() . "\n";
    }
}

echo "\n4. Test formatForDisplay method:\n";
try {
    $testDate = '2025-03-25';
    $formatted = ShamsiDateConverter::formatForDisplay($testDate, 'shamsi');
    echo "formatForDisplay('$testDate', 'shamsi'): $formatted\n";
    
    if (strpos($formatted, '0782') !== false) {
        echo "❌ formatForDisplay still shows 0782!\n";
    } else {
        echo "✅ formatForDisplay is working correctly!\n";
    }
} catch (Exception $e) {
    echo "❌ formatForDisplay failed: " . $e->getMessage() . "\n";
}

echo "\n5. Test with Carbon dates (like from database):\n";
try {
    $carbonDate = \Carbon\Carbon::parse('2025-03-25');
    $converted = ShamsiDateConverter::toShamsi($carbonDate);
    echo "Carbon date 2025-03-25 → $converted\n";
    
    if (strpos($converted, '0782') !== false) {
        echo "❌ Carbon conversion still shows 0782!\n";
    } else {
        echo "✅ Carbon conversion is working!\n";
    }
} catch (Exception $e) {
    echo "❌ Carbon conversion failed: " . $e->getMessage() . "\n";
}

echo "\n6. Reverse conversion test:\n";
try {
    $shamsiDate = '1404/01/05';
    $gregorian = ShamsiDateConverter::toGregorian($shamsiDate);
    echo "Shamsi $shamsiDate → Gregorian $gregorian\n";
} catch (Exception $e) {
    echo "❌ Reverse conversion failed: " . $e->getMessage() . "\n";
}

echo "\n=========================================\n";
echo "If all tests pass, the dashboard should now show correct Shamsi dates!\n";
echo "Clear cache with: php artisan cache:clear\n";
echo "=========================================\n";