<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\Payment;
use App\Services\PersianPdfService;
use Livewire\Component;

class PatientPayments extends Component
{
    public $patient;

    public $showPaymentModal = false;

    public $showDiscountModal = false;

    public $paymentId;

    public $paymentAmount;

    public $selectedPayment;

    public $discountPercentage = 0;

    public $discountAmount = 0;

    protected $rules = [
        'paymentAmount' => 'required|numeric|min:0.01',
        'discountPercentage' => 'nullable|numeric|min:0|max:100',
        'discountAmount' => 'nullable|numeric|min:0',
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
        session()->flash('message', __('messages.payment_updated'));
    }

    public function downloadInvoice($paymentId)
    {
        $payment = Payment::with('treatmentPlan.patient')->findOrFail($paymentId);

        return PersianPdfService::streamDownload(
            'livewire.payment-invoice',
            ['payment' => $payment],
            'invoice-'.$payment->id.'.pdf'
        );
    }

    public function printInvoice($paymentId)
    {
        $payment = Payment::with('treatmentPlan.patient')->findOrFail($paymentId);

        return PersianPdfService::streamDownload(
            'livewire.thermal-invoice-simple',
            ['payment' => $payment],
            'invoice-'.$payment->id.'.pdf',
            'A4',
            'P'
        );
    }

    public function openDiscountModal($paymentId)
    {
        $this->resetValidation();
        $this->selectedPayment = Payment::findOrFail($paymentId);
        $this->discountPercentage = $this->selectedPayment->discount_percentage ?? 0;
        $this->discountAmount = $this->selectedPayment->discount_amount ?? 0;
        $this->showDiscountModal = true;
    }

    public function closeDiscountModal()
    {
        $this->showDiscountModal = false;
        $this->reset(['selectedPayment', 'discountPercentage', 'discountAmount']);
    }

    public function applyDiscount()
    {
        // Clean up empty values before validation
        if ($this->discountPercentage === '' || $this->discountPercentage === null) {
            $this->discountPercentage = 0;
        }
        if ($this->discountAmount === '' || $this->discountAmount === null) {
            $this->discountAmount = 0;
        }

        $this->validate([
            'discountPercentage' => 'numeric|min:0|max:100',
            'discountAmount' => 'numeric|min:0',
        ]);

        $payment = $this->selectedPayment;

        // Get original amount (if not set, set it to current total_amount)
        $originalAmount = $payment->original_amount > 0 ? $payment->original_amount : $payment->total_amount;

        // Ensure values are numeric and handle empty strings
        $discountPercentage = (float) ($this->discountPercentage ?: 0);
        $discountAmount = (float) ($this->discountAmount ?: 0);

        // Calculate total discount
        $totalDiscountAmount = $discountAmount;
        if ($discountPercentage > 0) {
            $totalDiscountAmount += ($originalAmount * $discountPercentage / 100);
        }

        // Calculate final amount (cannot be negative)
        $finalAmount = max($originalAmount - $totalDiscountAmount, 0);

        // Update the payment
        $payment->update([
            'original_amount' => $originalAmount,
            'discount_percentage' => $discountPercentage,
            'discount_amount' => $totalDiscountAmount,
            'total_amount' => $finalAmount,
            'remaining_amount' => max($finalAmount - $payment->paid_amount, 0),
        ]);

        // Update payment status
        $payment->updatePaymentStatus();

        // Refresh data
        $this->patient = Patient::with(['payments'])->find($this->patient->id);
        $this->closeDiscountModal();
        session()->flash('message', 'Discount applied successfully!');
    }

    public function render()
    {
        return view('livewire.components.patient-tabs-payment');
    }
}
