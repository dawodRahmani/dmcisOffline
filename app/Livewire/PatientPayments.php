<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Patient;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;

class PatientPayments extends Component
{
    public $patient;
    public $showPaymentModal = false;
    public $paymentId;
    public $paymentAmount;

    protected $rules = [
        'paymentAmount' => 'required|numeric|min:0.01',
    ];

    public function mount(Patient $patient)
    {
        abort_unless(auth()->user()->can('payment.view'), 403);
        $this->patient = Patient::with(['payments'])->find($patient->id);
    }

    public function openPaymentModal($paymentId)
    {
        $this->resetValidation();
        $this->paymentAmount = null;
        $this->paymentId = $paymentId;
        $this->showPaymentModal = true;
    }

    public function closePaymentModal()
    {
        $this->showPaymentModal = false;
    }

    public function processPayment()
    {
        $this->validate();

        $payment = Payment::findOrFail($this->paymentId);
        if ($this->paymentAmount > $payment->remaining_amount) {
            $this->addError('paymentAmount', 'Payment exceeds remaining amount.');
            return;
        }

        $payment->paid_amount += $this->paymentAmount;
        $payment->remaining_amount -= $this->paymentAmount;
        $payment->updatePaymentStatus();

        $this->patient = Patient::with(['payments'])->find($this->patient->id);
        $this->closePaymentModal();
        session()->flash('message', 'Payment updated successfully.');
    }

    public function downloadInvoice($paymentId)
    {
        $payment = Payment::with('treatmentPlan.patient')->findOrFail($paymentId);

        $pdf = Pdf::loadView('livewire.payment-invoice', [
            'payment' => $payment,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'invoice-' . $payment->id . '.pdf');
    }

    public function printInvoice($paymentId)
    {
        $payment = Payment::with('treatmentPlan.patient')->findOrFail($paymentId);

        $pdf = Pdf::loadView('livewire.thermal-invoice', [
            'payment' => $payment,
        ])->setPaper([0, 0, 226.77, 500], 'portrait');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'invoice-' . $payment->id . '.pdf');
    }

    public function render()
    {
        return view('livewire.components.patient-tabs-payment');
    }
}
