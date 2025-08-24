<?php

namespace App\Livewire;

use App\Models\Service;
use App\Models\Setting;
use App\Services\ShamsiDateConverter;
use Livewire\Component;

class TreatementPlan extends Component
{
    public $showModal = false;

    public $showGeneralServiceModal = false;

    public $generalServices = [];

    public $currentTooth;

    public $selectedServices = [];

    public $description = '';

    public $teethProblems = [];

    public $selectedQuadrant = [];

    public $selectedTeeth = [];

    public $note = '';

    public $patient_id;

    public $recordId;

    public $servicesid = [];

    public $services = [];

    public $additionalServices = [];

    public $temporaryData = [];

    public $editingIndex = null;

    // Grid-based treatment selection
    public $treatmentGrid = [];

    // Add new properties
    public $start_date;

    public $end_date;

    public $doctor;

    public $status;

    public $treatment_description;

    public $doctors;

    public $statuses;

    // Doctor search properties
    public $doctorSearch = '';

    public $selectedDoctorName = '';

    public $showDoctorDropdown = false;

    protected $rules = [
        'start_date' => 'required|date',
        'end_date' => 'required|date|after:start_date',
        'doctor' => 'required',
        'status' => 'required',
        'treatment_description' => 'required|min:10',
    ];

    protected $listeners = [
        'openToothModal' => 'handleToothModal',
    ];

    public function mount($recordId)
    {
        abort_unless(auth()->user()->can('treatment_plan.view'), 403);
        // Active services for the main treatment grid
        $this->services = Service::where('is_active', true)->get();
        // Inactive services for additional services section
        $this->additionalServices = Service::where('is_active', false)->get();
        $this->doctors = \App\Models\User::where('rolename', 'doctor')->get();
        $this->statuses = ['pending', 'in_progress', 'completed', 'cancelled'];
        $this->recordId = $recordId;

        // Initialize treatment grid
        $this->initializeTreatmentGrid();
    }

    public function handleToothModal($quadrant, $tooth)
    {
        $this->selectedQuadrant = $quadrant;
        $this->selectedTeeth = $tooth;

        // Check if there's existing data for this tooth
        $existingIndex = $this->findExistingTreatmentIndex($quadrant, $tooth);
        if ($existingIndex !== null) {
            $this->editingIndex = $existingIndex;
            $this->servicesid = $this->temporaryData[$existingIndex]['service_id'];
            $this->note = $this->temporaryData[$existingIndex]['note'];
        } else {
            $this->editingIndex = null;
            $this->reset(['note', 'servicesid']);
        }

        $this->showModal = true;
    }

    private function findExistingTreatmentIndex($quadrant, $tooth)
    {
        foreach ($this->temporaryData as $index => $item) {
            if ($item['quadrant'] === $quadrant && $item['tooth'] == $tooth) {
                return $index;
            }
        }

        return null;
    }

    public function addTreatement()
    {
        if ($this->editingIndex !== null) {
            // Update existing treatment
            $this->temporaryData[$this->editingIndex] = [
                'service_id' => $this->servicesid,
                'note' => $this->note,
                'quadrant' => $this->selectedQuadrant,
                'tooth' => $this->selectedTeeth,
            ];
        } else {
            // Add new treatment
            $this->temporaryData[] = [
                'service_id' => $this->servicesid,
                'note' => $this->note,
                'quadrant' => $this->selectedQuadrant,
                'tooth' => $this->selectedTeeth,
            ];
        }

        $this->closeModal();
        $this->reset(['note', 'servicesid', 'editingIndex']);
    }

    public function deleteTreatment($quadrant, $tooth)
    {
        // Check permission
        abort_unless(auth()->user()->can('treatment_plan.delete'), 403);
        
        $index = $this->findExistingTreatmentIndex($quadrant, $tooth);
        if ($index !== null) {
            unset($this->temporaryData[$index]);
            $this->temporaryData = array_values($this->temporaryData); // Reindex array
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['selectedQuadrant', 'selectedTeeth', 'editingIndex', 'note', 'servicesid']);
    }

    public function addGeneralService()
    {
        $this->showGeneralServiceModal = true;
    }

    public function saveGeneralService()
    {
        $this->validate([
            'servicesid' => 'required',
            'note' => 'required',
        ]);

        $this->generalServices[] = [
            'service_id' => $this->servicesid,
            'note' => $this->note,
        ];

        $this->closeGeneralServiceModal();
    }

    public function closeGeneralServiceModal()
    {
        $this->showGeneralServiceModal = false;
        $this->reset(['note', 'servicesid']);
    }

    public function selectDoctor($doctorId, $doctorName)
    {
        $this->doctor = $doctorId;
        $this->selectedDoctorName = $doctorName;
        $this->showDoctorDropdown = false;
        $this->doctorSearch = '';
    }

    public function getSearchedDoctorsProperty()
    {
        if (empty($this->doctorSearch)) {
            return collect();
        }

        return \App\Models\User::where('rolename', 'doctor')
            ->where('name', 'like', '%'.$this->doctorSearch.'%')
            ->limit(10)
            ->get();
    }

    public function updatedDoctorSearch()
    {
        $this->showDoctorDropdown = ! empty($this->doctorSearch);
    }

    public function deleteGeneralService($index)
    {
        unset($this->generalServices[$index]);
        $this->generalServices = array_values($this->generalServices);
    }

    public function SaveTreatement()
    {
        // Check permission
        abort_unless(auth()->user()->can('treatment_plan.create'), 403);
        
        $this->validate();

        try {
            \DB::beginTransaction();

            // Create the treatment plan
            $treatmentPlan = \App\Models\Treatement_plan::create([
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'doctor_id' => $this->doctor,
                'patient_id' => $this->recordId,
                'status' => $this->status,
                'description' => $this->treatment_description,
            ]);

            // Create treatment plan items for grid-based selections
            foreach ($this->treatmentGrid as $quadrant => $quadrantData) {
                foreach ($quadrantData as $tooth => $toothData) {
                    foreach ($toothData as $serviceId => $isSelected) {
                        if ($isSelected) {
                            $service = Service::findOrFail($serviceId);

                            if (! $service || ! isset($service->base_price)) {
                                throw new \Exception('Service price not found for service ID: '.$serviceId);
                            }

                            $treatmentPlanItem = \App\Models\Treatement_plan_item::create([
                                'treatment_plan_id' => $treatmentPlan->id,
                                'tooth_number' => $tooth,
                                'service_id' => $serviceId,
                                'services_price' => $service->base_price,
                                'discount_percentage' => 0,
                                'discount_amount' => 0,
                                'final_price' => $service->base_price,
                                'quadrant' => $quadrant,
                                'note' => '', // Grid selections don't have individual notes
                            ]);
                        }
                    }
                }
            }

            // Create treatment plan items for general services
            foreach ($this->generalServices as $item) {
                $service = Service::findOrFail($item['service_id']);

                if (! $service || ! isset($service->base_price)) {
                    throw new \Exception('Service price not found for service ID: '.$item['service_id']);
                }

                $treatmentPlanItem = \App\Models\Treatement_plan_item::create([
                    'treatment_plan_id' => $treatmentPlan->id,
                    'service_id' => $item['service_id'],
                    'services_price' => $service->base_price,
                    'discount_percentage' => 0,
                    'discount_amount' => 0,
                    'final_price' => $service->base_price,
                    'note' => $item['note'],
                    'is_general_service' => true,
                    'tooth_number' => null,
                    'quadrant' => null,
                ]);
            }

            // Calculate total amount from all treatment items based on final prices
            $totalAmount = \App\Models\Treatement_plan_item::where('treatment_plan_id', $treatmentPlan->id)
                ->sum('final_price');

            // Create payment record
            \App\Models\Payment::create([
                'treatment_plan_id' => $treatmentPlan->id,
                'total_amount' => $totalAmount,
                'original_amount' => $totalAmount,
                'discount_percentage' => 0,
                'discount_amount' => 0,
                'paid_amount' => 0,
                'remaining_amount' => $totalAmount,
                'status' => 'pending',
                'notes' => 'Payment created for treatment plan #'.$treatmentPlan->id,
            ]);

            \DB::commit();

            $this->reset([
                'start_date',
                'end_date',
                'doctor',
                'status',
                'treatment_description',
                'temporaryData',
                'generalServices',
                'treatmentGrid',
            ]);

            // Reinitialize the grid
            $this->initializeTreatmentGrid();

            session()->flash('message', __('treatment_plan.plan_created_successfully'));

            // Redirect to patient show page
            return redirect()->route('patients.show', $this->recordId);

        } catch (\Exception $e) {
            \DB::rollBack();
            session()->flash('error', __('treatment_plan.plan_create_error').' '.$e->getMessage());
        }
    }

    public function hasDataForTooth($qu, $to)
    {
        foreach ($this->temporaryData as $item) {
            // dd($item, $qu, $to, $item['quadrant'] === $qu, $item['tooth'] == $to); // Debug the logic

            if (
                isset($item['quadrant'], $item['tooth'])
                 &&
                $item['quadrant'] === $qu &&
                $item['tooth'] == $to
            ) {
                return true;
            }
        }

        return false;
    }

    public function initializeTreatmentGrid()
    {
        // Initialize empty grid for all quadrants, teeth, and services
        $quadrants = ['Q1', 'Q2', 'Q3', 'Q4'];
        $teeth = [1, 2, 3, 4, 5, 6, 7, 8];

        foreach ($quadrants as $quadrant) {
            foreach ($teeth as $tooth) {
                foreach ($this->services as $service) {
                    $this->treatmentGrid[$quadrant][$tooth][$service->id] = false;
                }
            }
        }
    }

    public function toggleTreatment($quadrant, $tooth, $serviceId)
    {
        $this->treatmentGrid[$quadrant][$tooth][$serviceId] = ! $this->treatmentGrid[$quadrant][$tooth][$serviceId];
    }

    public function render()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';

        // var_dump($this->temporaryData); // Debug the data
        return view('livewire.treatement-plan', [
            'quadrants' => [
                'Q1' => [1, 2, 3, 4, 5, 6, 7, 8],
                'Q2' => [1, 2, 3, 4, 5, 6, 7, 8],
                'Q3' => [1, 2, 3, 4, 5, 6, 7, 8],
                'Q4' => [1, 2, 3, 4, 5, 6, 7, 8],
            ],
            'calendar_type' => $calendar_type,
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
        ]);
    }
}
