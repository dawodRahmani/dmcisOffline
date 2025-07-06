<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; }
        .header { text-align: center; margin-bottom: 20px; }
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
    <h2>Payment Invoice #{{ $payment->id }}</h2>
    <p>Patient: {{ $payment->treatmentPlan->patient->full_name }} {{ $payment->treatmentPlan->patient->surname }}</p>
    <p>Date: {{ $payment->created_at->format('M d, Y') }}</p>
</div>
<table>
    <tr>
        <th>Total Amount</th>
        <th>Paid Amount</th>
        <th>Remaining Amount</th>
        <th>Status</th>
    </tr>
    <tr>
        <td>AFG{{ number_format($payment->total_amount, 2) }}</td>
        <td>AFG{{ number_format($payment->paid_amount, 2) }}</td>
        <td>AFG{{ number_format($payment->remaining_amount, 2) }}</td>
        <td>{{ ucfirst($payment->status) }}</td>
    </tr>
</table>
@if($payment->notes)
<p><strong>Notes:</strong> {{ $payment->notes }}</p>
@endif
<p>Generated on: {{ now()->format('M d, Y H:i:s') }}</p>
</body>
</html>
