<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\Treatement_plan;
use Livewire\Component;

class TreatmentShowSimple extends Component
{
    public $patientId;

    public $treatmentPlanId;

    public $patient;

    public $selectedTreatmentPlan;

    public function mount($patient, $treatmentPlan = null)
    {
        abort_unless(auth()->user()->can('treatment_plan.view'), 403);

        $this->patientId = (int) $patient;
        $this->treatmentPlanId = $treatmentPlan ? (int) $treatmentPlan : null;

        $this->loadData();
    }

    public function loadData()
    {
        $this->patient = Patient::findOrFail($this->patientId);

        if ($this->treatmentPlanId) {
            $this->selectedTreatmentPlan = Treatement_plan::with(['treatement_plan_items.service', 'doctor'])
                ->findOrFail($this->treatmentPlanId);
        } else {
            $this->selectedTreatmentPlan = Treatement_plan::where('patient_id', $this->patientId)
                ->with(['treatement_plan_items.service', 'doctor'])
                ->first();
        }
    }

    public function render()
    {
        return view('livewire.treatment-show-simple')->layout('layouts.app');
    }
}
