<?php

namespace App\Livewire;

use App\Services\ShamsiDateConverter;
use Livewire\Component;

class DatePicker extends Component
{
    public $calendarType = 'gregorian';

    public $gregorianDate;

    public $shamsiDate;

    public $convertedDate;

    public function updatedCalendarType()
    {
        $this->gregorianDate = null;
        $this->shamsiDate = null;
        $this->convertedDate = null;
    }

    public function updatedGregorianDate()
    {
        $this->convertedDate = $this->gregorianDate;
        $this->emit('dateSelected', $this->convertedDate);
    }

    public function updatedShamsiDate()
    {
        $this->convertedDate = ShamsiDateConverter::toGregorian($this->shamsiDate);
        $this->emit('dateSelected', $this->convertedDate);
    }

    public function render()
    {
        return view('livewire.date-picker');
    }
}
