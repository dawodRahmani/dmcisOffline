<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Patient;
use App\Models\Treatement_plan;
use Illuminate\Support\Facades\DB;

class PatientShow extends Component
{
    public $patient;
    public $activeTab = 'Appointment';
    public $tabs = [
        'Appointment' => 'Appointments',
        'medical_history' => 'Medical History',
        'xrays_files' => 'X-Rays / Files',
        'follow_up' => 'Repeated / Follow-up Treatment',
        'Treatment' => 'Treatments',
        'Payment' => 'Payments',


    ];

    public function mount($patient)
    {
        if (is_numeric($patient)) {
            $this->patient = Patient::with(['treatement_plans.treatement_plan_items.service', 'treatement_plans.doctor', 'payments'])
                ->findOrFail($patient);
        } else {
            $this->patient = $patient;
        }
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function deleteTreatmentPlan($planId)
    {
        $plan = Treatement_plan::with('payment','treatement_plan_items')->find($planId);
        if ($plan) {
            DB::transaction(function() use ($plan) {
                $plan->treatement_plan_items()->delete();
                if ($plan->payment) {
                    $plan->payment->delete();
                }
                $plan->delete();
            });
            $this->patient = Patient::with(['treatement_plans.treatement_plan_items.service','treatement_plans.doctor','payments'])
                ->find($this->patient->id);
        }
    }

    public function render()
    {
        return view('livewire.patient-show', [
            'patient' => $this->patient,
            'activeTab' => $this->activeTab,
            'tabs' => $this->tabs
        ]);
    }
}
