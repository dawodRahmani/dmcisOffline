<!DOCTYPE html>
<html dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}" lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ __('Thermal Invoice') }}</title>
    <style>
        body {
            font-family: "Arial", "DejaVu Sans", "Tahoma", sans-serif;
            font-size: 9px;
            color: #000;
            margin: 0;
            padding: 0;
            width: 280px;
            direction: {{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }};
        }
        
        .container {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
        }
        
        .clinic-name {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .clinic-info {
            font-size: 8px;
            line-height: 1.3;
            margin-bottom: 3px;
        }
        
        .invoice-title {
            font-size: 11px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
            padding: 5px;
            border: 1px solid #000;
            background: #f0f0f0;
        }
        
        .patient-info {
            margin: 10px 0;
            padding: 5px 0;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
        }
        
        .info-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 8px;
        }
        
        .info-label {
            font-weight: bold;
        }
        
        .payment-details {
            margin: 10px 0;
        }
        
        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 9px;
        }
        
        .item.total {
            font-weight: bold;
            font-size: 10px;
            padding-top: 5px;
            border-top: 1px solid #000;
            margin-top: 8px;
        }
        
        .amount {
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }
        
        .amount-positive { color: #000; }
        .amount-negative { color: #000; }
        
        .separator {
            text-align: center;
            margin: 8px 0;
            font-size: 8px;
        }
        
        .footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 8px;
            border-top: 2px solid #000;
            font-size: 8px;
        }
        
        .thank-you {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .status {
            text-align: center;
            margin: 10px 0;
            padding: 5px;
            border: 1px solid #000;
            font-weight: bold;
            font-size: 9px;
        }
        
        .status.paid { background: #e6ffe6; }
        .status.partial { background: #fff3e6; }
        .status.unpaid { background: #ffe6e6; }
        
        /* RTL specific styles for thermal */
        [dir="rtl"] .item,
        [dir="rtl"] .info-line {
            text-align: right;
        }
        
        @media print {
            body { width: 280px; }
            .container { padding: 5px; }
        }
    </style>
</head>
<body>
    @php
        $setting = \App\Models\Setting::first();
    @endphp
    
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="clinic-name">{{ $setting->clinic_name ?? config('app.name') }}</div>
            <div class="clinic-info">{{ $setting->clinic_address ?? '' }}</div>
            <div class="clinic-info">{{ __('Phone') }}: {{ $setting->phone_number ?? '' }}</div>
            @if($setting && $setting->email)
                <div class="clinic-info">{{ $setting->email }}</div>
            @endif
        </div>

        <!-- Invoice Title -->
        <div class="invoice-title">
            {{ __('PAYMENT INVOICE') }} #{{ $payment->id }}
        </div>

        <!-- Patient Information -->
        <div class="patient-info">
            <div class="info-line">
                <span class="info-label">{{ __('Patient') }}:</span>
                <span>{{ $payment->treatmentPlan->patient->full_name ?? 'Unknown' }}</span>
            </div>
            <div class="info-line">
                <span class="info-label">{{ __('Date') }}:</span>
                <span>{{ is_string($payment->created_at) ? $payment->created_at : ($payment->created_at ? $payment->created_at->format('Y-m-d H:i') : 'N/A') }}</span>
            </div>
            <div class="info-line">
                <span class="info-label">{{ __('Patient Code') }}:</span>
                <span>{{ $payment->treatmentPlan->patient->patient_code ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- Payment Details -->
        <div class="payment-details">
            <div class="item">
                <span>{{ __('Total Treatment') }}:</span>
                <span class="amount amount-positive">AFG {{ number_format((float)($payment->total_amount ?? 0), 2) }}</span>
            </div>
            <div class="item">
                <span>{{ __('Amount Paid') }}:</span>
                <span class="amount amount-positive">AFG {{ number_format((float)($payment->paid_amount ?? 0), 2) }}</span>
            </div>
            <div class="item total">
                <span>{{ __('Remaining Balance') }}:</span>
                <span class="amount {{ ($payment->remaining_amount ?? 0) > 0 ? 'amount-negative' : 'amount-positive' }}">
                    AFG {{ number_format((float)($payment->remaining_amount ?? 0), 2) }}
                </span>
            </div>
        </div>

        <!-- Payment Status -->
        <div class="status {{ ($payment->remaining_amount ?? 0) <= 0 ? 'paid' : (($payment->paid_amount ?? 0) > 0 ? 'partial' : 'unpaid') }}">
            @if(($payment->remaining_amount ?? 0) <= 0)
                {{ __('PAID IN FULL') }}
            @elseif(($payment->paid_amount ?? 0) > 0)
                {{ __('PARTIALLY PAID') }}
            @else
                {{ __('UNPAID') }}
            @endif
        </div>

        <div class="separator">
            ================================
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">{{ __('Thank you for your trust!') }}</div>
            <div>{{ __('Keep this receipt for your records') }}</div>
            <div style="margin-top: 8px; font-size: 7px;">
                {{ __('Generated') }}: {{ now()->format('Y-m-d H:i:s') }}
            </div>
        </div>

        <div class="separator">
            ================================
        </div>
    </div>
</body>
</html>
