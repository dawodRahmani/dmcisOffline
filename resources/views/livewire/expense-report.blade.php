<x-report-layout :title="__('expense.expense_report')" :subtitle="ucfirst($type) . ' ' . __('Expenses')">
    
    <!-- Report Parameters -->
    <div class="section">
        <div class="section-header">
            {{ __('Report Parameters') }}
        </div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">{{ __('Report Type') }}:</div>
                    <div class="info-value">{{ ucfirst(str_replace('_', ' ', $type)) }} {{ __('Expenses') }}</div>
                </div>
                @if($dateFrom)
                    <div class="info-row">
                        <div class="info-label">{{ __('From Date') }}:</div>
                        <div class="info-value">
                            @if(isset($calendar_type) && $calendar_type === 'shamsi')
                                {{ $dateFrom }}
                            @else
                                {{ \Carbon\Carbon::parse($dateFrom)->format('M d, Y') }}
                            @endif
                        </div>
                    </div>
                @endif
                @if($dateTo)
                    <div class="info-row">
                        <div class="info-label">{{ __('To Date') }}:</div>
                        <div class="info-value">
                            @if(isset($calendar_type) && $calendar_type === 'shamsi')
                                {{ $dateTo }}
                            @else
                                {{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }}
                            @endif
                        </div>
                    </div>
                @endif
                <div class="info-row">
                    <div class="info-label">{{ __('Total Entries') }}:</div>
                    <div class="info-value">{{ $expenses->count() }} {{ __('expense(s)') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Expense Details -->
    @if($expenses->count())
        <div class="section">
            <div class="section-header">
                {{ __('Expense Details') }}
            </div>
            <div class="section-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('expense.title') }}</th>
                            <th>{{ __('expense.description') }}</th>
                            <th>{{ __('expense.amount') }}</th>
                            <th>{{ __('Payment Method') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenses as $expense)
                            <tr>
                                <td style="font-size: 9px;">
                                    @if(isset($calendar_type) && $calendar_type === 'shamsi')
                                        {{ \App\Services\ShamsiDateConverter::formatForDisplay($expense->expense_date, $calendar_type) }}
                                    @else
                                        {{ $expense->expense_date->format('M d, Y') }}
                                    @endif
                                </td>
                                <td><strong>{{ $expense->title }}</strong></td>
                                <td style="font-size: 9px;">{{ Str::limit($expense->description, 50) }}</td>
                                <td class="amount amount-negative">AFG {{ number_format($expense->amount, 2) }}</td>
                                <td style="font-size: 9px;">{{ ucfirst(str_replace('_', ' ', $expense->payment_method)) }}</td>
                                <td>
                                    <span class="status-badge status-{{ $expense->status }}">
                                        {{ ucfirst($expense->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Expense Summary -->
        <div class="section">
            <div class="section-header">
                {{ __('Financial Summary') }}
            </div>
            <div class="section-content">
                @php
                    $totalAmount = $expenses->sum('amount');
                    $approvedAmount = $expenses->where('status', 'approved')->sum('amount');
                    $pendingAmount = $expenses->where('status', 'pending')->sum('amount');
                    $rejectedAmount = $expenses->where('status', 'rejected')->sum('amount');
                @endphp

                <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1; min-width: 200px;">
                        <div class="summary-box" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <div class="summary-label">{{ __('Total Amount') }}</div>
                            <div class="summary-value">AFG {{ number_format($totalAmount, 2) }}</div>
                        </div>
                    </div>
                    
                    <div style="flex: 1; min-width: 200px;">
                        <div class="summary-box" style="background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);">
                            <div class="summary-label">{{ __('Approved') }}</div>
                            <div class="summary-value">AFG {{ number_format($approvedAmount, 2) }}</div>
                        </div>
                    </div>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Count') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Percentage') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <span class="status-badge status-approved">{{ __('Approved') }}</span>
                            </td>
                            <td>{{ $expenses->where('status', 'approved')->count() }}</td>
                            <td class="amount amount-positive">AFG {{ number_format($approvedAmount, 2) }}</td>
                            <td>{{ $totalAmount > 0 ? number_format(($approvedAmount / $totalAmount) * 100, 1) : 0 }}%</td>
                        </tr>
                        <tr>
                            <td>
                                <span class="status-badge status-pending">{{ __('Pending') }}</span>
                            </td>
                            <td>{{ $expenses->where('status', 'pending')->count() }}</td>
                            <td class="amount">AFG {{ number_format($pendingAmount, 2) }}</td>
                            <td>{{ $totalAmount > 0 ? number_format(($pendingAmount / $totalAmount) * 100, 1) : 0 }}%</td>
                        </tr>
                        <tr>
                            <td>
                                <span class="status-badge status-rejected">{{ __('Rejected') }}</span>
                            </td>
                            <td>{{ $expenses->where('status', 'rejected')->count() }}</td>
                            <td class="amount amount-negative">AFG {{ number_format($rejectedAmount, 2) }}</td>
                            <td>{{ $totalAmount > 0 ? number_format(($rejectedAmount / $totalAmount) * 100, 1) : 0 }}%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payment Method Breakdown -->
        <div class="section">
            <div class="section-header">
                {{ __('Payment Method Breakdown') }}
            </div>
            <div class="section-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('Payment Method') }}</th>
                            <th>{{ __('Count') }}</th>
                            <th>{{ __('Total Amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenses->groupBy('payment_method') as $method => $methodExpenses)
                            <tr>
                                <td>{{ ucfirst(str_replace('_', ' ', $method)) }}</td>
                                <td>{{ $methodExpenses->count() }}</td>
                                <td class="amount amount-negative">AFG {{ number_format($methodExpenses->sum('amount'), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- No Data Message -->
        <div class="section">
            <div class="section-content" style="text-align: center; padding: 40px; color: #718096;">
                <h3 style="margin-bottom: 10px;">{{ __('No Expenses Found') }}</h3>
                <p>{{ __('No expenses match the selected criteria for the specified date range.') }}</p>
            </div>
        </div>
    @endif

    <!-- Report Notes -->
    <div class="section">
        <div class="section-header">
            {{ __('Report Information') }}
        </div>
        <div class="section-content">
            <div style="font-size: 10px; color: #718096; line-height: 1.6;">
                <p><strong>{{ __('Report Generated') }}:</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
                <p><strong>{{ __('Generated By') }}:</strong> {{ auth()->user()->name ?? 'System' }}</p>
                <p><strong>{{ __('Currency') }}:</strong> AFG (Afghan Afghani)</p>
                <p><strong>{{ __('Note') }}:</strong> {{ __('This report includes only expenses that match the specified criteria. All amounts are in AFG currency.') }}</p>
                
                @if($expenses->where('status', 'pending')->count() > 0)
                    <div style="margin-top: 15px; padding: 10px; background: #fef5e7; border: 1px solid #f6ad55; border-radius: 5px;">
                        <strong style="color: #744210;">{{ __('Pending Approval') }}:</strong>
                        {{ __('This report contains') }} {{ $expenses->where('status', 'pending')->count() }} {{ __('expense(s) pending approval with a total value of AFG') }} {{ number_format($expenses->where('status', 'pending')->sum('amount'), 2) }}.
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-report-layout>