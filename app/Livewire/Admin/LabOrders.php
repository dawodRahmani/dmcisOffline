<?php

namespace App\Livewire\Admin;

use App\Models\Laboratory;
use App\Models\LabOrder;
use App\Models\LabOrderItem;
use App\Models\LabService;
use App\Models\Patient;
use App\Models\Setting;
use App\Services\ShamsiDateConverter;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class LabOrders extends Component
{
    use WithPagination;

    public Laboratory $lab;

    public $order_id;

    public $patient_id;

    public $order_date;

    public $due_date;

    public $notes;

    public $status = 'pending';

    public $orderItems = [];

    public $subtotal = 0;

    public $total_amount = 0;

    public $isModalOpen = false;

    public $search = '';

    public $patientSearch = '';

    public function mount(Laboratory $lab)
    {
        abort_unless(auth()->user()->can('lab.orders.view'), 403);
        $this->lab = $lab;
    }

    protected function rules()
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'order_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:order_date',
            'orderItems' => 'required|array|min:1',
            'orderItems.*.lab_service_id' => 'required|exists:lab_services,id',
            'orderItems.*.quantity' => 'required|integer|min:1',
        ];
    }

    public function render()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';

        $orders = $this->lab->orders()
            ->with('patient')
            ->when($this->search, function ($query) {
                $query->where('order_number', 'like', '%'.$this->search.'%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.lab-orders', [
            'orders' => $orders,
            'patients' => Patient::where('full_name', 'like', '%'.$this->patientSearch.'%')->get(),
            'services' => $this->lab->services()->where('is_active', true)->get(),
            'calendar_type' => $calendar_type,
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
        ]);
    }

    public function create()
    {
        $this->reset(['order_id', 'patient_id', 'order_date', 'due_date', 'notes', 'status', 'orderItems', 'subtotal', 'total_amount']);

        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $this->order_date = ShamsiDateConverter::getCurrentShamsiDate();
        } else {
            $this->order_date = now()->format('Y-m-d');
        }

        $this->status = 'pending';
        $this->addItem();
        $this->isModalOpen = true;
    }

    public function addItem()
    {
        $this->orderItems[] = [
            'lab_service_id' => '',
            'tooth_numbers' => '',
            'quantity' => 1,
            'unit_price' => 0,
            'total_price' => 0,
            'notes' => '',
        ];
    }

    public function removeItem($index)
    {
        unset($this->orderItems[$index]);
        $this->orderItems = array_values($this->orderItems);
        $this->calculateTotals();
    }

    public function updatedOrderItems($value, $name)
    {
        foreach ($this->orderItems as $index => $item) {
            if (! empty($item['lab_service_id'])) {
                $service = LabService::find($item['lab_service_id']);
                if ($service) {
                    $this->orderItems[$index]['unit_price'] = $service->unit_price;
                }
            }

            $qty = $item['quantity'] ?? 1;
            $unit = $this->orderItems[$index]['unit_price'] ?? 0;
            $this->orderItems[$index]['total_price'] = $qty * $unit;
        }

        $this->calculateTotals();
    }

    protected function calculateTotals()
    {
        $subtotal = 0;
        foreach ($this->orderItems as $item) {
            $subtotal += $item['total_price'] ?? 0;
        }
        $this->subtotal = $subtotal;
        $this->total_amount = $subtotal;
    }

    public function edit($orderId)
    {
        $order = LabOrder::with('items')->findOrFail($orderId);
        
        $this->order_id = $order->id;
        $this->patient_id = $order->patient_id;
        $this->status = $order->status;
        $this->notes = $order->notes;

        // Convert dates based on calendar type
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $this->order_date = ShamsiDateConverter::toShamsi($order->order_date->format('Y-m-d'));
            $this->due_date = $order->due_date ? ShamsiDateConverter::toShamsi($order->due_date->format('Y-m-d')) : null;
        } else {
            $this->order_date = $order->order_date->format('Y-m-d');
            $this->due_date = $order->due_date ? $order->due_date->format('Y-m-d') : null;
        }

        // Load order items
        $this->orderItems = [];
        foreach ($order->items as $item) {
            $this->orderItems[] = [
                'lab_service_id' => $item->lab_service_id,
                'tooth_numbers' => $item->tooth_numbers,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total_price' => $item->total_price,
                'notes' => $item->notes,
            ];
        }

        $this->calculateTotals();
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();
        $this->calculateTotals();

        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        $order_date = $this->order_date;
        $due_date = $this->due_date;

        if ($calendar_type === 'shamsi') {
            $order_date = ShamsiDateConverter::toGregorian($this->order_date);
            if ($this->due_date) {
                $due_date = ShamsiDateConverter::toGregorian($this->due_date);
            }
        }

        if ($this->order_id) {
            // Update existing order
            $order = LabOrder::findOrFail($this->order_id);
            $order->update([
                'patient_id' => $this->patient_id,
                'order_date' => $order_date,
                'due_date' => $due_date,
                'status' => $this->status,
                'subtotal' => $this->subtotal,
                'total_amount' => $this->total_amount,
                'balance_due' => $this->total_amount - $order->paid_amount,
                'notes' => $this->notes,
            ]);

            // Delete existing items
            $order->items()->delete();

            // Create new items
            foreach ($this->orderItems as $item) {
                LabOrderItem::create([
                    'lab_order_id' => $order->id,
                    'lab_service_id' => $item['lab_service_id'],
                    'tooth_numbers' => $item['tooth_numbers'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['total_price'],
                    'notes' => $item['notes'],
                ]);
            }

            session()->flash('message', __('lab.order_updated_successfully'));
        } else {
            // Create new order
            $order = LabOrder::create([
                'order_number' => 'LO-'.now()->format('YmdHis'),
                'patient_id' => $this->patient_id,
                'laboratory_id' => $this->lab->id,
                'order_date' => $order_date,
                'due_date' => $due_date,
                'status' => $this->status,
                'subtotal' => $this->subtotal,
                'total_amount' => $this->total_amount,
                'paid_amount' => 0,
                'balance_due' => $this->total_amount,
                'notes' => $this->notes,
                'created_by' => Auth::id(),
            ]);

            foreach ($this->orderItems as $item) {
                LabOrderItem::create([
                    'lab_order_id' => $order->id,
                    'lab_service_id' => $item['lab_service_id'],
                    'tooth_numbers' => $item['tooth_numbers'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['total_price'],
                    'notes' => $item['notes'],
                ]);
            }

            session()->flash('message', __('lab.order_created_successfully'));
        }

        $this->isModalOpen = false;
        $this->reset(['order_id', 'patient_id', 'order_date', 'due_date', 'notes', 'status', 'orderItems', 'subtotal', 'total_amount']);
    }
}
