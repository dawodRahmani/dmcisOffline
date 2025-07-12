<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Laboratory;
use App\Models\LabOrder;
use App\Models\LabOrderItem;
use App\Models\LabService;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;

class OrderEdit extends Component
{
    public Laboratory $lab;
    public LabOrder $order;

    public $patient_id;
    public $order_date;
    public $due_date;
    public $notes;
    public $status;
    public $statuses = [];
    public $orderItems = [];
    public $subtotal = 0;
    public $total_amount = 0;

    public function mount(Laboratory $lab, LabOrder $order)
    {
        abort_unless(auth()->user()->can('lab.orders.edit'), 403);
        $this->lab = $lab;
        $this->order = $order->load('items');
        $this->patient_id = $order->patient_id;
        $this->order_date = optional($order->order_date)->format('Y-m-d');
        $this->due_date = optional($order->due_date)->format('Y-m-d');
        $this->notes = $order->notes;
        $this->status = $order->status;
        $this->statuses = LabOrder::statuses();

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
            'status' => 'required|in:' . implode(',', LabOrder::statuses()),
        ];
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
            if (!empty($item['lab_service_id'])) {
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

    public function save()
    {
        $this->validate();
        $this->calculateTotals();

        // Automatically progress status when editing if no change was made
        if ($this->order->status === LabOrder::STATUS_PENDING && $this->status === $this->order->status) {
            $this->status = LabOrder::STATUS_IN_PROGRESS;
        }

        $this->order->update([
            'patient_id' => $this->patient_id,
            'order_date' => $this->order_date,
            'due_date' => $this->due_date,
            'status' => $this->status,
            'subtotal' => $this->subtotal,
            'total_amount' => $this->total_amount,
            'balance_due' => $this->total_amount - $this->order->paid_amount,
            'notes' => $this->notes,
        ]);

        if ($this->status === LabOrder::STATUS_DELIVERED) {
            $this->order->markDelivered();
        }

        $this->order->items()->delete();
        foreach ($this->orderItems as $item) {
            LabOrderItem::create([
                'lab_order_id' => $this->order->id,
                'lab_service_id' => $item['lab_service_id'],
                'tooth_numbers' => $item['tooth_numbers'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['total_price'],
                'notes' => $item['notes'],
            ]);
        }

        session()->flash('message', 'Order updated successfully.');

        return redirect()->route('LabOrders.show', [$this->lab->id, $this->order->id]);
    }

    public function render()
    {
        return view('livewire.admin.order-edit', [
            'patients' => Patient::all(),
            'services' => $this->lab->services()->where('is_active', true)->get(),
            'statuses' => $this->statuses,
        ]);
    }
}
