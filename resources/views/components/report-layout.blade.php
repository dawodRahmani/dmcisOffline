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
            font-family: "Arial", "DejaVu Sans", sans-serif !important;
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
            padding: 15px;
        }

        /* Header */
        .report-header {
            margin-bottom: 15px;
            padding: 10px;
            border-bottom: 3px double #333;
            position: relative;
        }

        .report-header::after {
            content: "";
            display: block;
            width: 60%;
            height: 1px;
            background: linear-gradient(to right, transparent, #666, transparent);
            margin: 8px auto 0;
        }

        .header-content {
            width: 100%;
        }

        .header-top {
            text-align: center;
            margin-bottom: 6px;
        }

        .clinic-logo {
            max-height: 40px;
            max-width: 40px;
            display: block;
            margin: 0 auto 4px auto;
        }

        .clinic-name {
            font-size: 16px;
            font-weight: bold;
            color: #000;
            line-height: 1.2;
            margin: 0;
            text-align: center;
            width: 100%;
        }

        .header-contact {
            margin-bottom: 8px;
            text-align: center;
        }

        .contact-line {
            font-size: 10px;
            color: #333;
            line-height: 1.2;
        }

        .contact-item {
            display: inline-block;
            margin-right: 20px;
        }

        .contact-item:last-child {
            margin-right: 0;
        }

        .contact-label {
            font-weight: bold;
            margin-right: 4px;
        }

        .header-report {
            text-align: center;
        }

        .report-title {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
            color: #000;
            line-height: 1.2;
        }

        .report-subtitle {
            font-size: 10px;
            color: #555;
            margin-top: 2px;
            line-height: 1.2;
        }

        /* RTL Support for Header */

        [dir="rtl"] .clinic-name {
            direction: rtl;
            text-align: center;
        }

        [dir="rtl"] .header-contact {
            text-align: center;
        }

        [dir="rtl"] .contact-item {
            margin-right: 0;
            margin-left: 20px;
        }

        [dir="rtl"] .contact-item:last-child {
            margin-left: 0;
        }

        [dir="rtl"] .contact-label {
            margin-right: 0;
            margin-left: 4px;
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
            padding: 15px 0 10px;
            border-top: 2px solid #333;
            text-align: center;
            font-size: 9px;
            color: #333;
        }

        .footer-phone {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 8px;
            color: #000;
        }

        .footer-address {
            font-size: 8px;
            color: #555;
            margin-bottom: 5px;
            direction: rtl;
        }

        .footer-note {
            font-size: 7px;
            color: #666;
            margin-top: 8px;
            border-top: 1px dotted #ccc;
            padding-top: 5px;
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
            
            <div class="header-content">
                <!-- Row 1: Logo and Clinic Name (Centered) -->
                <div class="header-top">
                    @if($setting && $setting->logo_path)
                        <img src="{{ public_path('storage/'.$setting->logo_path) }}" alt="Logo" class="clinic-logo">
                    @endif
                    <div class="clinic-name">{{ $setting->clinic_name ?? 'کلینیک دندان خورشید' }}</div>
                </div>

                <!-- Row 2: Contact Information in one line -->
                <div class="header-contact">
                    <div class="contact-line">
                        @if($setting && $setting->clinic_address)
                            <span class="contact-item">
                                <span class="contact-label">Address:</span>{{ $setting->clinic_address }}
                            </span>
                        @endif
                        @if($setting && $setting->phone_number)
                            <span class="contact-item">
                                <span class="contact-label">Phone:</span>{{ $setting->phone_number }}
                            </span>
                        @endif
                        @if($setting && $setting->email)
                            <span class="contact-item">
                                <span class="contact-label">Email:</span>{{ $setting->email }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Row 3: Report Title (Centered) -->
                <div class="header-report">
                    <div class="report-title">{{ $title ?? 'Report' }}</div>
                    @if(isset($subtitle))
                        <div class="report-subtitle">{{ $subtitle }}</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="report-content">
            {{ $slot }}
        </div>

    </div>
</body>
</html>