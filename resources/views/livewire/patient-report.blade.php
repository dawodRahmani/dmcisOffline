<x-report-layout :title="__('messages.patient_report')" :subtitle="$patient->full_name . ' ' . $patient->surname">
    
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

    @if($lastTreatment)
        <!-- Last Treatment Plan Section -->
        <div class="section">
            <div class="section-header">
                {{ __('messages.last_treatment_plan') }}
            </div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">{{ __('messages.description') }}:</div>
                        <div class="info-value">{{ $lastTreatment->description }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">{{ __('patient.period') }}:</div>
                        <div class="info-value">
                            {{ $lastTreatment->start_date?->format('Y-m-d') }} - {{ $lastTreatment->end_date?->format('Y-m-d') }}
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">{{ __('patient.doctor') }}:</div>
                        <div class="info-value">{{ $lastTreatment->doctor->name }}</div>
                    </div>
                </div>

                <!-- Treatment Items Table -->
                @if($lastTreatment->treatement_plan_items->count())
                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ __('messages.service') }}</th>
                                <th>{{ __('messages.tooth') }}</th>
                                <th>{{ __('messages.price') }}</th>
                                <th>{{ __('messages.Status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lastTreatment->treatement_plan_items as $item)
                                <tr>
                                    <td>{{ $item->service->name }}</td>
                                    <td>
                                        @if($item->is_general_service)
                                            <span class="status-badge status-approved">{{ __('messages.general') }}</span>
                                        @else
                                            {{ $item->quadrant }}-{{ $item->tooth_number }}
                                        @endif
                                    </td>
                                    <td class="amount amount-positive">AFG {{ number_format($item->services_price, 2) }}</td>
                                    <td>
                                        <span class="status-badge status-approved">{{ __('messages.Completed') }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Treatment Summary -->
                    <div class="summary-box">
                        <div class="summary-label">{{ __('messages.Total Treatment Cost') }}</div>
                        <div class="summary-value">AFG {{ number_format($lastTreatment->treatement_plan_items->sum('services_price'), 2) }}</div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if($patient->medicalHistories->count())
        <!-- Medical History Section -->
        <div class="section">
            <div class="section-header">
                {{ __('messages.medical_history') }}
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
                        @foreach($patient->medicalHistories as $history)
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

    <!-- Report Summary -->
    <div class="section">
        <div class="section-header">
            {{ __('messages.Report Summary') }}
        </div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">{{ __('messages.Total Appointments') }}:</div>
                    <div class="info-value">{{ $patient->appointments?->count() ?? 0 }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('messages.Treatment Plans') }}:</div>
                    <div class="info-value">{{ $patient->treatementPlans?->count() ?? 0 }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('messages.Last Visit') }}:</div>
                    <div class="info-value">
                        {{ $patient->appointments?->last()?->appointment_date?->format('Y-m-d') ?? __('messages.No visits recorded') }}
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">{{ __('messages.Patient Since') }}:</div>
                    <div class="info-value">{{ $patient->created_at->format('Y-m-d') }}</div>
                </div>
            </div>
        </div>
    </div>

</x-report-layout>