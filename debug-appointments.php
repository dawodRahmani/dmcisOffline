<?php
/**
 * Debug script to check actual appointment dates in database
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Appointment;
use App\Models\Setting;
use App\Services\ShamsiDateConverter;

echo "Debug Appointments Dashboard Issue\n";
echo "==================================\n\n";

// Get the calendar type setting
$settings = Setting::first();
$calendarType = $settings->calendar_type ?? 'AD';
echo "Calendar Type Setting: $calendarType\n\n";

// Get recent appointments exactly like the dashboard does
$recentAppointments = Appointment::with('patient')->latest()->take(5)->get();

echo "Recent Appointments (Raw Data):\n";
foreach ($recentAppointments as $appointment) {
    echo "ID: {$appointment->id}\n";
    echo "Patient: {$appointment->patient->full_name ?? 'N/A'}\n";
    echo "appointment_date (raw): {$appointment->appointment_date}\n";
    echo "appointment_date (formatted): " . $appointment->appointment_date->format('Y-m-d') . "\n";
    
    // Test the exact same conversion the dashboard uses
    $dashboardFormatted = ShamsiDateConverter::formatForDisplay($appointment->appointment_date, $calendarType);
    echo "Dashboard formatted: $dashboardFormatted\n";
    
    // Test with string date
    $stringDate = $appointment->appointment_date->format('Y-m-d');
    $stringFormatted = ShamsiDateConverter::formatForDisplay($stringDate, $calendarType);
    echo "String formatted: $stringFormatted\n";
    
    // Test direct toShamsi call
    $directShamsi = ShamsiDateConverter::toShamsi($stringDate);
    echo "Direct toShamsi: $directShamsi\n";
    
    echo "---\n";
}

echo "\nTesting formatForDisplay method:\n";

// Test the formatForDisplay method with different inputs
$testDate = '2025-03-25';
echo "Test date: $testDate\n";
echo "formatForDisplay with 'shamsi': " . ShamsiDateConverter::formatForDisplay($testDate, 'shamsi') . "\n";
echo "formatForDisplay with 'AD': " . ShamsiDateConverter::formatForDisplay($testDate, 'AD') . "\n";
echo "formatForDisplay with null: " . ShamsiDateConverter::formatForDisplay($testDate, null) . "\n";

// Test with Carbon date
$carbonDate = \Carbon\Carbon::parse($testDate);
echo "Carbon date formatted: " . ShamsiDateConverter::formatForDisplay($carbonDate, 'shamsi') . "\n";

echo "\nChecking appointment_date column data types:\n";
// Check a few raw appointment dates from database
try {
    $rawAppointment = \DB::table('appointments')->first();
    if ($rawAppointment) {
        echo "Raw appointment_date from DB: {$rawAppointment->appointment_date}\n";
        echo "Type: " . gettype($rawAppointment->appointment_date) . "\n";
    }
} catch (Exception $e) {
    echo "Error querying appointments: " . $e->getMessage() . "\n";
}

echo "\nDiagnosing the 0782 issue:\n";

// Let's see if we can reproduce the 0782 issue
$problematicDates = [
    '2025-03-25',
    '2025-03-26', 
    '2025-03-27',
    '2025-03-28',
    '2025-03-29'
];

foreach ($problematicDates as $date) {
    $result = ShamsiDateConverter::toShamsi($date);
    echo "$date → $result";
    if (strpos($result, '0782') !== false) {
        echo " ❌ FOUND THE PROBLEM!";
    }
    echo "\n";
}

echo "\n==================================\n";
echo "Check the output above to identify where the 0782 is coming from.\n";