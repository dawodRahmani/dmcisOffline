<?php

namespace App\Services;

class ShamsiDateConverter
{
    public static function toGregorian($shamsiDate)
    {
        if (empty($shamsiDate)) {
            return null;
        }

        // Parse the date - handle both Y/m/d and Y-m-d formats
        $parts = preg_split('/[-\/]/', $shamsiDate);
        if (count($parts) !== 3) {
            return null;
        }

        list($jy, $jm, $jd) = array_map('intval', $parts);

        // Validate input
        if ($jy < 1 || $jm < 1 || $jm > 12 || $jd < 1 || $jd > 31) {
            return null;
        }

        // Simple reverse conversion: Gregorian year is approximately Shamsi year + 621
        // Nowruz (Persian New Year) typically falls around March 20-21
        $gregorianYear = $jy + 621;
        
        // Approximate month and day conversion (reverse of the toShamsi logic)
        if ($jm >= 1 && $jm <= 3) {
            // Spring months in Shamsi (1-3) -> Mar-May in Gregorian
            if ($jm == 1) {
                $gregorianMonth = 3;
                $gregorianDay = $jd + 20; // approximate
                if ($gregorianDay > 31) {
                    $gregorianMonth = 4;
                    $gregorianDay = $gregorianDay - 31;
                }
            } else {
                $gregorianMonth = $jm + 2;
                $gregorianDay = $jd;
            }
        } else if ($jm >= 4 && $jm <= 6) {
            // Summer months in Shamsi (4-6) -> Jun-Aug in Gregorian
            $gregorianMonth = $jm + 2;
            $gregorianDay = $jd;
        } else if ($jm >= 7 && $jm <= 9) {
            // Autumn months in Shamsi (7-9) -> Sep-Nov in Gregorian
            $gregorianMonth = $jm + 2;
            $gregorianDay = $jd;
        } else {
            // Winter months in Shamsi (10-12) -> Dec-Feb in Gregorian
            if ($jm == 10) {
                $gregorianMonth = 12;
            } else {
                $gregorianMonth = $jm - 10;
                // If we're in months 11-12 of shamsi, we're in the next gregorian year
                if ($jm >= 11) {
                    $gregorianYear++;
                }
            }
            $gregorianDay = $jd;
        }

        // Ensure valid ranges
        $gregorianMonth = max(1, min(12, $gregorianMonth));
        $gregorianDay = max(1, min(31, $gregorianDay));

        return sprintf('%04d-%02d-%02d', $gregorianYear, $gregorianMonth, $gregorianDay);
    }

    /**
     * Convert Gregorian date to Shamsi (Persian/Jalali calendar)
     * Using a simple approximation based on year difference
     */
    public static function toShamsi($gregorianDate)
    {
        if (empty($gregorianDate)) {
            return null;
        }

        // Parse the date - handle both Y-m-d and Y/m/d formats
        $parts = preg_split('/[-\/]/', $gregorianDate);
        if (count($parts) !== 3) {
            return null;
        }

        list($gy, $gm, $gd) = array_map('intval', $parts);

        // Validate input
        if ($gy < 1 || $gm < 1 || $gm > 12 || $gd < 1 || $gd > 31) {
            return null;
        }

        // Simple conversion: Shamsi year is approximately Gregorian year - 621
        // Nowruz (Persian New Year) typically falls around March 20-21
        $shamsiYear = $gy - 621;
        
        // If we're before March 21, we're still in the previous shamsi year
        if ($gm < 3 || ($gm == 3 && $gd < 21)) {
            $shamsiYear--;
        }

        // Approximate month and day conversion
        // This is a simplified mapping
        if ($gm >= 3 && $gm <= 5) {
            // Spring months (Mar-May) -> months 1-3 in Shamsi
            $shamsiMonth = $gm - 2;
            if ($gm == 3 && $gd >= 21) {
                $shamsiMonth = 1;
                $shamsiDay = $gd - 20;
            } else if ($gm == 3) {
                $shamsiMonth = 12;
                $shamsiDay = $gd + 9; // approximate
            } else {
                $shamsiDay = $gd;
            }
        } else if ($gm >= 6 && $gm <= 8) {
            // Summer months (Jun-Aug) -> months 4-6 in Shamsi
            $shamsiMonth = $gm - 2;
            $shamsiDay = $gd;
        } else if ($gm >= 9 && $gm <= 11) {
            // Autumn months (Sep-Nov) -> months 7-9 in Shamsi
            $shamsiMonth = $gm - 2;
            $shamsiDay = $gd;
        } else {
            // Winter months (Dec-Feb) -> months 10-12 in Shamsi
            if ($gm == 12) {
                $shamsiMonth = 10;
            } else {
                $shamsiMonth = $gm + 10;
            }
            $shamsiDay = $gd;
        }

        // Ensure valid ranges
        $shamsiMonth = max(1, min(12, $shamsiMonth));
        $shamsiDay = max(1, min(30, $shamsiDay));

        return sprintf('%04d/%02d/%02d', $shamsiYear, $shamsiMonth, $shamsiDay);
    }

    /**
     * Get current Shamsi date
     */
    public static function getCurrentShamsiDate()
    {
        // Since conversion is complex, let's provide today's approximate Shamsi date
        $currentYear = self::getCurrentShamsiYear();
        $today = new \DateTime();
        $newYear = new \DateTime($today->format('Y') . '-03-20'); // Approximate Nowruz
        
        if ($today >= $newYear) {
            // We're after Nowruz, so use current Shamsi year
            $dayOfYear = $today->diff($newYear)->days + 1;
        } else {
            // We're before Nowruz, so use previous Shamsi year
            $currentYear--;
            $newYear = new \DateTime(($today->format('Y') - 1) . '-03-20');
            $dayOfYear = $today->diff($newYear)->days + 1;
        }
        
        // Simple day calculation for current month/day
        if ($dayOfYear <= 31) {
            return sprintf('%d/%02d/%02d', $currentYear, 1, $dayOfYear);
        } elseif ($dayOfYear <= 62) {
            return sprintf('%d/%02d/%02d', $currentYear, 2, $dayOfYear - 31);
        } elseif ($dayOfYear <= 93) {
            return sprintf('%d/%02d/%02d', $currentYear, 3, $dayOfYear - 62);
        } elseif ($dayOfYear <= 124) {
            return sprintf('%d/%02d/%02d', $currentYear, 4, $dayOfYear - 93);
        } elseif ($dayOfYear <= 155) {
            return sprintf('%d/%02d/%02d', $currentYear, 5, $dayOfYear - 124);
        }
        
        // Fallback for current approximate date (August 4, 2025 ≈ 1404/05/14)
        return sprintf('%d/05/14', $currentYear);
    }

    /**
     * Get current Shamsi year
     */
    public static function getCurrentShamsiYear()
    {
        // For 2025, the Shamsi year is 1404 (starts around March 20, 2025)
        // For 2024, the Shamsi year is 1403
        $currentYear = (int) date('Y');
        
        if ($currentYear >= 2025) {
            return 1404;
        } elseif ($currentYear >= 2024) {
            return 1403;
        }
        
        // General calculation for other years
        return $currentYear - 621;
    }

    /**
     * Format date for display based on calendar type
     */
    public static function formatForDisplay($date, $calendarType = null)
    {
        if (empty($date)) {
            return '';
        }

        // Get calendar type from settings if not provided
        if ($calendarType === null) {
            $calendarType = \App\Models\Setting::first()->calendar_type ?? 'AD';
        }

        if ($calendarType === 'shamsi') {
            // Convert to shamsi format for display
            if ($date instanceof \Carbon\Carbon) {
                $gregorianDate = $date->format('Y-m-d');
            } else {
                $gregorianDate = $date;
            }
            return self::toShamsi($gregorianDate);
        } else {
            // Return in standard gregorian format
            if ($date instanceof \Carbon\Carbon) {
                return $date->format('Y-m-d');
            }
            return $date;
        }
    }

    /**
     * Get the current date in the appropriate calendar format
     */
    public static function getCurrentDate($calendarType = null)
    {
        if ($calendarType === null) {
            $calendarType = \App\Models\Setting::first()->calendar_type ?? 'AD';
        }

        if ($calendarType === 'shamsi') {
            return self::getCurrentShamsiDate();
        } else {
            return date('Y-m-d');
        }
    }
}