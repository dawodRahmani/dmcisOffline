<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('lab.payment_report_title') }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; }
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
<h2>{{ __('lab.payment_report_for_order', ['number' => $order->order_number]) }}</h2>
<p>{{ __('lab.patient') }}: {{ $order->patient->full_name ?? '' }}</p>
<p>{{ __('lab.generated_on') }}: {{ now()->format('Y-m-d') }}</p>
<table>
    <thead>
        <tr>
            <th>{{ __('lab.payment_date') }}</th>
            <th>{{ __('lab.amount') }}</th>
            <th>{{ __('lab.method') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->payments as $payment)
            <tr>
                <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                <td>AFG{{ number_format($payment->amount,2) }}</td>
                <td>{{ $payment->payment_method }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
<p><strong>{{ __('lab.total_paid') }}:</strong> AFG{{ number_format($order->paid_amount,2) }}</p>
<p><strong>{{ __('lab.balance_due_label') }}:</strong> AFG{{ number_format($order->balance_due,2) }}</p>
</body>
</html>
