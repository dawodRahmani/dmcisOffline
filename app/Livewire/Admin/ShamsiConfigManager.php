<?php

namespace App\Livewire\Admin;

use App\Models\ShamsiConfig;
use App\Services\ShamsiDateConverter;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ShamsiConfigManager extends Component
{
    // Configuration properties
    public $year_offset;

    #[Validate('required|integer|min:1|max:12')]
    public $nowruz_month;

    #[Validate('required|integer|min:1|max:31')]
    public $nowruz_day;

    public $leap_year_pattern;

    public $current_shamsi_year;

    public $current_gregorian_year;

    public $month_days;

    public $year_adjustments;

    public $notes;

    // Year mapping form properties
    #[Validate('required|integer|min:1900|max:2100')]
    public $gregorian_year;

    #[Validate('required|integer|min:1300|max:1500')]
    public $shamsi_year;

    // Testing properties
    public $test_date;

    public $conversion_direction = 'shamsi_to_gregorian'; // shamsi_to_gregorian or gregorian_to_shamsi

    public $test_result;

    public function mount()
    {
        $config = ShamsiConfig::getActive();
        if ($config) {
            $this->year_offset = $config->year_offset;
            $this->nowruz_month = $config->nowruz_month;
            $this->nowruz_day = $config->nowruz_day;
            $this->leap_year_pattern = $config->leap_year_pattern;
            $this->current_shamsi_year = $config->current_shamsi_year;
            $this->current_gregorian_year = $config->current_gregorian_year;
            $this->month_days = $config->month_days;
            $this->year_adjustments = $config->year_adjustments ?? [];
            $this->notes = $config->notes;
        } else {
            // Initialize with defaults
            $this->year_offset = 621;
            $this->nowruz_month = 3;
            $this->nowruz_day = 21;
            $this->leap_year_pattern = [1, 5, 9, 13, 17, 22, 26, 30];
            $this->current_shamsi_year = 1404;
            $this->current_gregorian_year = 2025;
            $this->month_days = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];
            $this->year_adjustments = [];
            $this->notes = '';
        }
    }

    public function updateNowruz()
    {
        $this->validate([
            'nowruz_month' => 'required|integer|min:1|max:12',
            'nowruz_day' => 'required|integer|min:1|max:31',
        ]);

        try {
            $config = ShamsiConfig::getActive();
            if ($config) {
                $config->updateNowruz($this->nowruz_month, $this->nowruz_day, $this->notes);
                session()->flash('success', 'Nowruz date updated successfully!');
            } else {
                session()->flash('error', 'No active configuration found!');
            }
        } catch (\Exception $e) {
            Log::error('Failed to update Nowruz: '.$e->getMessage());
            session()->flash('error', 'Failed to update Nowruz date!');
        }
    }

    public function addYearMapping()
    {
        $this->validate([
            'gregorian_year' => 'required|integer|min:1900|max:2100',
            'shamsi_year' => 'required|integer|min:1300|max:1500',
        ]);

        try {
            $config = ShamsiConfig::getActive();
            if ($config) {
                $config->addYearAdjustment($this->gregorian_year, $this->shamsi_year);
                $this->year_adjustments = $config->fresh()->year_adjustments ?? [];
                $this->gregorian_year = '';
                $this->shamsi_year = '';
                session()->flash('success', 'Year mapping added successfully!');
            } else {
                session()->flash('error', 'No active configuration found!');
            }
        } catch (\Exception $e) {
            Log::error('Failed to add year mapping: '.$e->getMessage());
            session()->flash('error', 'Failed to add year mapping!');
        }
    }

    public function removeYearMapping($gregorianYear)
    {
        try {
            $config = ShamsiConfig::getActive();
            if ($config) {
                $config->removeYearAdjustment($gregorianYear);
                $this->year_adjustments = $config->fresh()->year_adjustments ?? [];
                session()->flash('success', 'Year mapping removed successfully!');
            } else {
                session()->flash('error', 'No active configuration found!');
            }
        } catch (\Exception $e) {
            Log::error('Failed to remove year mapping: '.$e->getMessage());
            session()->flash('error', 'Failed to remove year mapping!');
        }
    }

    public function testConversion()
    {
        if (empty($this->test_date)) {
            $this->test_result = 'Please enter a date to test.';

            return;
        }

        try {
            if ($this->conversion_direction === 'shamsi_to_gregorian') {
                $result = ShamsiDateConverter::toGregorian($this->test_date);
                $this->test_result = $result ? "Gregorian: $result" : 'Invalid Shamsi date format.';
            } else {
                $result = ShamsiDateConverter::toShamsi($this->test_date);
                $this->test_result = $result ? "Shamsi: $result" : 'Invalid Gregorian date format.';
            }
        } catch (\Exception $e) {
            $this->test_result = 'Error: '.$e->getMessage();
        }
    }

    public function updateCurrentYear()
    {
        $this->validate([
            'current_shamsi_year' => 'required|integer|min:1300|max:1500',
            'current_gregorian_year' => 'required|integer|min:1900|max:2100',
        ]);

        try {
            $config = ShamsiConfig::getActive();
            if ($config) {
                $config->update([
                    'current_shamsi_year' => $this->current_shamsi_year,
                    'current_gregorian_year' => $this->current_gregorian_year,
                ]);
                session()->flash('success', 'Current year mapping updated successfully!');
            } else {
                session()->flash('error', 'No active configuration found!');
            }
        } catch (\Exception $e) {
            Log::error('Failed to update current year: '.$e->getMessage());
            session()->flash('error', 'Failed to update current year mapping!');
        }
    }

    public function render()
    {
        return view('livewire.admin.shamsi-config-manager');
    }
}
