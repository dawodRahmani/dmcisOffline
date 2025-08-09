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
        foreach ($this->plan->treatement_plan_items as $item) {
            $this->items[] = [
                'id' => $item->id,
                'service_id' => $item->service_id,
                'services_price' => $item->services_price,
                'quadrant' => $item->quadrant,
                'tooth_number' => $item->tooth_number,
                'note' => $item->note,
            ];
        }
        $this->services = Service::all();
        $this->doctors = User::where('rolename', 'doctor')->get();
        $this->statuses = ['pending', 'in_progress', 'completed', 'cancelled'];

        // Set selected doctor name if doctor is selected
        if ($this->doctor) {
            $selectedDoctor = $this->doctors->find($this->doctor);
            if ($selectedDoctor) {
                $this->selectedDoctorName = $selectedDoctor->name;
            }
        }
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
            foreach ($this->items as $data) {
                if (isset($data['id'])) {
                    $item = Treatement_plan_item::find($data['id']);
                    if ($item) {
                        $item->update([
                            'service_id' => $data['service_id'],
                            'services_price' => $data['services_price'],
                            'quadrant' => $data['quadrant'],
                            'tooth_number' => $data['tooth_number'],
                            'note' => $data['note'],
                        ]);
                    }
                } else {
                    $this->plan->treatement_plan_items()->create([
                        'service_id' => $data['service_id'],
                        'services_price' => $data['services_price'],
                        'quadrant' => $data['quadrant'],
                        'tooth_number' => $data['tooth_number'],
                        'note' => $data['note'],
                        'is_general_service' => empty($data['quadrant']) && empty($data['tooth_number']),
                    ]);
                }
            }
            $total = $this->plan->treatement_plan_items()->sum('services_price');
            if ($this->plan->payment) {
                $payment = $this->plan->payment;
                $payment->total_amount = $total;
                $payment->remaining_amount = max($total - $payment->paid_amount, 0);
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
