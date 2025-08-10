<x-report-layout :title="__('lab.lab_payment_invoice')" :subtitle="'Payment #' . $payment->id">
    
    <!-- Laboratory Information --><div class="section">
        <div class="section-header">
            {{ __('lab.laboratory_information') }}
        </div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">{{ __('lab.laboratory_label') }}:</div>
                    <div class="info-value">{{ $payment->laboratory->name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('lab.patient') }}:</div>
                    <div class="info-value">{{ $payment->order->patient->full_name ?? '' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('lab.payment_date') }}:</div>
                    <div class="info-value">{{ $payment->payment_date->format('Y-m-d') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('lab.order_number') }}:</div>
                    <div class="info-value">{{ $payment->order->order_number }}</div>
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
                        <td>{{ __('lab.total_amount') }}</td>
                        <td class="amount amount-positive">AFG {{ number_format($payment->order->total_amount, 2) }}</td>
                        <td>
                            <span class="status-badge status-approved">{{ __('Total') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td>{{ __('lab.paid_to_date') }}</td>
                        <td class="amount amount-positive">AFG {{ number_format($payment->order->paid_amount, 2) }}</td>
                        <td>
                            <span class="status-badge status-paid">{{ __('Paid') }}</span>
                        </td>
                    </tr>
                    <tr style="background: #f8f9fa; font-weight: bold;">
                        <td>{{ __('lab.balance_due_label') }}</td>
                        <td class="amount {{ $payment->order->balance_due > 0 ? 'amount-negative' : 'amount-positive' }}">
                            AFG {{ number_format($payment->order->balance_due, 2) }}
                        </td>
                        <td>
                            @if($payment->order->balance_due > 0)
                                <span class="status-badge status-pending">{{ __('Outstanding') }}</span>
                            @else
                                <span class="status-badge status-paid">{{ __('Paid in Full') }}</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Payment Summary -->
            <div class="summary-box">
                <div class="summary-label">{{ __('Payment Status') }}</div>
                <div class="summary-value">
                    @if($payment->order->balance_due <= 0)
                        {{ __('PAID IN FULL') }}
                    @else
                        {{ __('BALANCE DUE: AFG ') . number_format($payment->order->balance_due, 2) }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($payment->notes)
        <!-- Payment Notes -->
        <div class="section">
            <div class="section-header">
                {{ __('lab.notes_label') }}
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
                <p><strong>{{ __('Lab Services') }}:</strong> {{ __('All laboratory services as ordered') }}</p>
                <p><strong>{{ __('Payment Methods') }}:</strong> {{ __('Cash, Bank Transfer, Credit Card') }}</p>
                <p><strong>{{ __('Important') }}:</strong> {{ __('Please keep this invoice for your records.') }}</p>
                
                @if($payment->order->balance_due > 0)
                    <div style="margin-top: 15px; padding: 10px; background: #fef5e7; border: 1px solid #f6ad55; border-radius: 5px;">
                        <strong style="color: #744210;">{{ __('Outstanding Balance') }}:</strong>
                        {{ __('Please settle the remaining balance of AFG') }} {{ number_format($payment->order->balance_due, 2) }} {{ __('for the laboratory services.') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-report-layout>
