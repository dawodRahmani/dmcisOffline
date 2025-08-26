<!DOCTYPE html>
<html dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}" lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ __('payment.Payment Invoice') }}</title>
    <style>
        body {
            font-family: "Arial", "DejaVu Sans", "Tahoma", sans-serif;
            font-size: 14px;
            color: #000;
            margin: 0;
            padding: 0;
            width: 680px;
            max-width: 680px;
            direction: {{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }};
            line-height: 1.5;
        }
        
        .container {
            width: 100%;
            padding: 20px;
            box-sizing: border-box;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
        }
        
        .clinic-name {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .clinic-info {
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 6px;
        }
        
        .invoice-title {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            border: 3px solid #000;
            background: #f0f0f0;
        }
        
        .patient-info {
            margin: 20px 0;
            padding: 15px 0;
            border-top: 2px dashed #000;
            border-bottom: 2px dashed #000;
        }
        
        .info-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .info-label {
            font-weight: bold;
        }
        
        .payment-details {
            margin: 20px 0;
            padding: 15px 0;
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
        }
        
        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 15px;
            padding: 5px 0;
        }
        
        .item.total {
            font-weight: bold;
            font-size: 17px;
            padding: 15px 0;
            border-top: 3px solid #000;
            margin-top: 15px;
            background: #f5f5f5;
        }
        
        .amount {
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }
        
        .amount-positive { color: #006600; }
        .amount-negative { color: #cc0000; }
        
        .status {
            text-align: center;
            margin: 20px 0;
            padding: 18px;
            border: 3px solid #000;
            font-weight: bold;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .status.paid { 
            background: #e6ffe6; 
            color: #006600;
            border-color: #006600;
        }
        .status.partial { 
            background: #fff3e6; 
            color: #cc6600;
            border-color: #cc6600;
        }
        .status.unpaid { 
            background: #ffe6e6; 
            color: #cc0000;
            border-color: #cc0000;
        }
        
        .separator {
            text-align: center;
            margin: 10px 0;
            font-size: 10px;
        }
        
        .footer {
            text-align: center;
            margin-top: 25px;
            padding: 20px 0;
            border-top: 3px solid #000;
            font-size: 13px;
            background: #f9f9f9;
        }
        
        .thank-you {
            font-weight: bold;
            margin-bottom: 12px;
            font-size: 16px;
        }
        
        /* RTL specific styles */
        [dir="rtl"] .item,
        [dir="rtl"] .info-line {
            text-align: right;
        }
        
        @media print {
            body { 
                width: 680px !important; 
                max-width: 680px !important;
                font-size: 13px !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .container { 
                padding: 15px !important; 
                width: 100% !important;
                box-sizing: border-box !important;
            }
            .header, .invoice-title, .patient-info, .payment-details, 
            .status, .footer { 
                break-inside: avoid !important; 
            }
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
            <div class="clinic-info">{{ __('payment.Phone') }}: {{ $setting->phone_number ?? '' }}</div>
            @if($setting && $setting->email)
                <div class="clinic-info">{{ $setting->email }}</div>
            @endif
        </div>

        <!-- Invoice Title -->
        <div class="invoice-title">
            {{ __('payment.PAYMENT INVOICE') }} #{{ $payment->id }}
        </div>

        <!-- Patient Information -->
        <div class="patient-info">
            <div class="info-line">
                <span class="info-label">{{ __('payment.Patient') }}:</span>
                <span>{{ $payment->treatmentPlan->patient->full_name ?? 'Unknown' }}</span>
            </div>
            <div class="info-line">
                <span class="info-label">{{ __('payment.Date') }}:</span>
                <span>{{ is_string($payment->created_at) ? $payment->created_at : ($payment->created_at ? $payment->created_at->format('Y-m-d H:i') : 'N/A') }}</span>
            </div>
            <div class="info-line">
                <span class="info-label">{{ __('payment.Patient Code') }}:</span>
                <span>{{ $payment->treatmentPlan->patient->patient_code ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- Payment Details -->
        <div class="payment-details">
            <div class="item">
                <span>{{ __('payment.Total Treatment') }}:</span>
                <span class="amount amount-positive">{{ number_format((float)($payment->total_amount ?? 0), 0) }} {{ __('currency') }}</span>
            </div>
            <div class="item">
                <span>{{ __('payment.Amount Paid') }}:</span>
                <span class="amount amount-positive">{{ number_format((float)($payment->paid_amount ?? 0), 0) }} {{ __('currency') }}</span>
            </div>
            <div class="item total">
                <span>{{ __('payment.Remaining Balance') }}:</span>
                <span class="amount {{ ($payment->remaining_amount ?? 0) > 0 ? 'amount-negative' : 'amount-positive' }}">
                    {{ number_format((float)($payment->remaining_amount ?? 0), 0) }} {{ __('currency') }}
                </span>
            </div>
        </div>

        <!-- Payment Status -->
        <div class="status {{ ($payment->remaining_amount ?? 0) <= 0 ? 'paid' : (($payment->paid_amount ?? 0) > 0 ? 'partial' : 'unpaid') }}">
            @if(($payment->remaining_amount ?? 0) <= 0)
                {{ __('payment.PAID IN FULL') }}
            @elseif(($payment->paid_amount ?? 0) > 0)
                {{ __('payment.PARTIALLY PAID') }}
            @else
                {{ __('payment.UNPAID') }}
            @endif
        </div>

        <div class="separator">
            ▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">{{ __('payment.Thank you for your trust!') }}</div>
            <div>{{ __('payment.Keep this receipt for your records') }}</div>
            <div style="margin-top: 8px; font-size: 9px;">
                {{ __('payment.Generated') }}: {{ now()->format('Y-m-d H:i:s') }}
            </div>
        </div>

        <div class="separator">
            ▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬▬
        </div>
    </div>
</body>
</html>