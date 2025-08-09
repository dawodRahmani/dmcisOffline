<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Expense Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .filters {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
        }
        .total {
            text-align: right;
            font-weight: bold;
            margin-top: 20px;
        }
        .status-approved {
            color: green;
        }
        .status-pending {
            color: orange;
        }
        .status-rejected {
            color: red;
        }
    </style>
</head>
<body>
    @php
        $setting = \App\Models\Setting::first();
    @endphp
    <div style="text-align:center; margin-bottom:20px;">
        @if($setting && $setting->logo_path)
            <img src="{{ public_path('storage/'.$setting->logo_path) }}" alt="Logo" style="height:60px;">
        @endif
        <h2>{{ $setting->clinic_name ?? '' }}</h2>
        <p>{{ $setting->clinic_address }}</p>
        <p>{{ $setting->phone_number }} {{ $setting->email ? ' | ' . $setting->email : '' }}</p>
    </div>
    <div class="header">
        <h1>Expense Report</h1>
        <div class="filters">
            <p><strong>Type:</strong> {{ ucfirst($type) }}</p>
            @if($dateFrom)
                <p><strong>From:</strong> 
                    @if(isset($calendar_type) && $calendar_type === 'shamsi')
                        {{ $dateFrom }}
                    @else
                        {{ \Carbon\Carbon::parse($dateFrom)->format('M d, Y') }}
                    @endif
                </p>
            @endif
            @if($dateTo)
                <p><strong>To:</strong> 
                    @if(isset($calendar_type) && $calendar_type === 'shamsi')
                        {{ $dateTo }}
                    @else
                        {{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }}
                    @endif
                </p>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Title</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Reference</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
                <tr>
                    <td>
                        @if(isset($calendar_type) && $calendar_type === 'shamsi')
                            {{ \App\Services\ShamsiDateConverter::formatForDisplay($expense->expense_date, $calendar_type) }}
                        @else
                            {{ $expense->expense_date->format('M d, Y') }}
                        @endif
                    </td>
                    <td>{{ $expense->title }}</td>
                    <td>{{ $expense->description }}</td>
                    <td>AFG{{ number_format($expense->amount, 2) }}</td>
                    <td>{{ ucfirst($expense->payment_method) }}</td>
                    <td class="status-{{ $expense->status }}">{{ ucfirst($expense->status) }}</td>
                    <td>{{ $expense->reference_number ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Amount: AFG{{ number_format($expenses->sum('amount'), 2) }}
    </div>

    <div class="footer">
        <p>Generated on: {{ now()->format('M d, Y H:i:s') }}</p>
    </div>
</body>
</html> 