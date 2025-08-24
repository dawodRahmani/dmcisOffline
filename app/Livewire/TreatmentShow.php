<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\Treatement_plan;
use Livewire\Component;

class TreatmentShow extends Component
{
    public $patient;

    public $treatmentPlans = [];

    public $selectedTreatmentPlan = null;

    public $teethTreatments = [];

    public function mount($patient, $treatmentPlan = null)
    {
        abort_unless(auth()->user()->can('treatment_plan.view'), 403);

        try {
            // Debug: Log what we're receiving
            \Log::info('TreatmentShow mount params:', [
                'patient' => $patient,
                'patient_type' => gettype($patient),
                'treatmentPlan' => $treatmentPlan,
                'treatmentPlan_type' => gettype($treatmentPlan),
            ]);

            // Ensure patient is an integer
            $patientId = is_numeric($patient) ? (int) $patient : $patient;
            $this->patient = Patient::findOrFail($patientId);

            $this->treatmentPlans = Treatement_plan::where('patient_id', $this->patient->id)
                ->with(['treatement_plan_items.service', 'doctor'])
                ->get();

            // If specific treatment plan is provided, select it
            if ($treatmentPlan) {
                $treatmentPlanId = is_numeric($treatmentPlan) ? (int) $treatmentPlan : $treatmentPlan;
                $this->selectTreatmentPlan($treatmentPlanId);
            } elseif ($this->treatmentPlans->isNotEmpty()) {
                // Select the most recent treatment plan
                $this->selectTreatmentPlan($this->treatmentPlans->first()->id);
            }
        } catch (\Exception $e) {
            \Log::error('TreatmentShow mount error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    public function selectTreatmentPlan($treatmentPlanId)
    {
        $this->selectedTreatmentPlan = $this->treatmentPlans->firstWhere('id', (int) $treatmentPlanId);
        if (! $this->selectedTreatmentPlan) {
            // If not found in collection, load from database
            $this->selectedTreatmentPlan = Treatement_plan::with(['treatement_plan_items.service', 'doctor'])
                ->find((int) $treatmentPlanId);
        }
        $this->loadTeethTreatments();
    }

    private function loadTeethTreatments()
    {
        if (! $this->selectedTreatmentPlan) {
            $this->teethTreatments = [];

            return;
        }

        // Group treatments by quadrant and tooth
        $this->teethTreatments = [];

        foreach ($this->selectedTreatmentPlan->treatement_plan_items as $item) {
            if ($item->quadrant && $item->tooth_number) {
                $quadrant = $item->quadrant;
                $tooth = $item->tooth_number;

                if (! isset($this->teethTreatments[$quadrant])) {
                    $this->teethTreatments[$quadrant] = [];
                }

                if (! isset($this->teethTreatments[$quadrant][$tooth])) {
                    $this->teethTreatments[$quadrant][$tooth] = [];
                }

                // Ensure all values are safe for display
                $serviceName = 'Unknown Service';
                if ($item->service && is_object($item->service) && isset($item->service->name)) {
                    $serviceName = (string) $item->service->name;
                }

                $note = '';
                if ($item->note && is_string($item->note)) {
                    $note = $item->note;
                } elseif ($item->note && is_array($item->note)) {
                    $note = json_encode($item->note);
                }

                $this->teethTreatments[$quadrant][$tooth][] = [
                    'service_name' => $serviceName,
                    'price' => (float) ($item->services_price ?? 0),
                    'final_price' => (float) ($item->final_price ?? 0),
                    'status' => (string) ($this->selectedTreatmentPlan->status ?? 'pending'),
                    'note' => $note,
                ];
            }
        }
    }

    public function render()
    {
        return view('livewire.treatment-show')->layout('layouts.app');
    }
}
