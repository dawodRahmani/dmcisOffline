<x-report-layout :title="__('payment.Payment Invoice')" :subtitle="'Invoice #' . $payment->id">
    
    <!-- Patient Information -->
    <div class="section">
        <div class="section-header">
            {{ __('payment.Patient Information') }}
        </div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">{{ __('patient.name') }}:</div>
                    <div class="info-value">{{ $payment->treatmentPlan->patient->full_name }} {{ $payment->treatmentPlan->patient->surname }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('payment.Patient Code') }}:</div>
                    <div class="info-value">{{ $payment->treatmentPlan->patient->patient_code }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('messages.phone') }}:</div>
                    <div class="info-value">{{ $payment->treatmentPlan->patient->phone }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('payment.Treatment Plan') }}:</div>
                    <div class="info-value">{{ $payment->treatmentPlan->description }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('payment.Invoice Date') }}:</div>
                    <div class="info-value">{{ $payment->created_at->format('Y-m-d H:i') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Details -->
    <div class="section">
        <div class="section-header">
            {{ __('payment.Payment Details') }}
        </div>
        <div class="section-content">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('payment.Description') }}</th>
                        <th>{{ __('payment.Amount') }}</th>
                        <th>{{ __('payment.Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ __('payment.Total Treatment Amount') }}</td>
                        <td class="amount amount-positive">AFG {{ number_format($payment->total_amount, 2) }}</td>
                        <td>
                            <span class="status-badge status-approved">{{ __('payment.Calculated') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td>{{ __('payment.Amount Paid') }}</td>
                        <td class="amount amount-positive">AFG {{ number_format($payment->paid_amount, 2) }}</td>
                        <td>
                            <span class="status-badge status-paid">{{ __('payment.Received') }}</span>
                        </td>
                    </tr>
                    <tr style="background: #f8f9fa; font-weight: bold;">
                        <td>{{ __('payment.Remaining Balance') }}</td>
                        <td class="amount {{ $payment->remaining_amount > 0 ? 'amount-negative' : 'amount-positive' }}">
                            AFG {{ number_format($payment->remaining_amount, 2) }}
                        </td>
                        <td>
                            @if($payment->remaining_amount > 0)
                                <span class="status-badge status-pending">{{ __('payment.Outstanding') }}</span>
                            @else
                                <span class="status-badge status-paid">{{ __('payment.Paid in Full') }}</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Payment Status Summary -->
            <div class="summary-box">
                <div class="summary-label">{{ __('payment.Payment Status') }}</div>
                <div class="summary-value">
                    @if($payment->remaining_amount <= 0)
                        {{ __('payment.PAID IN FULL') }}
                    @elseif($payment->paid_amount > 0)
                        {{ __('payment.PARTIALLY PAID') }}
                    @else
                        {{ __('payment.UNPAID') }}
                    @endif
                </div>
            </div>
        </div>
    </div>



</x-report-layout>