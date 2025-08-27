<?php
/**
 * Simple test of morilog/jalali package
 */

require 'vendor/autoload.php';

try {
    echo "Testing Jalalian class directly...\n";
    
    // Test if the class exists
    if (class_exists('Morilog\\Jalali\\Jalalian')) {
        echo "✅ Jalalian class found!\n";
    } else {
        echo "❌ Jalalian class not found!\n";
        exit;
    }

    // Test instantiation
    $jalalian = new \Morilog\Jalali\Jalalian(1403, 6, 5);
    echo "✅ Jalalian instance created: " . $jalalian->format('Y/m/d') . "\n";
    
    // Test now() method
    $now = \Morilog\Jalali\Jalalian::now();
    echo "✅ Current date: " . $now->format('Y/m/d') . "\n";
    
    // Test fromCarbon
    $carbon = \Carbon\Carbon::parse('2025-08-27');
    $jalaliFromCarbon = \Morilog\Jalali\Jalalian::fromCarbon($carbon);
    echo "✅ From Carbon 2025-08-27: " . $jalaliFromCarbon->format('Y/m/d') . "\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}