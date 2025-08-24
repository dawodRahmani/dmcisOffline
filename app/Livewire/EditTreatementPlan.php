<?php

namespace App\Livewire;

use App\Models\Service;
use App\Models\Treatement_plan;
use App\Models\Treatement_plan_item;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditTreatementPlan extends Component
{
    public $planId;

    public $plan;

    public $start_date;

    public $end_date;

    public $doctor;

    public $status;

    public $description;

    public $items = [];

    public $services;

    public $additionalServices = [];

    public $generalServices = [];

    public $treatmentGrid = [];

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
        'description' => 'required|min:3',
        'items.*.service_id' => 'required|exists:services,id',
        'items.*.services_price' => 'required|numeric|min:0',
    ];

    public function addItem()
    {
        $this->items[] = [
            'service_id' => '',
            'services_price' => '',
            'quadrant' => '',
            'tooth_number' => '',
            'note' => '',
        ];
    }

    public function removeItem($index)
    {
        $item = $this->items[$index] ?? null;
        if (isset($item['id'])) {
            Treatement_plan_item::where('id', $item['id'])->delete();
        }
        unset($this->items[$index]);
        $this->items = array_values($this->items);

        // Recalculate payment totals if a payment record exists
        if ($this->plan && $this->plan->payment) {
            // Refresh the relation to ensure accurate totals
            $total = $this->plan->treatement_plan_items()->sum('services_price');
            $this->plan->payment->update([
                'total_amount' => $total,
                'remaining_amount' => max($total - $this->plan->payment->paid_amount, 0),
            ]);
        }
    }

    public function mount($planId)
    {
        abort_unless(auth()->user()->can('treatment_plan.edit'), 403);
        $this->planId = $planId;
        $this->plan = Treatement_plan::with('treatement_plan_items', 'payment')->findOrFail($planId);
        $this->start_date = $this->plan->start_date->format('Y-m-d');
        $this->end_date = $this->plan->end_date->format('Y-m-d');
        $this->doctor = $this->plan->doctor_id;
        $this->status = $this->plan->status;
        $this->description = $this->plan->description;
        // Load existing items into items array for backward compatibility and general services
        foreach ($this->plan->treatement_plan_items as $item) {
            if ($item->is_general_service) {
                $this->generalServices[] = [
                    'id' => $item->id,
                    'service_id' => $item->service_id,
                    'note' => $item->note,
                    'discount_percentage' => $item->discount_percentage ?? 0,
                    'discount_amount' => $item->discount_amount ?? 0,
                ];
            } else {
                $this->items[] = [
                    'id' => $item->id,
                    'service_id' => $item->service_id,
                    'services_price' => $item->services_price,
                    'discount_percentage' => $item->discount_percentage ?? 0,
                    'discount_amount' => $item->discount_amount ?? 0,
                    'quadrant' => $item->quadrant,
                    'tooth_number' => $item->tooth_number,
                    'note' => $item->note,
                ];
            }
        }

        // Active services for the main treatment grid
        $this->services = Service::where('is_active', true)->get();
        // Inactive services for additional services section
        $this->additionalServices = Service::where('is_active', false)->get();
        $this->doctors = User::where('rolename', 'doctor')->get();
        $this->statuses = ['pending', 'in_progress', 'completed', 'cancelled'];

        // Set selected doctor name if doctor is selected
        if ($this->doctor) {
            $selectedDoctor = $this->doctors->find($this->doctor);
            if ($selectedDoctor) {
                $this->selectedDoctorName = $selectedDoctor->name;
            }
        }

        // Initialize treatment grid
        $this->initializeTreatmentGrid();
        $this->loadExistingDataIntoGrid();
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

        return User::where('rolename', 'doctor')
            ->where('name', 'like', '%'.$this->doctorSearch.'%')
            ->limit(10)
            ->get();
    }

    public function updatedDoctorSearch()
    {
        $this->showDoctorDropdown = ! empty($this->doctorSearch);
    }

    public function initializeTreatmentGrid()
    {
        // Initialize empty grid for all quadrants, teeth, and services
        $quadrants = ['Q1', 'Q2', 'Q3', 'Q4'];
        $teeth = [1, 2, 3, 4, 5, 6, 7, 8];

        foreach ($quadrants as $quadrant) {
            foreach ($teeth as $tooth) {
                foreach ($this->services as $service) {
                    $this->treatmentGrid[$quadrant][$tooth][$service->id] = [
                        'selected' => false,
                        'id' => null, // For tracking existing items during edit
                    ];
                }
            }
        }
    }

    public function loadExistingDataIntoGrid()
    {
        // Load existing tooth-specific treatments into the grid
        foreach ($this->items as $item) {
            if (! empty($item['quadrant']) && ! empty($item['tooth_number'])) {
                $quadrant = $item['quadrant'];
                $tooth = $item['tooth_number'];
                $serviceId = $item['service_id'];

                if (isset($this->treatmentGrid[$quadrant][$tooth][$serviceId])) {
                    $this->treatmentGrid[$quadrant][$tooth][$serviceId] = [
                        'selected' => true,
                        'id' => $item['id'],
                    ];
                }
            }
        }
    }

    public function toggleTreatment($quadrant, $tooth, $serviceId)
    {
        $this->treatmentGrid[$quadrant][$tooth][$serviceId]['selected'] =
            ! $this->treatmentGrid[$quadrant][$tooth][$serviceId]['selected'];
    }

    public function addGeneralService()
    {
        $this->generalServices[] = [
            'id' => null,
            'service_id' => '',
            'note' => '',
        ];
    }

    public function deleteGeneralService($index)
    {
        $service = $this->generalServices[$index] ?? null;
        if (isset($service['id']) && $service['id']) {
            // Delete from database if it exists
            Treatement_plan_item::where('id', $service['id'])->delete();
        }
        unset($this->generalServices[$index]);
        $this->generalServices = array_values($this->generalServices);
    }

    public function updatePlan()
    {
        $this->validate();
        DB::transaction(function () {
            $this->plan->update([
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'doctor_id' => $this->doctor,
                'status' => $this->status,
                'description' => $this->description,
            ]);

            // Delete all existing items that are not general services (we'll recreate them from grid)
            $this->plan->treatement_plan_items()->where('is_general_service', false)->delete();

            // Process grid-based selections
            foreach ($this->treatmentGrid as $quadrant => $quadrantData) {
                foreach ($quadrantData as $tooth => $toothData) {
                    foreach ($toothData as $serviceId => $treatment) {
                        if ($treatment['selected']) {
                            $service = Service::findOrFail($serviceId);
                            $basePrice = $service->base_price;

                            $this->plan->treatement_plan_items()->create([
                                'service_id' => $serviceId,
                                'services_price' => $basePrice,
                                'discount_percentage' => 0,
                                'discount_amount' => 0,
                                'final_price' => $basePrice,
                                'quadrant' => $quadrant,
                                'tooth_number' => $tooth,
                                'note' => '',
                                'is_general_service' => false,
                            ]);
                        }
                    }
                }
            }

            // Process general services
            foreach ($this->generalServices as $generalService) {
                if (! empty($generalService['service_id'])) {
                    $service = Service::findOrFail($generalService['service_id']);
                    $basePrice = $service->base_price;

                    if (isset($generalService['id']) && $generalService['id']) {
                        // Update existing general service
                        $item = Treatement_plan_item::find($generalService['id']);
                        if ($item) {
                            $item->update([
                                'service_id' => $generalService['service_id'],
                                'services_price' => $basePrice,
                                'discount_percentage' => 0,
                                'discount_amount' => 0,
                                'final_price' => $basePrice,
                                'note' => $generalService['note'] ?? '',
                            ]);
                        }
                    } else {
                        // Create new general service
                        $this->plan->treatement_plan_items()->create([
                            'service_id' => $generalService['service_id'],
                            'services_price' => $basePrice,
                            'discount_percentage' => 0,
                            'discount_amount' => 0,
                            'final_price' => $basePrice,
                            'note' => $generalService['note'] ?? '',
                            'is_general_service' => true,
                            'quadrant' => null,
                            'tooth_number' => null,
                        ]);
                    }
                }
            }

            // Recalculate payment totals based on final prices
            $total = $this->plan->treatement_plan_items()->sum('final_price');
            if ($this->plan->payment) {
                $payment = $this->plan->payment;

                // If this is the first time setting original_amount, set it to the new total
                if ($payment->original_amount == 0) {
                    $payment->original_amount = $total;
                }

                // Only update total_amount if no discounts have been applied
                if ($payment->discount_percentage == 0 && $payment->discount_amount == 0) {
                    $payment->total_amount = $total;
                    $payment->original_amount = $total;
                } else {
                    // Recalculate with existing discounts
                    $discountAmount = $payment->discount_amount + ($payment->original_amount * $payment->discount_percentage / 100);
                    $payment->original_amount = $total;
                    $payment->total_amount = max($total - $discountAmount, 0);
                }

                $payment->remaining_amount = max($payment->total_amount - $payment->paid_amount, 0);
                $payment->save();
            }
        });

        session()->flash('message', __('treatment_plan.plan_updated_successfully'));

        return redirect()->route('patients.show', $this->plan->patient_id);
    }

    public function render()
    {
        return view('livewire.edit-treatement-plan');
    }
}
