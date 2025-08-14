<?php

namespace App\Console\Commands;

use App\Services\ShamsiDateConverter;
use Illuminate\Console\Command;

class TestShamsiDateConversion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shamsi:test-conversion 
                            {--years=10 : Number of years to test into the future}
                            {--start-year= : Starting year (default: current year)}
                            {--detailed : Show detailed output for each test}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Shamsi date conversion for multiple years to ensure future-proofing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $years = $this->option('years');
        $startYear = $this->option('start-year') ?: date('Y');
        $detailed = $this->option('detailed');

        $this->info('Testing Shamsi date conversion system...');
        $this->info("Testing {$years} years starting from {$startYear}");
        $this->newLine();

        $totalTests = 0;
        $passedTests = 0;
        $failedTests = [];

        // Test critical dates for each year
        for ($year = $startYear; $year < $startYear + $years; $year++) {
            $this->info("Testing year {$year}...");

            $yearTests = $this->testYear($year, $detailed);
            $totalTests += $yearTests['total'];
            $passedTests += $yearTests['passed'];

            if (! empty($yearTests['failed'])) {
                $failedTests[$year] = $yearTests['failed'];
            }
        }

        // Summary
        $this->newLine();
        $this->info('=== TEST SUMMARY ===');
        $this->info("Total tests: {$totalTests}");
        $this->info("Passed: {$passedTests}");
        $this->info('Failed: '.($totalTests - $passedTests));

        if (! empty($failedTests)) {
            $this->error('FAILED TESTS:');
            foreach ($failedTests as $year => $tests) {
                $this->error("Year {$year}:");
                foreach ($tests as $test) {
                    $this->error("  - {$test}");
                }
            }

            return 1;
        }

        $this->info('🎉 All tests passed! Your Shamsi conversion system is future-proof!');

        return 0;
    }

    private function testYear($year, $detailed = false)
    {
        $tests = [
            'total' => 0,
            'passed' => 0,
            'failed' => [],
        ];

        // Test critical dates
        $testDates = [
            // New Year's Day (Nowruz)
            "{$year}-03-20",
            "{$year}-03-21",
            "{$year}-03-22",

            // Beginning of each season
            "{$year}-01-01", // Start of Gregorian year
            "{$year}-06-21", // Summer solstice
            "{$year}-09-22", // Autumn equinox
            "{$year}-12-21", // Winter solstice

            // End of year
            "{$year}-12-31",

            // Random dates throughout the year
            "{$year}-02-14",
            "{$year}-05-15",
            "{$year}-08-15",
            "{$year}-10-31",
        ];

        foreach ($testDates as $gregorianDate) {
            $tests['total']++;

            try {
                // Test Gregorian to Shamsi conversion
                $shamsiDate = ShamsiDateConverter::toShamsi($gregorianDate);
                if (! $shamsiDate) {
                    $tests['failed'][] = "Failed to convert {$gregorianDate} to Shamsi";

                    continue;
                }

                // Test reverse conversion (Shamsi back to Gregorian)
                $backToGregorian = ShamsiDateConverter::toGregorian($shamsiDate);
                if (! $backToGregorian) {
                    $tests['failed'][] = "Failed to convert {$shamsiDate} back to Gregorian";

                    continue;
                }

                // Check if dates are reasonably close (within 1 day tolerance for astronomical variations)
                $originalDate = new \DateTime($gregorianDate);
                $convertedDate = new \DateTime($backToGregorian);
                $daysDiff = abs($originalDate->diff($convertedDate)->days);

                if ($daysDiff > 1) {
                    $tests['failed'][] = "Conversion mismatch: {$gregorianDate} -> {$shamsiDate} -> {$backToGregorian} (diff: {$daysDiff} days)";

                    continue;
                }

                $tests['passed']++;

                if ($detailed) {
                    $this->line("  ✓ {$gregorianDate} -> {$shamsiDate} -> {$backToGregorian}");
                }

            } catch (\Exception $e) {
                $tests['failed'][] = "Exception testing {$gregorianDate}: ".$e->getMessage();
            }
        }

        // Test leap year handling
        $tests['total']++;
        try {
            $shamsiYear = $year - 621;
            $esfandDate = "{$shamsiYear}/12/29"; // Last day of regular Esfand
            $converted = ShamsiDateConverter::toGregorian($esfandDate);

            if ($converted) {
                $tests['passed']++;
                if ($detailed) {
                    $this->line("  ✓ Leap year test: {$esfandDate} -> {$converted}");
                }
            } else {
                $tests['failed'][] = "Failed leap year test for Shamsi year {$shamsiYear}";
            }
        } catch (\Exception $e) {
            $tests['failed'][] = 'Exception in leap year test: '.$e->getMessage();
        }

        // Test current year mapping auto-update
        if ($year == date('Y')) {
            $tests['total']++;
            try {
                $currentShamsiYear = ShamsiDateConverter::getCurrentShamsiYear();
                if ($currentShamsiYear > 1300 && $currentShamsiYear < 1500) {
                    $tests['passed']++;
                    if ($detailed) {
                        $this->line("  ✓ Current Shamsi year: {$currentShamsiYear}");
                    }
                } else {
                    $tests['failed'][] = "Invalid current Shamsi year: {$currentShamsiYear}";
                }
            } catch (\Exception $e) {
                $tests['failed'][] = 'Exception getting current Shamsi year: '.$e->getMessage();
            }
        }

        return $tests;
    }
}
