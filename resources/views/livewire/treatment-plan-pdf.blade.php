<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treatment Plan #{{ $treatmentPlan->id }} - {{ $patient->first_name }} {{ $patient->last_name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.3;
            color: #000;
            background: #fff;
            padding: 15px;
        }
        
        .page {
            max-width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: white;
            padding: 20px;
        }
        
        /* Header */
        .page-header {
            background: #2563eb;
            color: white;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            direction: ltr;
            text-align: left;
        }
        
        .header-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 2px;
            text-align: left;
        }
        
        .header-subtitle {
            font-size: 12px;
            opacity: 0.9;
            text-align: left;
        }
        
        /* Treatment Plan Info - Compact */
        .treatment-info {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 16px;
            direction: ltr;
            text-align: left;
        }
        
        .info-row {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: nowrap;
            justify-content: flex-start;
            direction: ltr;
            text-align: left;
        }
        
        .info-item {
            display: flex;
            gap: 5px;
            align-items: center;
            direction: ltr;
            text-align: left;
        }
        
        .info-item h3 {
            font-size: 11px;
            font-weight: 500;
            color: #6b7280;
            margin: 0;
        }
        
        .info-item p {
            font-size: 11px;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 9px;
            font-weight: 600;
            border-radius: 4px;
        }
        
        .status-completed { background-color: #dcfce7; color: #166534; }
        .status-in_progress { background-color: #dbeafe; color: #1e40af; }
        .status-pending { background-color: #fef3c7; color: #92400e; }
        
        /* Main Content Layout */
        .main-content {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            margin-bottom: 16px;
        }
        
        /* SVG Dental Chart */
        .dental-chart {
            flex: 2;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 16px;
            background: white;
        }
        
        .chart-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 12px;
            text-align: left;
            direction: ltr;
        }
        
        .dental-svg {
            width: 100%;
            height: auto;
            max-width: 400px;
            margin: 0 auto;
            display: block;
        }
        
        
        /* Print optimization */
        @media print {
            body { margin: 0; padding: 0; }
            .page { margin: 0; padding: 15px; }
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="page-header">
            <div class="header-title">Treatment Plan View</div>
        </div>
        
        <!-- Patient Info -->
        <div style="margin-bottom: 16px; direction: ltr; text-align: left;">
            <p style="font-size: 14px; font-weight: 600; color: #111827; margin: 0;">
                Patient: {{ $patient->first_name }} {{ $patient->last_name }}
            </p>
        </div>

        <!-- Treatment Plan Info -->
        <div class="treatment-info">
            <div class="info-row">
                <div class="info-item">
                    <h3>Plan:</h3>
                    <p>#{{ $treatmentPlan->id }}</p>
                </div>
                <div class="info-item">
                    <h3>Status:</h3>
                    <p>
                        <span class="status-badge status-{{ $treatmentPlan->status ?? 'pending' }}">
                            {{ ucfirst(str_replace('_', ' ', $treatmentPlan->status ?? 'pending')) }}
                        </span>
                    </p>
                </div>
                <div class="info-item">
                    <h3>Doctor:</h3>
                    <p>{{ $treatmentPlan->doctor->name ?? 'Not assigned' }}</p>
                </div>
                <div class="info-item">
                    <h3>Date Range:</h3>
                    <p>
                        {{ $treatmentPlan->start_date ? $treatmentPlan->start_date->format('M d') : 'N/A' }}
                        - 
                        {{ $treatmentPlan->end_date ? $treatmentPlan->end_date->format('M d, Y') : 'N/A' }}
                    </p>
                </div>
            </div>
            
            @if($treatmentPlan->description)
                <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #e5e7eb; direction: ltr; text-align: left;">
                    <h3 style="font-size: 10px; color: #6b7280; margin-bottom: 4px; text-align: left;">Description</h3>
                    <p style="font-size: 10px; text-align: left;">{{ $treatmentPlan->description }}</p>
                </div>
            @endif
        </div>

        <!-- Main Content: Dental Chart + Treatment Summary -->
        <div class="main-content">
            <!-- Dental Chart with SVG -->
            <div class="dental-chart">
                <h2 class="chart-title">Dental Chart - Treatment Plan</h2>
                
                <svg class="dental-svg" viewBox="0 0 600 350" xmlns="http://www.w3.org/2000/svg">
                <!-- Upper Jaw -->
                <text x="300" y="25" text-anchor="middle" font-size="14" font-weight="bold" fill="#374151">Upper Jaw</text>
                
                <!-- Upper Right (Q1) - teeth 8 to 1 -->
                <text x="150" y="50" text-anchor="middle" font-size="10" fill="#6b7280">Right Side (Q1)</text>
                @for($tooth = 8; $tooth >= 1; $tooth--)
                    @php 
                        $x = 50 + (8 - $tooth) * 25;
                        $y = 60;
                        $treated = isset($teethTreatments['Q1'][$tooth]);
                    @endphp
                    <rect x="{{ $x }}" y="{{ $y }}" width="20" height="25" 
                          fill="{{ $treated ? '#fef2f2' : 'white' }}" 
                          stroke="{{ $treated ? '#ef4444' : '#d1d5db' }}" 
                          stroke-width="1" rx="3"/>
                    <text x="{{ $x + 10 }}" y="{{ $y + 15 }}" text-anchor="middle" font-size="8" 
                          fill="{{ $treated ? '#dc2626' : '#6b7280' }}" font-weight="{{ $treated ? 'bold' : 'normal' }}">{{ $tooth }}</text>
                @endfor

                <!-- Upper Left (Q2) - teeth 1 to 8 -->
                <text x="450" y="50" text-anchor="middle" font-size="10" fill="#6b7280">Left Side (Q2)</text>
                @for($tooth = 1; $tooth <= 8; $tooth++)
                    @php 
                        $x = 350 + ($tooth - 1) * 25;
                        $y = 60;
                        $treated = isset($teethTreatments['Q2'][$tooth]);
                    @endphp
                    <rect x="{{ $x }}" y="{{ $y }}" width="20" height="25" 
                          fill="{{ $treated ? '#fef2f2' : 'white' }}" 
                          stroke="{{ $treated ? '#ef4444' : '#d1d5db' }}" 
                          stroke-width="1" rx="3"/>
                    <text x="{{ $x + 10 }}" y="{{ $y + 15 }}" text-anchor="middle" font-size="8" 
                          fill="{{ $treated ? '#dc2626' : '#6b7280' }}" font-weight="{{ $treated ? 'bold' : 'normal' }}">{{ $tooth }}</text>
                @endfor

                <!-- Lower Jaw -->
                <text x="300" y="140" text-anchor="middle" font-size="14" font-weight="bold" fill="#374151">Lower Jaw</text>
                
                <!-- Lower Right (Q4) - teeth 8 to 1 -->
                <text x="150" y="165" text-anchor="middle" font-size="10" fill="#6b7280">Right Side (Q4)</text>
                @for($tooth = 8; $tooth >= 1; $tooth--)
                    @php 
                        $x = 50 + (8 - $tooth) * 25;
                        $y = 175;
                        $treated = isset($teethTreatments['Q4'][$tooth]);
                    @endphp
                    <rect x="{{ $x }}" y="{{ $y }}" width="20" height="25" 
                          fill="{{ $treated ? '#fef2f2' : 'white' }}" 
                          stroke="{{ $treated ? '#ef4444' : '#d1d5db' }}" 
                          stroke-width="1" rx="3"/>
                    <text x="{{ $x + 10 }}" y="{{ $y + 15 }}" text-anchor="middle" font-size="8" 
                          fill="{{ $treated ? '#dc2626' : '#6b7280' }}" font-weight="{{ $treated ? 'bold' : 'normal' }}">{{ $tooth }}</text>
                @endfor

                <!-- Lower Left (Q3) - teeth 1 to 8 -->
                <text x="450" y="165" text-anchor="middle" font-size="10" fill="#6b7280">Left Side (Q3)</text>
                @for($tooth = 1; $tooth <= 8; $tooth++)
                    @php 
                        $x = 350 + ($tooth - 1) * 25;
                        $y = 175;
                        $treated = isset($teethTreatments['Q3'][$tooth]);
                    @endphp
                    <rect x="{{ $x }}" y="{{ $y }}" width="20" height="25" 
                          fill="{{ $treated ? '#fef2f2' : 'white' }}" 
                          stroke="{{ $treated ? '#ef4444' : '#d1d5db' }}" 
                          stroke-width="1" rx="3"/>
                    <text x="{{ $x + 10 }}" y="{{ $y + 15 }}" text-anchor="middle" font-size="8" 
                          fill="{{ $treated ? '#dc2626' : '#6b7280' }}" font-weight="{{ $treated ? 'bold' : 'normal' }}">{{ $tooth }}</text>
                @endfor

                <!-- Legend -->
                <text x="300" y="240" text-anchor="middle" font-size="12" font-weight="bold" fill="#374151">Legend</text>
                <rect x="200" y="250" width="15" height="15" fill="white" stroke="#d1d5db" stroke-width="1" rx="2"/>
                <text x="220" y="262" font-size="10" fill="#374151">No Treatment</text>
                <rect x="350" y="250" width="15" height="15" fill="#fef2f2" stroke="#ef4444" stroke-width="1" rx="2"/>
                <text x="370" y="262" font-size="10" fill="#374151">Treatment Required</text>
            </svg>
            </div>

        </div>
    </div>
</body>
</html>