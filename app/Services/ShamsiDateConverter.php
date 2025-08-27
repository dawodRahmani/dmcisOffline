<?php

namespace App\Services;

use App\Models\ShamsiConfig;
use Illuminate\Support\Facades\Log;
use Morilog\Jalali\CalendarUtils;
use Morilog\Jalali\Jalalian;

class ShamsiDateConverter
{
    private static function getConfig()
    {
        // Use static fallback configuration to prevent circular database calls
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        $currentDay = (int) date('j');
        
        // Calculate current Shamsi year properly
        $shamsiYear = $currentYear - 621;
        
        // If we're before Nowruz (March 21), we're still in the previous shamsi year
        if ($currentMonth < 3 || ($currentMonth == 3 && $currentDay < 21)) {
            $shamsiYear--;
        }
        
        return (object) [
            'year_offset' => 621,
            'nowruz_month' => 3,
            'nowruz_day' => 21,
            'leap_year_pattern' => [1, 5, 9, 13, 17, 22, 26, 30],
            'current_shamsi_year' => $shamsiYear,
            'current_gregorian_year' => $currentYear,
            'month_days' => [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29],
            'year_adjustments' => [],
        ];
    }

    /**
     * Calculate current Shamsi year dynamically
     */
    private static function calculateCurrentShamsiYear()
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        $currentDay = (int) date('j');

        // Use fixed fallback values to prevent database circular calls
        $nowruzMonth = 3;
        $nowruzDay = 21;

        $shamsiYear = $currentYear - 621;

        // If we're before Nowruz, we're still in the previous shamsi year
        if ($currentMonth < $nowruzMonth ||
            ($currentMonth == $nowruzMonth && $currentDay < $nowruzDay)) {
            $shamsiYear--;
        }

        return $shamsiYear;
    }

    /**
     * Calculate accurate Nowruz date for a given Gregorian year
     */
    private static function calculateNowruzDate($gregorianYear)
    {
        // Astronomical calculation for Spring Equinox
        // This is a simplified algorithm - for production, consider using an astronomical library

        // Known Nowruz dates for reference (these are astronomically accurate)
        $knownNowruz = [
            2023 => '2023-03-21',
            2024 => '2024-03-20',
            2025 => '2025-03-21',
            2026 => '2026-03-21',
            2027 => '2027-03-21',
            2028 => '2028-03-20',
            2029 => '2029-03-20',
            2030 => '2030-03-21',
        ];

        if (isset($knownNowruz[$gregorianYear])) {
            return $knownNowruz[$gregorianYear];
        }

        // For years not in the table, use improved pattern-based calculation
        // Nowruz follows a complex pattern based on leap years and astronomical cycles

        // Extended pattern: covers more years with better accuracy
        $extendedPattern = [
            // 4-year cycles with leap year adjustments
            0 => 21,  // Base year (2023)
            1 => 20,  // 2024
            2 => 20,  // 2025
            3 => 21,  // 2026
            4 => 21,  // 2027
            5 => 20,  // 2028 (leap year)
            6 => 20,  // 2029
            7 => 21,  // 2030
            8 => 21,  // 2031
            9 => 20,  // 2032 (leap year)
            10 => 20, // 2033
            11 => 21, // 2034
            12 => 21, // 2035
            13 => 20, // 2036 (leap year)
            14 => 20, // 2037
            15 => 21, // 2038
            16 => 21, // 2039
            17 => 20, // 2040 (leap year)
            18 => 20, // 2041
            19 => 21, // 2042
            20 => 21, // 2043
            21 => 20, // 2044 (leap year)
            22 => 20, // 2045
            23 => 21, // 2046
        ];

        $baseYear = 2023;
        $yearsDiff = $gregorianYear - $baseYear;

        // Use extended pattern, with fallback for very distant years
        if (isset($extendedPattern[$yearsDiff])) {
            $day = $extendedPattern[$yearsDiff];
        } else {
            // For very distant years, use the most common pattern
            // considering leap year cycles
            $isLeapYear = ($gregorianYear % 4 == 0 && $gregorianYear % 100 != 0) || ($gregorianYear % 400 == 0);
            $cyclePosition = $yearsDiff % 4;

            if ($isLeapYear || $cyclePosition == 1 || $cyclePosition == 2) {
                $day = 20;
            } else {
                $day = 21;
            }
        }

        return sprintf('%04d-03-%02d', $gregorianYear, $day);
    }

    /**
     * Generate year mappings automatically for current and future years
     */
    private static function generateYearMappings()
    {
        $mappings = [];
        $currentYear = (int) date('Y');

        // Generate mappings for 10 years back and 20 years forward
        for ($year = $currentYear - 10; $year <= $currentYear + 20; $year++) {
            $shamsiYear = self::calculateShamsiYearForGregorian($year);
            $mappings[(string) $year] = $shamsiYear;
        }

        return $mappings;
    }

    /**
     * Calculate Shamsi year for a specific Gregorian year
     */
    private static function calculateShamsiYearForGregorian($gregorianYear)
    {
        // Use database configuration for Nowruz date
        $config = self::getConfig();
        $nowruzMonth = $config->nowruz_month ?? 3;
        $nowruzDay = $config->nowruz_day ?? 21;

        $shamsiYear = $gregorianYear - 621;

        // If Nowruz is in March, the Shamsi year starts within this Gregorian year
        if ($nowruzMonth <= 3) {
            return $shamsiYear;
        }

        return $shamsiYear - 1;
    }

    /**
     * Auto-update year mappings in database if needed
     */
    private static function autoUpdateYearMappings($config)
    {
        $currentYear = (int) date('Y');
        $yearAdjustments = $config->year_adjustments ?? [];

        // Check if we need to add mappings for current and next year
        $nextYear = $currentYear + 1;
        $updateNeeded = false;

        if (! isset($yearAdjustments[(string) $currentYear])) {
            $yearAdjustments[(string) $currentYear] = self::calculateShamsiYearForGregorian($currentYear);
            $updateNeeded = true;
        }

        if (! isset($yearAdjustments[(string) $nextYear])) {
            $yearAdjustments[(string) $nextYear] = self::calculateShamsiYearForGregorian($nextYear);
            $updateNeeded = true;
        }

        // Update current year fields
        $calculatedCurrentShamsi = self::calculateCurrentShamsiYear();
        if ($config->current_shamsi_year != $calculatedCurrentShamsi ||
            $config->current_gregorian_year != $currentYear) {
            $config->current_shamsi_year = $calculatedCurrentShamsi;
            $config->current_gregorian_year = $currentYear;
            $updateNeeded = true;
        }

        if ($updateNeeded) {
            try {
                $config->year_adjustments = $yearAdjustments;
                $config->save();
                Log::info('Auto-updated Shamsi year mappings for year '.$currentYear);
            } catch (\Exception $e) {
                Log::error('Failed to auto-update Shamsi year mappings: '.$e->getMessage());
            }
        }
    }

    /**
     * Check if a Shamsi year is a leap year using the 33-year cycle
     */
    private static function isShamsiLeapYear($shamsiYear)
    {
        $config = self::getConfig();
        $leapYearPattern = $config->leap_year_pattern ?? [1, 5, 9, 13, 17, 22, 26, 30];

        // Calculate position in 33-year cycle
        $cyclePosition = ($shamsiYear % 33) + 1;

        return in_array($cyclePosition, $leapYearPattern);
    }

    /**
     * Get the number of days in a Shamsi month
     */
    private static function getShamsiMonthDays($month, $year)
    {
        $config = self::getConfig();
        $monthDays = $config->month_days ?? [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

        if ($month < 1 || $month > 12) {
            return 30; // Default fallback
        }

        $days = $monthDays[$month - 1];

        // Handle leap year for the last month (Esfand)
        if ($month == 12 && self::isShamsiLeapYear($year)) {
            $days = 30; // Leap year Esfand has 30 days instead of 29
        }

        return $days;
    }

    /**
     * Convert Shamsi date to day of year
     */
    private static function shamsiToDay($year, $month, $day)
    {
        $dayOfYear = 0;

        for ($m = 1; $m < $month; $m++) {
            $dayOfYear += self::getShamsiMonthDays($m, $year);
        }

        $dayOfYear += $day;

        return $dayOfYear;
    }

    /**
     * Convert day of year to Shamsi month and day
     */
    private static function dayToShamsi($year, $dayOfYear)
    {
        $month = 1;
        $remainingDays = $dayOfYear;

        while ($month <= 12) {
            $monthDays = self::getShamsiMonthDays($month, $year);

            if ($remainingDays <= $monthDays) {
                return [$month, $remainingDays];
            }

            $remainingDays -= $monthDays;
            $month++;
        }

        // Fallback for invalid day of year
        return [12, self::getShamsiMonthDays(12, $year)];
    }

    /**
     * More accurate Gregorian to Shamsi conversion
     */
    private static function accurateGregorianToShamsi($gregorianDate)
    {
        $date = new \DateTime($gregorianDate, new \DateTimeZone('Asia/Kabul'));
        $year = (int) $date->format('Y');

        // Use database configuration for Nowruz date
        $config = self::getConfig();
        $nowruzMonth = $config->nowruz_month ?? 3;
        $nowruzDay = $config->nowruz_day ?? 21;

        // Calculate Nowruz for this year and next year using database config
        $currentNowruz = new \DateTime(sprintf('%04d-%02d-%02d', $year, $nowruzMonth, $nowruzDay), new \DateTimeZone('Asia/Kabul'));
        $nextNowruz = new \DateTime(sprintf('%04d-%02d-%02d', $year + 1, $nowruzMonth, $nowruzDay), new \DateTimeZone('Asia/Kabul'));

        $shamsiYear = self::calculateShamsiYearForGregorian($year);

        // If date is before current year's Nowruz, use previous year's Nowruz
        if ($date < $currentNowruz) {
            $shamsiYear--;
            $nowruzStart = new \DateTime(self::calculateNowruzDate($year - 1), new \DateTimeZone('Asia/Kabul'));
            $nowruzEnd = $currentNowruz;
        } else {
            $nowruzStart = $currentNowruz;
            $nowruzEnd = $nextNowruz;
        }

        // Calculate days from start of Shamsi year (add 1 to make it 1-based)
        $daysDiff = $nowruzStart->diff($date)->days + 1;

        // Convert to Shamsi month and day
        [$month, $day] = self::dayToShamsi($shamsiYear, $daysDiff);

        return sprintf('%04d/%02d/%02d', $shamsiYear, $month, $day);
    }

    /**
     * More accurate Shamsi to Gregorian conversion
     */
    private static function accurateShamsiToGregorian($shamsiDate)
    {
        $parts = preg_split('/[-\/]/', $shamsiDate);
        if (count($parts) !== 3) {
            return null;
        }

        [$year, $month, $day] = array_map('intval', $parts);

        // Validate input
        if ($year < 1 || $month < 1 || $month > 12 || $day < 1) {
            return null;
        }

        // Validate day against month
        $maxDays = self::getShamsiMonthDays($month, $year);
        if ($day > $maxDays) {
            return null;
        }

        // Calculate Gregorian year that contains this Shamsi year
        $gregorianYear = $year + 621;

        // Get Nowruz date for this Gregorian year
        $nowruzDate = self::calculateNowruzDate($gregorianYear);
        $nowruz = new \DateTime($nowruzDate, new \DateTimeZone('Asia/Kabul'));

        // Check if this Shamsi year actually starts in the previous Gregorian year
        $actualShamsiYear = self::calculateShamsiYearForGregorian($gregorianYear);
        if ($actualShamsiYear > $year) {
            $gregorianYear--;
            $nowruzDate = self::calculateNowruzDate($gregorianYear);
            $nowruz = new \DateTime($nowruzDate, new \DateTimeZone('Asia/Kabul'));
        }

        // Calculate day of year
        $dayOfYear = self::shamsiToDay($year, $month, $day);

        // Add days to Nowruz (no -1 needed since shamsiToDay returns 1-based day of year)
        $targetDate = clone $nowruz;
        $targetDate->add(new \DateInterval('P'.($dayOfYear - 1).'D'));

        return $targetDate->format('Y-m-d');
    }

    /**
     * Convert Shamsi date to Gregorian using morilog/jalali package
     */
    public static function toGregorian($shamsiDate)
    {
        if (empty($shamsiDate)) {
            return null;
        }

        try {
            // Parse shamsi date (handle both Y/m/d and Y-m-d formats)
            $parts = preg_split('/[-\/]/', $shamsiDate);
            if (count($parts) !== 3) {
                return null;
            }

            [$year, $month, $day] = array_map('intval', $parts);

            // Use morilog/jalali package for reliable conversion
            $jalaliDate = Jalalian::fromFormat('Y/m/d', sprintf('%04d/%02d/%02d', $year, $month, $day));
            
            return $jalaliDate->toCarbon()->format('Y-m-d');
            
        } catch (\Exception $e) {
            Log::warning('Shamsi to Gregorian conversion failed: ' . $e->getMessage(), [
                'input_date' => $shamsiDate
            ]);
            
            // Return current date as fallback
            return date('Y-m-d');
        }
    }

    /**
     * Legacy conversion method as fallback
     */
    private static function legacyShamsiToGregorian($shamsiDate)
    {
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

        $config = self::getConfig();

        // Check for manual year adjustments first
        if (isset($config->year_adjustments) && is_array($config->year_adjustments)) {
            foreach ($config->year_adjustments as $gregYear => $shamsiYear) {
                if ($shamsiYear == $jy) {
                    $gregorianYear = (int) $gregYear;
                    break;
                }
            }
        }

        // Fallback to offset calculation
        if (! isset($gregorianYear)) {
            $gregorianYear = $jy + $config->year_offset;
        }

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
     * Convert Gregorian date to Shamsi (Persian/Jalali calendar) using morilog/jalali package
     */
    public static function toShamsi($gregorianDate)
    {
        if (empty($gregorianDate)) {
            return null;
        }

        try {
            // Parse different date formats
            if ($gregorianDate instanceof \Carbon\Carbon) {
                $dateString = $gregorianDate->format('Y-m-d');
            } elseif ($gregorianDate instanceof \DateTime) {
                $dateString = $gregorianDate->format('Y-m-d');
            } else {
                $dateString = $gregorianDate;
            }

            // Use morilog/jalali package for reliable conversion
            $jalaliDate = Jalalian::fromCarbon(\Carbon\Carbon::parse($dateString));
            
            return $jalaliDate->format('Y/m/d');
            
        } catch (\Exception $e) {
            Log::warning('Shamsi conversion failed: ' . $e->getMessage(), [
                'input_date' => $gregorianDate
            ]);
            
            // Return a safe fallback
            try {
                $today = Jalalian::now();
                return $today->format('Y/m/d');
            } catch (\Exception $fallbackError) {
                return '1403/01/01'; // Ultimate fallback
            }
        }
    }

    /**
     * Legacy Gregorian to Shamsi conversion as fallback
     */
    private static function legacyGregorianToShamsi($gregorianDate)
    {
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

        $config = self::getConfig();

        // Check for manual year adjustments first
        if (isset($config->year_adjustments) && is_array($config->year_adjustments)) {
            if (isset($config->year_adjustments[(string) $gy])) {
                $shamsiYear = $config->year_adjustments[(string) $gy];
            } else {
                $shamsiYear = $gy - $config->year_offset;
            }
        } else {
            $shamsiYear = $gy - $config->year_offset;
        }

        // If we're before Nowruz, we're still in the previous shamsi year
        if ($gm < $config->nowruz_month || ($gm == $config->nowruz_month && $gd <= $config->nowruz_day)) {
            $shamsiYear--;
        }

        // Approximate month and day conversion
        // This is a simplified mapping
        // More accurate conversion using days from Nowruz
        $nowruzDate = sprintf('%04d-%02d-%02d', $gy, $config->nowruz_month, $config->nowruz_day);
        $nowruz = new \DateTime($nowruzDate);
        $currentDate = new \DateTime(sprintf('%04d-%02d-%02d', $gy, $gm, $gd));

        if ($currentDate >= $nowruz) {
            // We're after Nowruz, calculate days from start of shamsi year
            $dayOfYear = $nowruz->diff($currentDate)->days + 1;
        } else {
            // We're before Nowruz, so we're in the previous shamsi year
            $prevNowruzDate = sprintf('%04d-%02d-%02d', $gy - 1, $config->nowruz_month, $config->nowruz_day);
            $nowruz = new \DateTime($prevNowruzDate);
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
     * Get current Shamsi date using morilog/jalali package
     */
    public static function getCurrentShamsiDate()
    {
        try {
            $today = Jalalian::now();
            return $today->format('Y/m/d');
        } catch (\Exception $e) {
            Log::warning('Failed to get current Shamsi date: ' . $e->getMessage());
            return '1403/01/01'; // Safe fallback
        }
    }

    /**
     * Get current Shamsi year using morilog/jalali package
     */
    public static function getCurrentShamsiYear()
    {
        try {
            $today = Jalalian::now();
            return $today->getYear();
        } catch (\Exception $e) {
            Log::warning('Failed to get current Shamsi year: ' . $e->getMessage());
            return 1403; // Safe fallback
        }
    }

    /**
     * Format date for display based on calendar type using morilog/jalali package
     */
    public static function formatForDisplay($date, $calendarType = null)
    {
        if (empty($date)) {
            return '';
        }

        // Default to AD if calendar type not provided (prevents circular dependency)
        if ($calendarType === null) {
            $calendarType = 'AD';
        }

        if ($calendarType === 'shamsi') {
            return self::toShamsi($date);
        } else {
            // Return in standard gregorian format
            if ($date instanceof \Carbon\Carbon) {
                return $date->format('Y-m-d');
            } elseif ($date instanceof \DateTime) {
                return $date->format('Y-m-d');
            }

            return $date;
        }
    }

    /**
     * Get the current date in the appropriate calendar format using morilog/jalali package
     */
    public static function getCurrentDate($calendarType = null)
    {
        // Default to AD if calendar type not provided (prevents circular dependency)
        if ($calendarType === null) {
            $calendarType = 'AD';
        }

        if ($calendarType === 'shamsi') {
            return self::getCurrentShamsiDate();
        } else {
            return date('Y-m-d');
        }
    }

    /**
     * Update year mapping
     */
    public static function updateYearMapping($gregorianYear, $shamsiYear)
    {
        try {
            $config = ShamsiConfig::getActive();
            if ($config) {
                $config->addYearAdjustment($gregorianYear, $shamsiYear);

                return true;
            }
        } catch (\Exception $e) {
            Log::error('Failed to update year mapping: '.$e->getMessage());
        }

        return false;
    }

    /**
     * Update Nowruz date
     */
    public static function updateNowruzDate($month, $day)
    {
        try {
            $config = ShamsiConfig::getActive();
            if ($config) {
                $config->updateNowruz($month, $day);

                return true;
            }
        } catch (\Exception $e) {
            Log::error('Failed to update Nowruz date: '.$e->getMessage());
        }

        return false;
    }
}
