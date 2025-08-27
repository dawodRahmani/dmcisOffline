<?php
/**
 * Test the updated ShamsiDateConverter
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\ShamsiDateConverter;

echo "Testing Updated ShamsiDateConverter\n";
echo "===================================\n\n";

echo "1. Test getCurrentShamsiDate:\n";
try {
    $currentDate = ShamsiDateConverter::getCurrentShamsiDate();
    echo "Current Shamsi Date: $currentDate\n";
    
    if (strpos($currentDate, '0782') !== false) {
        echo "❌ Still showing 0782!\n";
    } elseif (strpos($currentDate, '1403') !== false || strpos($currentDate, '1404') !== false) {
        echo "✅ Showing correct year!\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n2. Test toShamsi with problematic dates:\n";
$problemDates = ['2025-03-25', '2025-03-26', '2025-03-27'];

foreach ($problemDates as $date) {
    try {
        $converted = ShamsiDateConverter::toShamsi($date);
        echo "$date → $converted";
        
        if (strpos($converted, '0782') !== false) {
            echo " ❌ STILL SHOWS 0782!";
        } elseif (strpos($converted, '1403') !== false || strpos($converted, '1404') !== false) {
            echo " ✅ FIXED!";
        }
        echo "\n";
    } catch (Exception $e) {
        echo "$date → ERROR: " . $e->getMessage() . "\n";
    }
}

echo "\n3. Test formatForDisplay:\n";
try {
    $formatted = ShamsiDateConverter::formatForDisplay('2025-03-25', 'shamsi');
    echo "formatForDisplay('2025-03-25', 'shamsi'): $formatted\n";
    
    if (strpos($formatted, '0782') !== false) {
        echo "❌ formatForDisplay still shows 0782!\n";
    } else {
        echo "✅ formatForDisplay working!\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n4. Test with Carbon dates:\n";
try {
    $carbonDate = \Carbon\Carbon::parse('2025-03-25');
    $converted = ShamsiDateConverter::toShamsi($carbonDate);
    echo "Carbon 2025-03-25 → $converted\n";
    
    if (strpos($converted, '0782') !== false) {
        echo "❌ Carbon still shows 0782!\n";
    } else {
        echo "✅ Carbon conversion working!\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n===================================\n";
echo "Test complete!\n";