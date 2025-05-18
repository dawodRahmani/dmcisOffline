<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Patient;

class PatientShow extends Component
{
    public $patient;
    public $activeTab = 'Appointment';
    public $tabs = [
        'Appointment' => 'Appointments',
        'medical_history' => 'Medical History',
        'xrays_files' => 'X-Rays / Files',
        'follow_up' => 'Repeated / Follow-up Treatment',
        'Treatment' => 'Treatment 1',
        'Payment' => 'Payment 1',


    ];

    public function mount($patient)
    {
        if (is_numeric($patient)) {
            $this->patient = Patient::findOrFail($patient);
        } else {
            $this->patient = $patient;
        }
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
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
