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
            <div class="header-title">{{ __('treatment_plan.treatment_plan_view') }}</div>
        </div>
        
        <!-- Patient Info -->
        <div style="margin-bottom: 16px; direction: ltr; text-align: left;">
            <p style="font-size: 14px; font-weight: 600; color: #111827; margin: 0;">
                {{ __('treatment_plan.patient') }}: {{ $patient->first_name }} {{ $patient->last_name }}
            </p>
        </div>

        <!-- Treatment Plan Info -->
        <div class="treatment-info">
            <div class="info-row">
                <div class="info-item">
                    <h3>{{ __('treatment_plan.plan_id') }}:</h3>
                    <p>#{{ $treatmentPlan->id }}</p>
                </div>
                <div class="info-item">
                    <h3>{{ __('treatment_plan.status') }}:</h3>
                    <p>
                        <span class="status-badge status-{{ $treatmentPlan->status ?? 'pending' }}">
                            {{ ucfirst(str_replace('_', ' ', $treatmentPlan->status ?? 'pending')) }}
                        </span>
                    </p>
                </div>
                <div class="info-item">
                    <h3>{{ __('treatment_plan.doctor') }}:</h3>
                    <p>{{ $treatmentPlan->doctor->name ?? __('treatment_plan.not_assigned') }}</p>
                </div>
                <div class="info-item">
                    <h3>{{ __('treatment_plan.date_range') }}:</h3>
                    <p>
                        {{ $treatmentPlan->start_date ? $treatmentPlan->start_date->format('M d') : 'N/A' }}
                        - 
                        {{ $treatmentPlan->end_date ? $treatmentPlan->end_date->format('M d, Y') : 'N/A' }}
                    </p>
                </div>
            </div>
            
            @if($treatmentPlan->description)
                <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #e5e7eb; direction: ltr; text-align: left;">
                    <h3 style="font-size: 10px; color: #6b7280; margin-bottom: 4px; text-align: left;">{{ __('treatment_plan.description') }}</h3>
                    <p style="font-size: 10px; text-align: left;">{{ $treatmentPlan->description }}</p>
                </div>
            @endif
        </div>

        <!-- Main Content: Dental Chart + Treatment Summary -->
        <div class="main-content">
            <!-- Dental Chart with SVG -->
            <div class="dental-chart">
                <h2 class="chart-title">{{ __('treatment_plan.dental_chart_treatment_plan') }}</h2>
                
                <svg class="dental-svg" viewBox="0 0 600 350" xmlns="http://www.w3.org/2000/svg">
                <!-- Upper Jaw -->
                <text x="300" y="25" text-anchor="middle" font-size="14" font-weight="bold" fill="#374151">{{ __('treatment_plan.upper_jaw') }}</text>
                
                <!-- Upper Right (Q1) - teeth 8 to 1 -->
                <text x="150" y="50" text-anchor="middle" font-size="10" fill="#6b7280">{{ __('treatment_plan.right_side') }} (Q1)</text>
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
                <text x="450" y="50" text-anchor="middle" font-size="10" fill="#6b7280">{{ __('treatment_plan.left_side') }} (Q2)</text>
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
                <text x="300" y="140" text-anchor="middle" font-size="14" font-weight="bold" fill="#374151">{{ __('treatment_plan.lower_jaw') }}</text>
                
                <!-- Lower Right (Q4) - teeth 8 to 1 -->
                <text x="150" y="165" text-anchor="middle" font-size="10" fill="#6b7280">{{ __('treatment_plan.right_side') }} (Q4)</text>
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
                <text x="450" y="165" text-anchor="middle" font-size="10" fill="#6b7280">{{ __('treatment_plan.left_side') }} (Q3)</text>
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
                <text x="300" y="240" text-anchor="middle" font-size="12" font-weight="bold" fill="#374151">{{ __('treatment_plan.legend') }}</text>
                <rect x="200" y="250" width="15" height="15" fill="white" stroke="#d1d5db" stroke-width="1" rx="2"/>
                <text x="220" y="262" font-size="10" fill="#374151">{{ __('treatment_plan.no_treatment_needed') }}</text>
                <rect x="350" y="250" width="15" height="15" fill="#fef2f2" stroke="#ef4444" stroke-width="1" rx="2"/>
                <text x="370" y="262" font-size="10" fill="#374151">{{ __('treatment_plan.treatment_required') }}</text>
            </svg>
            </div>

        </div>

        <!-- Treatment Summary -->
        @if(!empty($teethTreatments))
            <div style="margin-top: 12px; border: 1px solid #e5e7eb; border-radius: 6px; padding: 12px; background: white;">
                <h2 style="font-size: 14px; font-weight: bold; margin: 0 0 8px 0; direction: ltr; text-align: left;">{{ __('treatment_plan.treatment_summary') }}</h2>
                
                <table style="width: 100%; border-collapse: separate; border-spacing: 8px; margin: 0;">
                    <tr>
                        @foreach(['Q1' => __('treatment_plan.upper_right'), 'Q2' => __('treatment_plan.upper_left'), 'Q4' => __('treatment_plan.lower_right'), 'Q3' => __('treatment_plan.lower_left')] as $quadrant => $quadrantName)
                            <td style="width: 25%; vertical-align: top; border: 1px solid #e5e7eb; border-radius: 4px; padding: 8px;">
                                @if(isset($teethTreatments[$quadrant]))
                                    <h3 style="font-size: 11px; font-weight: 500; margin: 0 0 6px 0; color: #111827; direction: ltr; text-align: left;">{{ $quadrantName }} ({{ $quadrant }})</h3>
                                    <div style="font-size: 9px; line-height: 1.2;">
                                        @foreach($teethTreatments[$quadrant] as $tooth => $treatments)
                                            <div style="margin-bottom: 4px;">
                                                <div style="font-weight: 500; color: #374151; margin: 0;">{{ __('treatment_plan.tooth') }} {{ $tooth }}:</div>
                                                @foreach($treatments as $treatment)
                                                    <div style="margin-left: 6px; color: #6b7280; margin-top: 1px; margin-bottom: 0;">
                                                        • {{ $treatment['service_name'] }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </table>
                
                <!-- External Services Section -->
                @if(!empty($externalServices))
                    <div style="margin-top: 12px; padding-top: 8px; border-top: 1px solid #e5e7eb;">
                        <h3 style="font-size: 11px; font-weight: 500; margin: 0 0 6px 0; color: #111827; direction: ltr; text-align: left;">{{ __('treatment_plan.external_services') }}</h3>
                        <div style="font-size: 9px; line-height: 1.2;">
                            @foreach($externalServices as $service)
                                <div style="padding: 6px; border: 1px solid #e5e7eb; border-radius: 4px; margin-bottom: 4px;">
                                    <div style="font-weight: 500; color: #111827; margin: 0;">{{ $service['service_name'] }}</div>
                                    @if(!empty($service['note']))
                                        <div style="color: #6b7280; font-size: 8px; margin-top: 2px;">{{ $service['note'] }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</body>
</html>