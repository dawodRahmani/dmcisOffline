<x-report-layout :title="__('messages.patient_report')" :subtitle="$patient->full_name . ' ' . $patient->surname">
    
    @if($reportSections['patient_info'])
        <!-- Patient Information Section -->
        <div class="section">
            <div class="section-header">
                {{ __('messages.personal_information') }}
            </div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">{{ __('messages.patient_code') }}:</div>
                        <div class="info-value">{{ $patient->patient_code }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">{{ __('patient.full_name') }}:</div>
                        <div class="info-value">{{ $patient->full_name }} {{ $patient->surname }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">{{ __('messages.age') }}:</div>
                        <div class="info-value">{{ $patient->age }} {{ __('messages.years old') }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">{{ __('messages.gender') }}:</div>
                        <div class="info-value">{{ ucfirst($patient->sex) }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">{{ __('messages.phone') }}:</div>
                        <div class="info-value">{{ $patient->phone }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">{{ __('messages.blood_type') }}:</div>
                        <div class="info-value">{{ $patient->blood_type ?? __('messages.Not specified') }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">{{ __('messages.address') }}:</div>
                        <div class="info-value">{{ $patient->address }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">{{ __('messages.registered') }}:</div>
                        <div class="info-value">{{ $patient->created_at->format('Y-m-d') }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($reportSections['appointments'] && $selectedAppointments->count())
        <!-- Appointments Section -->
        <div class="section">
            <div class="section-header">
                {{ __('patient.tabs.Appointment') }}
            </div>
            <div class="section-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('messages.date') }}</th>
                            <th>{{ __('messages.time') }}</th>
                            <th>{{ __('messages.service') }}</th>
                            <th>{{ __('messages.doctor') }}</th>
                            <th>{{ __('messages.Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($selectedAppointments->sortByDesc('appointment_date') as $appointment)
                            <tr>
                                <td>{{ $appointment->appointment_date->format('Y-m-d') }}</td>
                                <td>{{ $appointment->appointment_time }}</td>
                                <td>{{ $appointment->service->name ?? '-' }}</td>
                                <td>{{ $appointment->doctor->name ?? '-' }}</td>
                                <td>
                                    <span class="status-badge status-{{ strtolower($appointment->status) }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($reportSections['treatments'] && $selectedTreatments->count())
        <!-- Treatment Plans Section -->
        <div class="section">
            <div class="section-header">
                {{ __('treatment_plan.treatment_chart') }}
            </div>
            <div class="section-content">
                @foreach($selectedTreatments->sortByDesc('created_at') as $treatment)
                    <div style="margin-bottom: 15px; padding: 10px; border: 1px solid #e5e5e5; border-radius: 3px;">
                        <h4 style="margin-bottom: 8px; color: #000; font-size: 14px;">{{ __('patient.treatment_plan_number', ['id' => $treatment->id]) }}</h4>
                        
                        <div style="display: flex; margin-bottom: 10px; font-size: 10px;">
                            <div style="margin-right: 20px;"><strong>{{ __('treatment_plan.description') }}:</strong> {{ $treatment->description }}</div>
                            <div style="margin-right: 20px;"><strong>{{ __('treatment_plan.doctor') }}:</strong> {{ $treatment->doctor->name }}</div>
                            <div><strong>{{ __('patient.period') }}:</strong> {{ $treatment->start_date?->format('Y-m-d') }} - {{ $treatment->end_date?->format('Y-m-d') }}</div>
                        </div>

                        @if($treatment->treatement_plan_items->count())
                            <!-- Treatment Chart Table -->
                            <div style="margin-top: 10px;">
                                <h4 style="margin-bottom: 10px; color: #000; font-size: 12px;">Treatment Chart</h4>
                                <table class="table" style="margin-top: 10px;">
                                    <thead>
                                        <tr>
                                            <th>Service</th>
                                            <th>Tooth</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($treatment->treatement_plan_items as $item)
                                            <tr>
                                                <td>{{ $item->service->name }}</td>
                                                <td>
                                                    @if($item->is_general_service)
                                                        <span class="status-badge status-approved">General</span>
                                                    @else
                                                        {{ $item->quadrant }}-{{ $item->tooth_number }}
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="status-badge status-approved">Planned</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($reportSections['medical_history'] && $selectedMedicalHistories->count())
        <!-- Medical History Section -->
        <div class="section">
            <div class="section-header">
                {{ __('patient.tabs.medical_history') }}
            </div>
            <div class="section-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('messages.Condition') }}</th>
                            <th>{{ __('messages.Diagnosis Date') }}</th>
                            <th>{{ __('messages.Status') }}</th>
                            <th>{{ __('messages.Notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($selectedMedicalHistories as $history)
                            <tr>
                                <td>{{ $history->condition }}</td>
                                <td>{{ $history->diagnosis_date->format('Y-m-d') }}</td>
                                <td>
                                    <span class="status-badge status-{{ strtolower($history->status) }}">
                                        {{ ucfirst($history->status) }}
                                    </span>
                                </td>
                                <td>{{ $history->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($reportSections['payments'] && $selectedPayments->count())
        <!-- Payments Section -->
        <div class="section">
            <div class="section-header">
                {{ __('patient.tabs.Payment') }}
            </div>
            <div class="section-content">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('messages.date') }}</th>
                            <th>{{ __('messages.Total Amount') }}</th>
                            <th>{{ __('messages.Paid Amount') }}</th>
                            <th>{{ __('messages.Remaining Amount') }}</th>
                            <th>{{ __('messages.Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($selectedPayments->sortByDesc('created_at') as $payment)
                            <tr>
                                <td>{{ $payment->created_at->format('Y-m-d') }}</td>
                                <td class="amount amount-positive">AFG {{ number_format($payment->total_amount, 2) }}</td>
                                <td class="amount amount-positive">AFG {{ number_format($payment->paid_amount, 2) }}</td>
                                <td class="amount {{ $payment->remaining_amount > 0 ? 'amount-negative' : 'amount-positive' }}">
                                    AFG {{ number_format($payment->remaining_amount, 2) }}
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $payment->remaining_amount <= 0 ? 'paid' : ($payment->paid_amount > 0 ? 'pending' : 'unpaid') }}">
                                        {{ $payment->remaining_amount <= 0 ? __('Paid') : ($payment->paid_amount > 0 ? __('Partial') : __('Unpaid')) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($reportSections['prescriptions'] && $selectedPrescriptions->count())
        <!-- Prescriptions Section -->
        <div class="section">
            <div class="section-header">
                {{ __('patient.tabs.prescriptions') }}
            </div>
            <div class="section-content">
                @foreach($selectedPrescriptions->sortByDesc('created_at') as $prescription)
                    <div style="margin-bottom: 15px; padding: 10px; border: 1px solid #e5e5e5; border-radius: 5px;">
                        <div class="info-row">
                            <div class="info-label">{{ __('messages.date') }}:</div>
                            <div class="info-value">{{ $prescription->created_at->format('Y-m-d') }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">{{ __('messages.doctor') }}:</div>
                            <div class="info-value">{{ $prescription->doctor->name ?? '-' }}</div>
                        </div>
                        
                        @if($prescription->items->count())
                            <table class="table" style="margin-top: 8px;">
                                <thead>
                                    <tr>
                                        <th>{{ __('messages.Medicine') }}</th>
                                        <th>{{ __('messages.Dosage') }}</th>
                                        <th>{{ __('messages.Instructions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($prescription->items as $item)
                                        <tr>
                                            <td>{{ $item->medicine_name }}</td>
                                            <td>{{ $item->dosage }}</td>
                                            <td>{{ $item->instructions }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</x-report-layout>