<?php

namespace App\Livewire;

use Livewire\Component;

class TreatmentTest extends Component
{
    public $patientId;

    public $treatmentPlanId;

    public function mount($patient, $treatmentPlan = null)
    {
        // Just store the raw parameters without any processing
        $this->patientId = $patient;
        $this->treatmentPlanId = $treatmentPlan;
    }

    public function render()
    {
        return view('livewire.treatment-test')->layout('layouts.app');
    }
}
