<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Thermal Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; direction: rtl; text-align: right; }
    </style>
</head>
<body>
    <h1>صورت حساب حرارتی</h1>
    <p>شماره: {{ $payment->id ?? 'N/A' }}</p>
    <p>بیمار: {{ isset($payment->treatmentPlan->patient->full_name) ? $payment->treatmentPlan->patient->full_name : 'نامشخص' }}</p>
    <p>مبلغ کل: {{ number_format($payment->total_amount ?? 0, 0) }} افغانی</p>
    <p>پرداخت شده: {{ number_format($payment->paid_amount ?? 0, 0) }} افغانی</p>
    <p>باقیمانده: {{ number_format($payment->remaining_amount ?? 0, 0) }} افغانی</p>
</body>
</html>