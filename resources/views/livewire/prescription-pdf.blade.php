<x-report-layout :title="__('Medical Prescription')" :subtitle="'Prescription #' . $prescription->id">
    
    <!-- Patient Information -->
    <div class="section">
        <div class="section-header">
            {{ __('Patient Information') }}
        </div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">{{ __('patient.name') }}:</div>
                    <div class="info-value">{{ $prescription->patient->full_name }} {{ $prescription->patient->surname }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('Patient Code') }}:</div>
                    <div class="info-value">{{ $prescription->patient->patient_code }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('messages.age') }}:</div>
                    <div class="info-value">{{ $prescription->patient->age }} {{ __('years old') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('messages.gender') }}:</div>
                    <div class="info-value">{{ ucfirst($prescription->patient->sex) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('messages.phone') }}:</div>
                    <div class="info-value">{{ $prescription->patient->phone }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Prescription Details -->
    <div class="section">
        <div class="section-header">
            {{ __('Prescription Details') }}
        </div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">{{ __('Prescription Date') }}:</div>
                    <div class="info-value">{{ $prescription->date->format('Y-m-d') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('patient.doctor') }}:</div>
                    <div class="info-value">{{ $prescription->doctor->name }}</div>
                </div>
                @if($prescription->diagnosis)
                    <div class="info-row">
                        <div class="info-label">{{ __('Diagnosis') }}:</div>
                        <div class="info-value">{{ $prescription->diagnosis }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($prescription->instructions)
        <!-- Special Instructions -->
        <div class="section">
            <div class="section-header">
                {{ __('Special Instructions') }}
            </div>
            <div class="section-content">
                <p style="padding: 15px; background: #f0f8ff; border-radius: 5px; border-left: 4px solid #4299e1;">
                    {{ $prescription->instructions }}
                </p>
            </div>
        </div>
    @endif

    <!-- Prescribed Medications -->
    <div class="section">
        <div class="section-header">
            {{ __('Prescribed Medications') }}
        </div>
        <div class="section-content">
            @if($prescription->items && $prescription->items->count())
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('Medicine') }}</th>
                            <th>{{ __('Dosage') }}</th>
                            <th>{{ __('Frequency') }}</th>
                            <th>{{ __('Duration') }}</th>
                            <th>{{ __('Notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($prescription->items as $index => $item)
                            <tr>
                                <td><strong>{{ $item->medicine_name }}</strong></td>
                                <td>{{ $item->dosage }}</td>
                                <td>{{ $item->frequency }}</td>
                                <td>{{ $item->duration }}</td>
                                <td style="font-size: 9px;">{{ $item->note ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Medication Count Summary -->
                <div class="summary-box" style="background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);">
                    <div class="summary-label">{{ __('Total Medications Prescribed') }}</div>
                    <div class="summary-value">{{ $prescription->items->count() }} {{ __('medication(s)') }}</div>
                </div>
            @else
                <div style="text-align: center; padding: 40px; color: #718096;">
                    <p>{{ __('No medications prescribed') }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Important Notes -->
    <div class="section">
        <div class="section-header">
            {{ __('Important Medical Notes') }}
        </div>
        <div class="section-content">
            <div style="font-size: 10px; color: #718096; line-height: 1.6;">
                <p><strong>{{ __('Please Note') }}:</strong></p>
                <ul style="margin-left: 20px; margin-top: 10px;">
                    <li>{{ __('Take medications exactly as prescribed by your doctor') }}</li>
                    <li>{{ __('Complete the full course of treatment even if you feel better') }}</li>
                    <li>{{ __('Do not share your medications with others') }}</li>
                    <li>{{ __('Store medications in a cool, dry place away from direct sunlight') }}</li>
                    <li>{{ __('Contact your doctor if you experience any side effects') }}</li>
                </ul>
                
                <div style="margin-top: 20px; padding: 12px; background: #fff5f5; border: 1px solid #feb2b2; border-radius: 5px;">
                    <p><strong style="color: #742a2a;">{{ __('Emergency Contact') }}:</strong></p>
                    <p style="color: #742a2a;">{{ __('If you experience severe side effects or allergic reactions, contact your doctor immediately or seek emergency medical attention.') }}</p>
                </div>

                <div style="margin-top: 15px; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 15px;">
                    <p><strong>{{ __('Doctor Signature') }}:</strong> _______________________</p>
                    <p style="margin-top: 10px;">{{ $prescription->doctor->name }}</p>
                    <p>{{ __('Licensed Medical Practitioner') }}</p>
                </div>
            </div>
        </div>
    </div>

</x-report-layout>
