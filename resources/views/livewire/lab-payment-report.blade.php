<x-report-layout :title="__('lab.payment_report_title')" :subtitle="__('lab.payment_report_for_order', ['number' => $order->order_number])">
    
    <!-- Order Information -->
    <div class="section">
        <div class="section-header">
            {{ __('lab.order_information') }}
        </div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">{{ __('lab.order_number') }}:</div>
                    <div class="info-value">{{ $order->order_number }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('lab.patient') }}:</div>
                    <div class="info-value">{{ $order->patient->full_name ?? '' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('lab.laboratory_label') }}:</div>
                    <div class="info-value">{{ $order->laboratory->name ?? '' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('Order Date') }}:</div>
                    <div class="info-value">{{ $order->created_at->format('Y-m-d') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('Total Amount') }}:</div>
                    <div class="info-value">AFG {{ number_format($order->total_amount ?? 0, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    @if($order->payments && $order->payments->count())
        <!-- Payment History -->
        <div class="section">
            <div class="section-header">
                {{ __('Payment History') }}
            </div>
            <div class="section-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('lab.payment_date') }}</th>
                            <th>{{ __('lab.amount') }}</th>
                            <th>{{ __('lab.method') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                                <td class="amount amount-positive">AFG {{ number_format($payment->amount, 2) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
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

    <!-- Payment Summary -->
    <div class="section">
        <div class="section-header">
            {{ __('Payment Summary') }}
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
                        <td>{{ __('Total Order Amount') }}</td>
                        <td class="amount amount-positive">AFG {{ number_format($order->total_amount ?? 0, 2) }}</td>
                        <td>
                            <span class="status-badge status-approved">{{ __('Total') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td>{{ __('lab.total_paid') }}</td>
                        <td class="amount amount-positive">AFG {{ number_format($order->paid_amount, 2) }}</td>
                        <td>
                            <span class="status-badge status-paid">{{ __('Received') }}</span>
                        </td>
                    </tr>
                    <tr style="background: #f8f9fa; font-weight: bold;">
                        <td>{{ __('lab.balance_due_label') }}</td>
                        <td class="amount {{ $order->balance_due > 0 ? 'amount-negative' : 'amount-positive' }}">
                            AFG {{ number_format($order->balance_due, 2) }}
                        </td>
                        <td>
                            @if($order->balance_due > 0)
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
                    @if($order->balance_due <= 0)
                        {{ __('PAID IN FULL') }}
                    @elseif($order->paid_amount > 0)
                        {{ __('PARTIALLY PAID') }}
                    @else
                        {{ __('UNPAID') }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Report Information -->
    <div class="section">
        <div class="section-header">
            {{ __('Report Information') }}
        </div>
        <div class="section-content">
            <div style="font-size: 10px; color: #718096; line-height: 1.6;">
                <p><strong>{{ __('Report Generated') }}:</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
                <p><strong>{{ __('Generated By') }}:</strong> {{ auth()->user()->name ?? 'System' }}</p>
                <p><strong>{{ __('Total Payments') }}:</strong> {{ $order->payments->count() ?? 0 }}</p>
                <p><strong>{{ __('Currency') }}:</strong> AFG (Afghan Afghani)</p>
                
                @if($order->balance_due > 0)
                    <div style="margin-top: 15px; padding: 10px; background: #fef5e7; border: 1px solid #f6ad55; border-radius: 5px;">
                        <strong style="color: #744210;">{{ __('Outstanding Balance') }}:</strong>
                        {{ __('This order has a remaining balance of AFG') }} {{ number_format($order->balance_due, 2) }} {{ __('that requires payment.') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-report-layout>
