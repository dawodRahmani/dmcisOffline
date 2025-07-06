<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Patient Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; line-height: 1.4; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; }
        h1, h2 { margin-bottom: 10px; }
        .section { margin-bottom: 25px; }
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
    <h1>Patient Report</h1>
    <p><strong>Name:</strong> {{ $patient->full_name }} {{ $patient->surname }}</p>
    <p><strong>Generated on:</strong> {{ now()->format('M d, Y') }}</p>

    <div class="section">
        <h2>Personal Information</h2>
        <table>
            <tr><th>Patient Code</th><td>{{ $patient->patient_code }}</td></tr>
            <tr><th>Age</th><td>{{ $patient->age }}</td></tr>
            <tr><th>Gender</th><td>{{ $patient->sex }}</td></tr>
            <tr><th>Phone</th><td>{{ $patient->phone }}</td></tr>
            <tr><th>Blood Type</th><td>{{ $patient->blood_type }}</td></tr>
            <tr><th>Address</th><td>{{ $patient->address }}</td></tr>
            <tr><th>Registered</th><td>{{ $patient->created_at->format('Y-m-d') }}</td></tr>
        </table>
    </div>

    @if($lastTreatment)
        <div class="section">
            <h2>Last Treatment Plan</h2>
            <p><strong>Description:</strong> {{ $lastTreatment->description }}</p>
            <p><strong>Period:</strong> {{ $lastTreatment->start_date?->format('Y-m-d') }} - {{ $lastTreatment->end_date?->format('Y-m-d') }}</p>
            <p><strong>Doctor:</strong> {{ $lastTreatment->doctor->name }}</p>
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Tooth</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lastTreatment->treatement_plan_items as $item)
                        <tr>
                            <td>{{ $item->service->name }}</td>
                            <td>
                                @if($item->is_general_service)
                                    General
                                @else
                                    {{ $item->quadrant }}-{{ $item->tooth_number }}
                                @endif
                            </td>
                            <td>AFG{{ number_format($item->services_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if($patient->medicalHistories->count())
        <div class="section">
            <h2>Medical History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Condition</th>
                        <th>Diagnosis Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($patient->medicalHistories as $history)
                        <tr>
                            <td>{{ $history->condition }}</td>
                            <td>{{ $history->diagnosis_date->format('Y-m-d') }}</td>
                            <td>{{ $history->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</body>
</html>
