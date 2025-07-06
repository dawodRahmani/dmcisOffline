<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Prescription</title>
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
    <h2>Prescription #{{ $prescription->id }}</h2>
    <p>Patient: {{ $prescription->patient->full_name }} {{ $prescription->patient->surname }}</p>
    <p>Date: {{ $prescription->date->format('M d, Y') }}</p>
    <p>Doctor: {{ $prescription->doctor->name }}</p>
</div>
@if($prescription->instructions)
<p><strong>Instructions:</strong> {{ $prescription->instructions }}</p>
@endif
<table>
    <thead>
        <tr>
            <th>Medicine</th>
            <th>Dosage</th>
            <th>Frequency</th>
            <th>Duration</th>
            <th>Note</th>
        </tr>
    </thead>
    <tbody>
    @foreach($prescription->items as $item)
        <tr>
            <td>{{ $item->medicine_name }}</td>
            <td>{{ $item->dosage }}</td>
            <td>{{ $item->frequency }}</td>
            <td>{{ $item->duration }}</td>
            <td>{{ $item->note }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
<p>Generated on: {{ now()->format('M d, Y H:i:s') }}</p>
</body>
</html>
