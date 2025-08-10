<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{{ app()->getLocale() }}" xml:lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>{{ $title ?? 'Report' }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, * {
            font-family: "vazirmatn", "Vazirmatn", sans-serif !important;
            font-size: 12px;
            line-height: 1.6;
            color: #000;
            background: #fff;
        }

        body {
            direction: {{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }};
        }

        /* Ensure RTL direction for Persian content */
        [dir="rtl"] {
            direction: rtl !important;
            text-align: right;
        }

        /* Force RTL for Persian text */
        .persian-text, 
        [lang="fa"], 
        [xml:lang="fa"],
        body[dir="rtl"] {
            direction: rtl !important;
            text-align: right !important;
            unicode-bidi: bidi-override;
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        .report-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }

        .clinic-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #000;
        }

        .clinic-details {
            font-size: 10px;
            color: #666;
        }

        .report-title {
            font-size: 20px;
            font-weight: bold;
            margin: 15px 0 5px;
            color: #000;
        }

        .report-subtitle {
            font-size: 12px;
            color: #666;
        }

        /* Sections */
        .section {
            margin-bottom: 25px;
            border: 1px solid #ddd;
        }

        .section-header {
            background: #f5f5f5;
            padding: 10px 15px;
            font-weight: bold;
            font-size: 12px;
            color: #000;
            border-bottom: 1px solid #ddd;
        }

        .section-content {
            padding: 15px;
            background: #fff;
        }

        /* Tables - Enhanced for PDF compatibility */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            table-layout: fixed;
        }

        .table th {
            background: #f9f9f9;
            padding: 8px;
            border: 1px solid #ddd;
            font-weight: bold;
            color: #000 !important;
            text-align: {{ app()->getLocale() === 'en' ? 'left' : 'right' }};
            word-wrap: break-word;
        }

        .table td {
            padding: 8px;
            border: 1px solid #ddd;
            color: #000 !important;
            text-align: {{ app()->getLocale() === 'en' ? 'left' : 'right' }};
            word-wrap: break-word;
        }

        .table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        /* Ensure table structure integrity */
        table {
            display: table;
        }

        thead {
            display: table-header-group;
        }

        tbody {
            display: table-row-group;
        }

        tr {
            display: table-row;
        }

        th, td {
            display: table-cell;
        }

        /* Info Grid - Using flexbox for better PDF compatibility */
        .info-grid {
            width: 100%;
            margin: 10px 0;
        }

        .info-row {
            display: block;
            margin-bottom: 8px;
            padding: 5px 0;
            border-bottom: 1px dotted #ccc;
            overflow: hidden;
        }

        .info-label {
            display: inline-block;
            font-weight: bold;
            color: #000;
            width: 30%;
            float: left;
            margin-right: 2%;
        }

        .info-value {
            display: inline-block;
            color: #000;
            width: 65%;
            float: right;
        }

        /* Clear floats */
        .info-row::after {
            content: "";
            display: table;
            clear: both;
        }

        /* Status badges */
        .status-badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }

        .status-approved, .status-paid {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-rejected, .status-unpaid {
            background: #f8d7da;
            color: #721c24;
        }

        /* Summary box */
        .summary-box {
            background: #e9ecef;
            padding: 15px;
            text-align: center;
            margin: 15px 0;
            border: 1px solid #ddd;
        }

        .summary-label {
            font-size: 11px;
            color: #000;
            margin-bottom: 5px;
        }

        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #000;
        }

        /* Amount styling */
        .amount {
            font-weight: bold;
        }

        .amount-positive {
            color: #000;
        }

        .amount-negative {
            color: #000;
        }

        /* Enhanced RTL Support */
        [dir="rtl"] .table th,
        [dir="rtl"] .table td {
            text-align: right !important;
            direction: rtl;
        }

        [dir="rtl"] .info-label {
            float: right;
            margin-right: 0;
            margin-left: 2%;
            text-align: right !important;
        }
        
        [dir="rtl"] .info-value {
            float: left;
            text-align: right !important;
        }
        
        [dir="rtl"] .info-row {
            text-align: right !important;
            direction: rtl;
        }

        /* Ensure all text elements support RTL */
        [dir="rtl"] h1,
        [dir="rtl"] h2, 
        [dir="rtl"] h3,
        [dir="rtl"] p,
        [dir="rtl"] div,
        [dir="rtl"] span,
        [dir="rtl"] .clinic-name,
        [dir="rtl"] .report-title,
        [dir="rtl"] .report-subtitle,
        [dir="rtl"] .section-header {
            direction: rtl !important;
            text-align: right !important;
            unicode-bidi: bidi-override;
        }

        /* Status badges RTL support */
        [dir="rtl"] .status-badge {
            direction: rtl;
            text-align: center;
        }

        /* Summary box RTL support */
        [dir="rtl"] .summary-box {
            direction: rtl;
            text-align: center;
        }

        /* Report footer RTL support */
        [dir="rtl"] .report-footer {
            direction: rtl;
            text-align: center;
        }

        /* Footer */
        .report-footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="report-header">
            @php
                $setting = \App\Models\Setting::first();
            @endphp
            
            <div class="clinic-info">
                @if($setting && $setting->logo_path)
                    <img src="{{ public_path('storage/'.$setting->logo_path) }}" alt="Logo" class="clinic-logo">
                @endif
                <div class="clinic-name">{{ $setting->clinic_name ?? config('app.name') }}</div>
                <div class="clinic-details">
                    @if($setting)
                        {{ $setting->clinic_address }}<br>
                        {{ $setting->phone_number }}
                        @if($setting->email) | {{ $setting->email }} @endif
                    @endif
                </div>
            </div>

            <div class="report-title">{{ $title ?? 'Report' }}</div>
            @if(isset($subtitle))
                <div class="report-subtitle">{{ $subtitle }}</div>
            @endif
        </div>

        <!-- Content -->
        <div class="report-content">
            {{ $slot }}
        </div>

        <!-- Footer -->
        <div class="report-footer">
            <p>{{ __('Generated on') }}: {{ now()->format('Y-m-d H:i:s') }}</p>
            <p>{{ __('DCMIS - Dental Clinic Management System') }}</p>
        </div>
    </div>
</body>
</html>