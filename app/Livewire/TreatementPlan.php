<?php

namespace App\Livewire;
use App\Models\Service;

use Livewire\Component;

class TreatementPlan extends Component
{

    public $showModal = false;

    public $currentTooth;
    public $selectedServices = [];
    public $description = '';
    public $teethProblems = [];

    public $selectedQuadrant =[];

    public $selectedTeeth = [];
    public $note = '';

    public  $patient_id ;
    public $recordId;

    public $servicesid =[] ;
    public $services =[] ;

    public $temporaryData = [];
    public $editingIndex = null;

    // Add new properties
    public $start_date;
    public $end_date;
    public $doctor;
    public $status;
    public $treatment_description;




    public $doctors;
    public $statuses;
    protected $rules = [
        'start_date' => 'required|date',
        'end_date' => 'required|date|after:start_date',
        'doctor' => 'required',
        'status' => 'required',
        'treatment_description' => 'required|min:10',
    ];

    protected $listeners = [
        'openToothModal' => 'handleToothModal'
    ];

    public function mount($recordId)
    {
        $this->services = service::all();
        $this->doctors = \App\Models\User::where('rolename', 'doctor')->get();
        $this->statuses = ['pending', 'in_progress', 'completed', 'cancelled'];
        $this->recordId = $recordId;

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

    public function SaveTreatement(){
        $this->validate();

        // Validate that at least one treatment item exists
        // if (empty($this->temporaryData)) {
        //     $this->addError('treatments', 'At least one treatment must be added.');
        //     return;
        // }

        try {
            // Start a database transaction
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

            // Create treatment plan items
            foreach ($this->temporaryData as $item) {
                // Get the service with its price
                $service = Service::findOrFail($item['service_id']);
                
                if (!$service || !isset($service->base_price)) {
                    throw new \Exception("Service price not found for service ID: " . $item['service_id']);
                }

                $treatmentPlanItem = \App\Models\Treatement_plan_item::create([
                    'treatment_plan_id' => $treatmentPlan->id,
                    'tooth_number' => $item['tooth'],
                    'service_id' => $item['service_id'],
                    'services_price' => $service->base_price,
                    'quadrant' => $item['quadrant'],
                    'note' => $item['note'],
                ]);
            }

            // Calculate total amount from all treatment items
            $totalAmount = \App\Models\Treatement_plan_item::where('treatment_plan_id', $treatmentPlan->id)
                ->sum('services_price');

            // Create payment record
            \App\Models\Payment::create([
                'treatment_plan_id' => $treatmentPlan->id,
                'total_amount' => $totalAmount,
                'paid_amount' => 0, // Initial payment is 0
                'remaining_amount' => $totalAmount, // Remaining amount equals total amount initially
                'status' => 'pending', // Initial status is pending
                'notes' => 'Payment created for treatment plan #' . $treatmentPlan->id
            ]);

            // Commit the transaction
            \DB::commit();

            // Reset the form
            $this->reset([
                'start_date', 
                'end_date', 
                'doctor', 
                'status', 
                'treatment_description',
                'temporaryData'
            ]);

            // Show success message
            session()->flash('message', 'Treatment plan and payment record created successfully!');

        } catch (\Exception $e) {
            // Rollback the transaction on error
            \DB::rollBack();
            
            // Show error message
            session()->flash('error', 'Error creating treatment plan: ' . $e->getMessage());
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
    public function render()
    {
        // var_dump($this->temporaryData); // Debug the data
        return view('livewire.treatement-plan', [
            'quadrants' => [
                'Q1' => [1, 2, 3, 4, 5, 6, 7, 8],
                'Q2' => [1, 2, 3, 4, 5, 6, 7, 8],
                'Q3' => [1, 2, 3, 4, 5, 6, 7, 8],
                'Q4' => [1, 2, 3, 4, 5, 6, 7, 8],
            ]
        ]);
    }



}
