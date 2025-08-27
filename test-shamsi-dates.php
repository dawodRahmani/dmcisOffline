<?php
/**
 * Test script for Shamsi date conversion
 * This will verify the date conversion is working correctly
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\ShamsiDateConverter;

echo "Shamsi Date Conversion Test\n";
echo "===========================\n\n";

echo "Current Date Information:\n";
echo "Gregorian Today: " . date('Y-m-d') . "\n";
echo "Shamsi Today: " . ShamsiDateConverter::getCurrentShamsiDate() . "\n";
echo "Current Shamsi Year: " . ShamsiDateConverter::getCurrentShamsiYear() . "\n";

echo "\nTest Conversions:\n";

// Test dates
$testDates = [
    '2025-01-15' => 'Winter date (should be in 1403)',
    '2025-03-15' => 'Before Nowruz (should be in 1403)', 
    '2025-03-21' => 'Nowruz (should be 1404/01/01)',
    '2025-03-25' => 'After Nowruz (should be in 1404)',
    '2025-06-15' => 'Summer date (should be in 1404)',
    '2024-12-25' => 'Previous year (should be in 1403)',
];

foreach ($testDates as $gregorianDate => $description) {
    $shamsiDate = ShamsiDateConverter::toShamsi($gregorianDate);
    echo "  $gregorianDate → $shamsiDate ($description)\n";
    
    // Extract year from shamsi date
    $shamsiYear = explode('/', $shamsiDate)[0];
    
    // Check if year looks reasonable (should be 1403 or 1404 for 2024/2025)
    if ($shamsiYear < 1400 || $shamsiYear > 1410) {
        echo "    ⚠ WARNING: Year $shamsiYear seems incorrect!\n";
    } else {
        echo "    ✓ Year $shamsiYear looks correct\n";
    }
}

echo "\nTesting appointment dates from dashboard:\n";

// Test some sample appointment dates that might be in your database
$sampleAppointments = [
    '2025-01-01',
    '2025-01-15', 
    '2025-02-01',
    '2025-03-01',
    '2025-04-01',
];

foreach ($sampleAppointments as $appointmentDate) {
    $formatted = ShamsiDateConverter::formatForDisplay($appointmentDate, 'shamsi');
    echo "  Appointment $appointmentDate → $formatted\n";
    
    // Check for the problematic 0782 year
    if (strpos($formatted, '0782') !== false) {
        echo "    ❌ FOUND THE PROBLEM! Date shows 0782\n";
    } else {
        echo "    ✓ Date format looks correct\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "DIAGNOSIS:\n";

$currentShamsi = ShamsiDateConverter::getCurrentShamsiDate();
$currentYear = explode('/', $currentShamsi)[0];

if ($currentYear < 1000) {
    echo "❌ ISSUE CONFIRMED: Current Shamsi year is $currentYear (should be ~1403-1404)\n";
    echo "   The offset calculation is wrong in the ShamsiDateConverter\n";
    echo "   Expected year for 2025: 1403 or 1404\n";
    echo "   Actual year: $currentYear\n";
} else {
    echo "✅ Fix appears to be working! Current Shamsi year: $currentYear\n";
}

echo "\nTo verify the fix:\n";
echo "1. Upload the updated ShamsiDateConverter.php to your server\n";
echo "2. Clear any caches: php artisan cache:clear\n";
echo "3. Check the dashboard again\n";
echo "4. The dates should now show 1403/xx/xx or 1404/xx/xx instead of 0782/xx/xx\n";

echo "\n===========================\n";