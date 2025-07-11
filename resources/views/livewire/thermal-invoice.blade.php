<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: monospace;
            font-size: 10px;
            color: #000;
        }
        .container {
            width: 100%;
            padding: 5px;
        }
        .header, .footer {
            text-align: center;
            margin-bottom: 10px;
        }
        .content {
            margin-top: 10px;
        }
        .item {
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>
    @php
        $setting = \App\Models\Setting::first();
    @endphp
    <div class="container">
        <div class="header">
            <p>{{ $setting->clinic_name ?? 'Your Clinic Name' }}</p>
            <p>{{ $setting->clinic_address ?? '123 Main Street, City' }}</p>
            <p>Phone: {{ $setting->phone_number ?? '123-456-7890' }}</p>
        </div>

        <div class="content">
            <p><strong>Invoice #{{ $payment->id }}</strong></p>
            <p><strong>Date:</strong> {{ $payment->created_at->format('Y-m-d') }}</p>
            <p><strong>Patient:</strong> {{ $payment->treatmentPlan->patient->full_name }}</p>
            <hr>
            <div class="item">
                <span>Total Amount:</span>
                <span>AFG{{ number_format($payment->total_amount, 2) }}</span>
            </div>
            <div class="item">
                <span>Paid Amount:</span>
                <span>AFG{{ number_format($payment->paid_amount, 2) }}</span>
            </div>
            <div class="item">
                <span>Remaining:</span>
                <span>AFG{{ number_format($payment->remaining_amount, 2) }}</span>
            </div>
            <hr>
        </div>

        <div class="footer">
            <p>Thank you for your business!</p>
        </div>
    </div>
</body>
</html>
