<?php

namespace App\Livewire\Admin;

use App\Models\Laboratory;
use App\Models\LabOrder;
use Livewire\Component;

class OrderShow extends Component
{
    public Laboratory $lab;

    public LabOrder $order;

    public function mount(Laboratory $lab, LabOrder $order)
    {
        abort_unless(auth()->user()->can('lab.orders.view'), 403);
        $this->lab = $lab;
        $this->order = $order->load(['patient', 'items.service']);
    }

    public function render()
    {
        return view('livewire.admin.order-show');
    }
}
