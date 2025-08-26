<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\Setting;
use App\Models\Treatement_plan;
use App\Services\PersianPdfService;
use App\Services\ShamsiDateConverter;
use Livewire\Component;

class TreatmentShowFixed extends Component
{
    public $patientId;

    public $patient;

    public $treatmentPlans;

    public $selectedTreatmentPlan;

    public $teethTreatments = [];
    
    public $externalServices = [];

    public function mount($patient, $treatmentPlan = null)
    {
        abort_unless(auth()->user()->can('treatment_plan.view'), 403);

        // Convert to integer if it's numeric, otherwise keep as is
        $this->patientId = is_numeric($patient) ? (int) $patient : $patient;

        // Load patient data
        $this->loadPatientData();

        // Load treatment plans
        $this->loadTreatmentPlans();

        // Select specific treatment plan or default to first
        if ($treatmentPlan && is_numeric($treatmentPlan)) {
            $this->selectTreatmentPlan((int) $treatmentPlan);
        } elseif ($this->treatmentPlans && $this->treatmentPlans->count() > 0) {
            $this->selectTreatmentPlan($this->treatmentPlans->first()->id);
        }
    }

    private function loadPatientData()
    {
        $this->patient = Patient::findOrFail($this->patientId);
    }

    private function loadTreatmentPlans()
    {
        $this->treatmentPlans = Treatement_plan::where('patient_id', $this->patientId)
            ->with(['treatement_plan_items.service', 'doctor'])
            ->get();
    }

    public function selectTreatmentPlan($treatmentPlanId)
    {
        $this->selectedTreatmentPlan = $this->treatmentPlans->firstWhere('id', $treatmentPlanId);
        if (! $this->selectedTreatmentPlan) {
            $this->selectedTreatmentPlan = Treatement_plan::with(['treatement_plan_items.service', 'doctor'])
                ->find($treatmentPlanId);
        }

        $this->loadTeethTreatments();
    }

    private function loadTeethTreatments()
    {
        $this->teethTreatments = [];
        $this->externalServices = [];

        if (! $this->selectedTreatmentPlan || ! $this->selectedTreatmentPlan->treatement_plan_items) {
            return;
        }

        foreach ($this->selectedTreatmentPlan->treatement_plan_items as $item) {
            // Check if this is an external service (no quadrant or tooth_number)
            if (! $item->quadrant || ! $item->tooth_number) {
                // This is an external service
                $serviceName = 'Unknown Service';
                if ($item->service && isset($item->service->name)) {
                    $serviceName = (string) $item->service->name;
                }

                $note = '';
                if ($item->note) {
                    if (is_string($item->note)) {
                        $note = $item->note;
                    }
                }

                $this->externalServices[] = [
                    'service_name' => $serviceName,
                    'price' => (float) ($item->services_price ?? 0),
                    'final_price' => (float) ($item->final_price ?? $item->services_price ?? 0),
                    'status' => (string) ($this->selectedTreatmentPlan->status ?? 'pending'),
                    'note' => $note,
                ];
                continue;
            }

            $quadrant = (string) $item->quadrant;
            $tooth = (int) $item->tooth_number;

            // Initialize arrays if needed
            if (! isset($this->teethTreatments[$quadrant])) {
                $this->teethTreatments[$quadrant] = [];
            }

            if (! isset($this->teethTreatments[$quadrant][$tooth])) {
                $this->teethTreatments[$quadrant][$tooth] = [];
            }

            // Safely extract data
            $serviceName = 'Unknown Service';
            if ($item->service && isset($item->service->name)) {
                $serviceName = (string) $item->service->name;
            }

            $note = '';
            if ($item->note) {
                if (is_string($item->note)) {
                    $note = $item->note;
                } else {
                    $note = ''; // Skip non-string notes
                }
            }

            $this->teethTreatments[$quadrant][$tooth][] = [
                'service_name' => $serviceName,
                'price' => (float) ($item->services_price ?? 0),
                'final_price' => (float) ($item->final_price ?? $item->services_price ?? 0),
                'status' => (string) ($this->selectedTreatmentPlan->status ?? 'pending'),
                'note' => $note,
            ];
        }
    }

    // Computed properties for the template
    public function getPatientProperty()
    {
        return $this->patient;
    }

    public function getTreatmentPlansProperty()
    {
        return $this->treatmentPlans;
    }

    public function getSelectedTreatmentPlanProperty()
    {
        return $this->selectedTreatmentPlan;
    }

    public function getTeethTreatmentsProperty()
    {
        return $this->teethTreatments;
    }

    public function downloadTreatmentPlan()
    {
        if (! $this->selectedTreatmentPlan) {
            return;
        }

        return PersianPdfService::streamDownload(
            'livewire.treatment-plan-pdf',
            [
                'patient' => $this->patient,
                'treatmentPlan' => $this->selectedTreatmentPlan,
                'teethTreatments' => $this->teethTreatments,
                'externalServices' => $this->externalServices,
            ],
            'treatment-plan-'.$this->selectedTreatmentPlan->id.'-'.$this->patient->id.'.pdf'
        );
    }

    public function render()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        
        return view('livewire.treatment-show-fixed', [
            'calendar_type' => $calendar_type,
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
        ]);
    }
}
