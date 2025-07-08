<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('lab.lab_payment_invoice') }}</title>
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
    <h2>{{ __('lab.lab_payment_number', ['id' => $payment->id]) }}</h2>
    <p>{{ __('lab.laboratory_label') }}: {{ $payment->laboratory->name }}</p>
    <p>{{ __('lab.patient') }}: {{ $payment->order->patient->full_name ?? '' }}</p>
    <p>{{ __('lab.payment_date') }}: {{ $payment->payment_date->format('Y-m-d') }}</p>
</div>
<table>
    <tr>
        <th>{{ __('lab.order_number') }}</th>
        <th>{{ __('lab.total_amount') }}</th>
        <th>{{ __('lab.paid_to_date') }}</th>
        <th>{{ __('lab.balance_due_label') }}</th>
    </tr>
    <tr>
        <td>{{ $payment->order->order_number }}</td>
        <td>AFG{{ number_format($payment->order->total_amount,2) }}</td>
        <td>AFG{{ number_format($payment->order->paid_amount,2) }}</td>
        <td>AFG{{ number_format($payment->order->balance_due,2) }}</td>
    </tr>
</table>
@if($payment->notes)
<p><strong>{{ __('lab.notes_label') }}:</strong> {{ $payment->notes }}</p>
@endif
<p>{{ __('lab.generated_on') }}: {{ now()->format('Y-m-d H:i:s') }}</p>
</body>
</html>
