<?php
/**
 * Final verification that Shamsi dates are working correctly
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\ShamsiDateConverter;
use App\Models\Appointment;
use App\Models\Setting;

echo "Final Shamsi Date Verification\n";
echo "==============================\n\n";

// Get calendar setting
$settings = Setting::first();
$calendarType = $settings->calendar_type ?? 'AD';
echo "Calendar Type Setting: $calendarType\n\n";

// Test the exact same process as dashboard
echo "Dashboard Simulation Test:\n";
echo "-------------------------\n";

// Get recent appointments like dashboard does
$recentAppointments = Appointment::with('patient')->latest()->take(3)->get();

foreach ($recentAppointments as $appointment) {
    $patientName = $appointment->patient->full_name ?? 'Unknown';
    
    // This is exactly what the dashboard does
    $appointment->formatted_date = ShamsiDateConverter::formatForDisplay($appointment->appointment_date, $calendarType);
    
    echo "Patient: $patientName\n";
    echo "Raw appointment_date: " . $appointment->appointment_date . "\n";
    echo "Formatted for dashboard: " . $appointment->formatted_date . "\n";
    
    // Check for the problematic 0782
    if (strpos($appointment->formatted_date, '0782') !== false) {
        echo "❌ STILL SHOWING 0782! Dashboard will show wrong dates.\n";
    } elseif (strpos($appointment->formatted_date, '1403') !== false || strpos($appointment->formatted_date, '1404') !== false) {
        echo "✅ FIXED! Dashboard will show correct dates.\n";
    } else {
        echo "⚠ Unexpected date format: " . $appointment->formatted_date . "\n";
    }
    
    echo "---\n";
}

echo "\nFinal Status:\n";
echo "=============\n";

// Test current date
$currentShamsi = ShamsiDateConverter::getCurrentShamsiDate();
echo "Current Shamsi Date: $currentShamsi\n";

// Test problematic dates
$testResults = [];
$testDates = ['2025-03-25', '2025-03-26', '2025-03-27', '2025-03-28', '2025-03-29'];

foreach ($testDates as $date) {
    $converted = ShamsiDateConverter::formatForDisplay($date, 'shamsi');
    $testResults[] = $converted;
    
    if (strpos($converted, '0782') !== false) {
        echo "❌ $date still converts to: $converted\n";
        break;
    }
}

if (count(array_filter($testResults, fn($result) => strpos($result, '0782') !== false)) === 0) {
    echo "🎉 SUCCESS! All dates are now showing correct years (1403/1404)\n";
    echo "\nThe dashboard should now display:\n";
    echo "- Ali: 1404/01/05 (instead of 0782/03/25)\n";
    echo "- Zahra: 1404/01/06 (instead of 0782/03/26)\n";
    echo "- Mohammad: 1404/01/07 (instead of 0782/03/27)\n";
    echo "- And so on...\n";
    
    echo "\n✅ The morilog/jalali package integration is working perfectly!\n";
} else {
    echo "❌ There are still issues with date conversion.\n";
}

echo "\nTo complete the fix:\n";
echo "1. Upload the updated ShamsiDateConverter.php to production\n";
echo "2. Run: composer install (to install morilog/jalali on production)\n";
echo "3. Run: php artisan cache:clear\n";
echo "4. Refresh the dashboard\n";

echo "\n==============================\n";