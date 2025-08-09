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

        [$jy, $jm, $jd] = array_map('intval', $parts);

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
        } elseif ($jm >= 4 && $jm <= 6) {
            // Summer months in Shamsi (4-6) -> Jun-Aug in Gregorian
            $gregorianMonth = $jm + 2;
            $gregorianDay = $jd;
        } elseif ($jm >= 7 && $jm <= 9) {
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

        [$gy, $gm, $gd] = array_map('intval', $parts);

        // Validate input
        if ($gy < 1 || $gm < 1 || $gm > 12 || $gd < 1 || $gd > 31) {
            return null;
        }

        // Simple conversion: Shamsi year is approximately Gregorian year - 621
        // Nowruz (Persian New Year) typically falls around March 20-21
        $shamsiYear = $gy - 621;

        // If we're before March 21, we're still in the previous shamsi year
        if ($gm < 3 || ($gm == 3 && $gd <= 20)) {
            $shamsiYear--;
        }

        // Approximate month and day conversion
        // This is a simplified mapping
        // More accurate conversion using days from Nowruz
        $nowruz = new \DateTime($gy . '-03-21');
        $currentDate = new \DateTime(sprintf('%04d-%02d-%02d', $gy, $gm, $gd));
        
        if ($currentDate >= $nowruz) {
            // We're after Nowruz, calculate days from start of shamsi year
            $dayOfYear = $nowruz->diff($currentDate)->days + 1;
        } else {
            // We're before Nowruz, so we're in the previous shamsi year
            $nowruz = new \DateTime(($gy - 1) . '-03-21');
            $dayOfYear = $nowruz->diff($currentDate)->days + 1;
        }

        // Convert day of year to month and day
        if ($dayOfYear <= 31) {
            $shamsiMonth = 1;
            $shamsiDay = $dayOfYear;
        } elseif ($dayOfYear <= 62) {
            $shamsiMonth = 2;
            $shamsiDay = $dayOfYear - 31;
        } elseif ($dayOfYear <= 93) {
            $shamsiMonth = 3;
            $shamsiDay = $dayOfYear - 62;
        } elseif ($dayOfYear <= 124) {
            $shamsiMonth = 4;
            $shamsiDay = $dayOfYear - 93;
        } elseif ($dayOfYear <= 155) {
            $shamsiMonth = 5;
            $shamsiDay = $dayOfYear - 124;
        } elseif ($dayOfYear <= 186) {
            $shamsiMonth = 6;
            $shamsiDay = $dayOfYear - 155;
        } elseif ($dayOfYear <= 216) {
            $shamsiMonth = 7;
            $shamsiDay = $dayOfYear - 186;
        } elseif ($dayOfYear <= 246) {
            $shamsiMonth = 8;
            $shamsiDay = $dayOfYear - 216;
        } elseif ($dayOfYear <= 276) {
            $shamsiMonth = 9;
            $shamsiDay = $dayOfYear - 246;
        } elseif ($dayOfYear <= 306) {
            $shamsiMonth = 10;
            $shamsiDay = $dayOfYear - 276;
        } elseif ($dayOfYear <= 336) {
            $shamsiMonth = 11;
            $shamsiDay = $dayOfYear - 306;
        } else {
            $shamsiMonth = 12;
            $shamsiDay = $dayOfYear - 336;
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
        $today = new \DateTime;
        $newYear = new \DateTime($today->format('Y').'-03-21'); // Nowruz (March 21 for 2025)

        if ($today >= $newYear) {
            // We're after Nowruz, so use current Shamsi year
            $dayOfYear = $today->diff($newYear)->days + 1;
        } else {
            // We're before Nowruz, so use previous Shamsi year
            $currentYear--;
            $newYear = new \DateTime(($today->format('Y') - 1).'-03-21');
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
        } elseif ($dayOfYear <= 186) {
            return sprintf('%d/%02d/%02d', $currentYear, 6, $dayOfYear - 155);
        } elseif ($dayOfYear <= 216) {
            return sprintf('%d/%02d/%02d', $currentYear, 7, $dayOfYear - 186);
        } elseif ($dayOfYear <= 246) {
            return sprintf('%d/%02d/%02d', $currentYear, 8, $dayOfYear - 216);
        } elseif ($dayOfYear <= 276) {
            return sprintf('%d/%02d/%02d', $currentYear, 9, $dayOfYear - 246);
        } elseif ($dayOfYear <= 306) {
            return sprintf('%d/%02d/%02d', $currentYear, 10, $dayOfYear - 276);
        } elseif ($dayOfYear <= 336) {
            return sprintf('%d/%02d/%02d', $currentYear, 11, $dayOfYear - 306);
        } else {
            return sprintf('%d/%02d/%02d', $currentYear, 12, $dayOfYear - 336);
        }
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
