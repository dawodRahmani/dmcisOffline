<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Patient;
use App\Models\Treatement_plan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class PatientShow extends Component
{
    public $patient;
    public $activeTab = 'Appointment';
    public $tabs = [];

    public function mount($patient)
    {
        abort_unless(auth()->user()->can('patient.view'), 403);
        if (is_numeric($patient)) {
            $this->patient = Patient::with([
                'treatement_plans.treatement_plan_items.service',
                'treatement_plans.doctor',
                'payments',
                'medicalHistories',
                'prescriptions.items'
            ])->findOrFail($patient);
        } else {
            $this->patient = $patient->load('prescriptions.items');
        }

        $this->tabs = [
            'Appointment' => __('patient.tabs.Appointment'),
            'medical_history' => __('patient.tabs.medical_history'),
            'xrays_files' => __('patient.tabs.xrays_files'),
            'follow_up' => __('patient.tabs.follow_up'),
            'Treatment' => __('patient.tabs.Treatment'),
            'Payment' => __('patient.tabs.Payment'),
            'prescriptions' => __('patient.tabs.prescriptions'),
        ];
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
            $this->patient = Patient::with([
                'treatement_plans.treatement_plan_items.service',
                'treatement_plans.doctor',
                'payments',
                'medicalHistories',
                'prescriptions.items'
            ])->find($this->patient->id);
        }
    }

    public function downloadReport()
    {
        $patient = Patient::with([
            'treatement_plans.treatement_plan_items.service',
            'treatement_plans.doctor',
            'medicalHistories'
        ])->findOrFail($this->patient->id);

        $lastTreatment = $patient->treatement_plans->sortByDesc('created_at')->first();

        $pdf = Pdf::loadView('livewire.patient-report', [
            'patient' => $patient,
            'lastTreatment' => $lastTreatment,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'patient-report-' . $patient->id . '.pdf');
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

