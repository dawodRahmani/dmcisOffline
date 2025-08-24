<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\Treatement_plan;
use Livewire\Component;

class TreatmentDebug extends Component
{
    public $debugInfo = [];

    public function mount($patient, $treatmentPlan = null)
    {
        $this->debugInfo[] = 'Mount called with patient: '.var_export($patient, true).' (type: '.gettype($patient).')';
        $this->debugInfo[] = 'Mount called with treatmentPlan: '.var_export($treatmentPlan, true).' (type: '.gettype($treatmentPlan).')';

        try {
            // Check if we can load patient
            $this->debugInfo[] = 'Attempting to load patient...';
            $patientModel = Patient::find($patient);
            if ($patientModel) {
                $this->debugInfo[] = 'Patient loaded successfully: '.$patientModel->first_name.' '.$patientModel->last_name;
            } else {
                $this->debugInfo[] = 'Patient not found with ID: '.$patient;
            }

            // Check if we can load treatment plan
            if ($treatmentPlan) {
                $this->debugInfo[] = 'Attempting to load treatment plan...';
                $planModel = Treatement_plan::find($treatmentPlan);
                if ($planModel) {
                    $this->debugInfo[] = 'Treatment plan loaded successfully: ID '.$planModel->id;
                } else {
                    $this->debugInfo[] = 'Treatment plan not found with ID: '.$treatmentPlan;
                }
            }

            $this->debugInfo[] = 'Mount completed successfully';

        } catch (\Exception $e) {
            $this->debugInfo[] = 'Error in mount: '.$e->getMessage();
            $this->debugInfo[] = 'Stack trace: '.$e->getTraceAsString();
        }
    }

    public function render()
    {
        return view('livewire.treatment-debug')->layout('layouts.app');
    }
}
