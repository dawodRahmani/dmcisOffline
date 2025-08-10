<x-report-layout :title="__('Payment Invoice')" :subtitle="'Invoice #' . $payment->id">
    
    <!-- Patient Information -->
    <div class="section">
        <div class="section-header">
            {{ __('Patient Information') }}
        </div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">{{ __('patient.name') }}:</div>
                    <div class="info-value">{{ $payment->treatmentPlan->patient->full_name }} {{ $payment->treatmentPlan->patient->surname }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('Patient Code') }}:</div>
                    <div class="info-value">{{ $payment->treatmentPlan->patient->patient_code }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('messages.phone') }}:</div>
                    <div class="info-value">{{ $payment->treatmentPlan->patient->phone }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('Treatment Plan') }}:</div>
                    <div class="info-value">{{ $payment->treatmentPlan->description }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('Invoice Date') }}:</div>
                    <div class="info-value">{{ $payment->created_at->format('Y-m-d H:i') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Details -->
    <div class="section">
        <div class="section-header">
            {{ __('Payment Details') }}
        </div>
        <div class="section-content">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ __('Total Treatment Amount') }}</td>
                        <td class="amount amount-positive">AFG {{ number_format($payment->total_amount, 2) }}</td>
                        <td>
                            <span class="status-badge status-approved">{{ __('Calculated') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td>{{ __('Amount Paid') }}</td>
                        <td class="amount amount-positive">AFG {{ number_format($payment->paid_amount, 2) }}</td>
                        <td>
                            <span class="status-badge status-paid">{{ __('Received') }}</span>
                        </td>
                    </tr>
                    <tr style="background: #f8f9fa; font-weight: bold;">
                        <td>{{ __('Remaining Balance') }}</td>
                        <td class="amount {{ $payment->remaining_amount > 0 ? 'amount-negative' : 'amount-positive' }}">
                            AFG {{ number_format($payment->remaining_amount, 2) }}
                        </td>
                        <td>
                            @if($payment->remaining_amount > 0)
                                <span class="status-badge status-pending">{{ __('Outstanding') }}</span>
                            @else
                                <span class="status-badge status-paid">{{ __('Paid in Full') }}</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Payment Status Summary -->
            <div class="summary-box">
                <div class="summary-label">{{ __('Payment Status') }}</div>
                <div class="summary-value">
                    @if($payment->remaining_amount <= 0)
                        {{ __('PAID IN FULL') }}
                    @elseif($payment->paid_amount > 0)
                        {{ __('PARTIALLY PAID') }}
                    @else
                        {{ __('UNPAID') }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($payment->paymentItems && $payment->paymentItems->count())
        <!-- Payment History -->
        <div class="section">
            <div class="section-header">
                {{ __('Payment History') }}
            </div>
            <div class="section-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Method') }}</th>
                            <th>{{ __('Reference') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payment->paymentItems as $item)
                            <tr>
                                <td>{{ $item->created_at->format('Y-m-d H:i') }}</td>
                                <td class="amount amount-positive">AFG {{ number_format($item->amount, 2) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $item->payment_method)) }}</td>
                                <td>{{ $item->reference_number ?? '-' }}</td>
                                <td>
                                    <span class="status-badge status-paid">{{ __('Confirmed') }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($payment->notes)
        <!-- Additional Notes -->
        <div class="section">
            <div class="section-header">
                {{ __('Notes') }}
            </div>
            <div class="section-content">
                <p style="padding: 15px; background: #f7fafc; border-radius: 5px; border-left: 4px solid #4299e1;">
                    {{ $payment->notes }}
                </p>
            </div>
        </div>
    @endif

    <!-- Payment Instructions -->
    <div class="section">
        <div class="section-header">
            {{ __('Payment Information') }}
        </div>
        <div class="section-content">
            <div style="font-size: 10px; color: #718096; line-height: 1.6;">
                <p><strong>{{ __('Payment Methods Accepted') }}:</strong> Cash, Bank Transfer, Credit Card</p>
                <p><strong>{{ __('Office Hours') }}:</strong> Saturday - Thursday: 8:00 AM - 6:00 PM</p>
                <p><strong>{{ __('Important') }}:</strong> {{ __('Please keep this invoice for your records. Payment receipts will be issued upon payment completion.') }}</p>
                
                @if($payment->remaining_amount > 0)
                    <div style="margin-top: 15px; padding: 10px; background: #fef5e7; border: 1px solid #f6ad55; border-radius: 5px;">
                        <strong style="color: #744210;">{{ __('Outstanding Balance') }}:</strong>
                        {{ __('Please settle the remaining balance of AFG') }} {{ number_format($payment->remaining_amount, 2) }} {{ __('at your earliest convenience.') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-report-layout>