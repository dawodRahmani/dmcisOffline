<?php

namespace App\Livewire\Admin;

use App\Models\Laboratory;
use App\Models\LabOrder;
use App\Models\LabPayment;
use App\Models\Setting;
use App\Services\ShamsiDateConverter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LabOrderPayments extends Component
{
    public Laboratory $lab;

    public LabOrder $order;

    public $payment_date;

    public $amount;

    public $payment_method;

    public $reference_number;

    public $notes;

    public $isModalOpen = false;

    public function mount(Laboratory $lab, LabOrder $order)
    {
        abort_unless(auth()->user()->can('lab.orders.view'), 403);
        $this->lab = $lab;
        $this->order = $order->load('payments');

        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $this->payment_date = ShamsiDateConverter::getCurrentShamsiDate();
        } else {
            $this->payment_date = now()->format('Y-m-d');
        }
    }

    protected function rules()
    {
        $maxAmount = $this->order->balance_due;

        return [
            'payment_date' => 'required|date',
            'amount' => "required|numeric|min:0.01|max:$maxAmount",
            'payment_method' => 'nullable|string|max:255',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ];
    }

    protected function messages()
    {
        return [
            'amount.max' => __('lab.payment_exceeds_balance', ['balance' => number_format($this->order->balance_due, 2)]),
        ];
    }

    public function create()
    {
        // Prevent creating payment if order is already fully paid
        if ($this->order->balance_due <= 0) {
            session()->flash('message', __('lab.order_fully_paid_message'));

            return;
        }

        $this->reset(['amount', 'payment_method', 'reference_number', 'notes']);

        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $this->payment_date = ShamsiDateConverter::getCurrentShamsiDate();
        } else {
            $this->payment_date = now()->format('Y-m-d');
        }

        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        $payment_date = $this->payment_date;

        if ($calendar_type === 'shamsi') {
            $payment_date = ShamsiDateConverter::toGregorian($this->payment_date);
        }

        LabPayment::create([
            'laboratory_id' => $this->lab->id,
            'lab_order_id' => $this->order->id,
            'payment_date' => $payment_date,
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'reference_number' => $this->reference_number,
            'notes' => $this->notes,
            'created_by' => Auth::id(),
        ]);

        $this->order->refresh();
        $this->isModalOpen = false;
        session()->flash('message', __('lab.payment_recorded_successfully'));
    }

    public function downloadInvoice($paymentId)
    {
        $payment = LabPayment::with('order.patient', 'laboratory')->findOrFail($paymentId);

        $pdf = Pdf::loadView('livewire.lab-payment-invoice', [
            'payment' => $payment,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'lab-payment-'.$payment->id.'.pdf');
    }

    public function downloadReport()
    {
        $order = $this->order->load('payments', 'patient');
        $pdf = Pdf::loadView('livewire.lab-payment-report', [
            'order' => $order,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'lab-payment-report-'.$order->id.'.pdf');
    }

    public function render()
    {
        $this->order->load('payments');
        $calendar_type = Setting::first()->calendar_type ?? 'AD';

        return view('livewire.admin.lab-order-payments', [
            'calendar_type' => $calendar_type,
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
        ]);
    }
}
