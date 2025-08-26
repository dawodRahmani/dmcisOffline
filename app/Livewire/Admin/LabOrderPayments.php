<?php

namespace App\Livewire\Admin;

use App\Models\Laboratory;
use App\Models\LabOrder;
use App\Models\LabPayment;
use App\Models\Setting;
use App\Services\PersianPdfService;
use App\Services\ShamsiDateConverter;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LabOrderPayments extends Component
{
    public Laboratory $lab;

    public LabOrder $order;

    public $payment_date;

    public $amount;

    public $notes;

    public $isModalOpen = false;

    public function mount(Laboratory $lab, LabOrder $order)
    {
        abort_unless(auth()->user()->can('lab.orders.view'), 403);
        $this->lab = $lab;
        $this->order = $order->load('payments');
    }

    protected function rules()
    {
        $maxAmount = $this->order->balance_due;

        return [
            'amount' => "required|numeric|min:0.01|max:$maxAmount",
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

        $this->reset(['amount', 'notes']);

        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        // Always use today's date
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $payment_date = ShamsiDateConverter::toGregorian(ShamsiDateConverter::getCurrentShamsiDate());
        } else {
            $payment_date = now()->format('Y-m-d');
        }

        LabPayment::create([
            'laboratory_id' => $this->lab->id,
            'lab_order_id' => $this->order->id,
            'payment_date' => $payment_date,
            'amount' => $this->amount,
            'payment_method' => 'Cash', // Default payment method
            'reference_number' => null,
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

        return PersianPdfService::streamDownload(
            'livewire.lab-payment-invoice',
            ['payment' => $payment],
            'lab-payment-'.$payment->id.'.pdf'
        );
    }

    public function downloadReport()
    {
        $order = $this->order->load('payments', 'patient');

        return PersianPdfService::streamDownload(
            'livewire.lab-payment-report',
            ['order' => $order],
            'lab-payment-report-'.$order->id.'.pdf'
        );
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
