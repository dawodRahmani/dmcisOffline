<div>
    <div class="max-w-6xl mx-auto p-4 sm:p-6 lg:px-8">
        <!-- Header -->
        <div class="bg-blue-600 dark:bg-blue-800 text-white p-4 rounded-t-lg shadow-md">
            <h1 class="text-2xl font-bold">{{ __('patient.patient_records') }}: {{ $patient->full_name }}</h1>
        </div>

        <!-- Patient Info Card -->
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-b-lg">
            <!-- Basic Info Section -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ $patient->full_name . ' ' . $patient->surname }}</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                            <span class="font-medium">{{ __('patient.patient_code') }}:</span> {{ $patient->patient_code }}
                        </p>
                    </div>
                    <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-2 sm:space-x-2 rtl:space-x-reverse">
                        <a href="{{ route('treatment-plan.create', $patient->id) }}" class="px-3 py-2 sm:px-4 bg-blue-500 text-white rounded-md hover:bg-blue-600 text-center text-sm sm:text-base whitespace-nowrap">
                            {{ __('patient.create_treatment_plan') }}
                        </a>
                        <a href="{{ route('treatment.show', ['patient' => $patient->id]) }}" class="px-3 py-2 sm:px-4 bg-purple-600 text-white rounded-md hover:bg-purple-700 text-center text-sm sm:text-base whitespace-nowrap">
                            {{ __('patient.view_treatment_chart') }}
           

                        </a>
                        <button wire:click="openReportModal" class="px-3 py-2 sm:px-4 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm sm:text-base whitespace-nowrap">
                            {{ __('patient.download_report') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 p-6">
                <div class="space-y-1">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('patient.age') }}</h3>
                    <p class="text-base text-gray-800 dark:text-gray-200">{{ $patient->age }}</p>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('patient.gender') }}</h3>
                    <p class="text-base text-gray-800 dark:text-gray-200">{{ $patient->sex }}</p>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('patient.phone') }}</h3>
                    <p class="text-base text-gray-800 dark:text-gray-200">{{ $patient->phone }}</p>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('patient.blood_type') }}</h3>
                    <p class="text-base text-gray-800 dark:text-gray-200">{{ $patient->blood_type }}</p>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('patient.marital_status') }}</h3>
                    <p class="text-base text-gray-800 dark:text-gray-200">{{ $patient->marital_status }}</p>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('patient.registration_date') }}</h3>
                    <p class="text-base text-gray-800 dark:text-gray-200">{{ \App\Services\ShamsiDateConverter::formatForDisplay($patient->created_at->format('Y-m-d'), $calendar_type) }}</p>
                </div>
                <div class="sm:col-span-2 md:col-span-3 space-y-1">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('patient.address') }}</h3>
                    <p class="text-base text-gray-800 dark:text-gray-200">{{ $patient->address }}</p>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="border-t border-gray-200 dark:border-gray-700">
                <nav class="-mb-px flex overflow-x-auto sm:flex-wrap sm:justify-start">
                    @foreach($tabs as $key => $label)
                        <button wire:click.prevent="setActiveTab('{{ $key }}')" 
                                class="whitespace-nowrap flex-shrink-0 py-3 px-3 sm:px-4 border-b-2 font-medium text-xs sm:text-sm focus:outline-none transition-colors duration-200
                                {{ $activeTab === $key ? 'border-blue-500 text-blue-600 dark:border-blue-400 dark:text-blue-300 bg-blue-50 dark:bg-blue-900/20' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:border-gray-600' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </nav>
            </div>
        </div>

        <!-- Content Area -->
        <div class="mt-6 bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            @switch($activeTab)
                @case('Appointment')
                    <div wire:key="tab-appointment"><livewire:patient-appointments :patient="$patient" :key="'patient-appointments-' . $patient->id" /></div>
                    @break
                @case('medical_history')
                    <div wire:key="tab-med-history"><livewire:patient-medical-history :patient="$patient" :key="'patient-medical-history-' . $patient->id" /></div>
                    @break
                @case('xrays_files')
                    <div wire:key="tab-xray"><livewire:patient-files :patient="$patient" :key="'patient-files-' . $patient->id" /></div>
                    @break
                @case('follow_up')
                    <div wire:key="tab-followup"><livewire:patient-follow-ups :patientId="$patient->id" :key="'patient-follow-ups-' . $patient->id" /></div>
                    @break
                @case('Treatment')
                    <div wire:key="tab-treatment">@include('livewire.components.Treatment', ['patient' => $patient, 'calendar_type' => $calendar_type])</div>
                    @break
                @case('Payment')
                    <div wire:key="tab-payment"><livewire:patient-payments :patient="$patient" :key="'patient-payments-' . $patient->id" /></div>
                    @break
                @case('prescriptions')
                    <div wire:key="tab-prescription"><livewire:patient-prescriptions :patient="$patient" :key="'patient-prescriptions-' . $patient->id" /></div>
                    @break
            @endswitch
        </div>
    </div>

    <!-- Dynamic Report Modal -->
    @if($showReportModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" x-data="{}" @click.self="@this.closeReportModal()">
            <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white dark:bg-gray-800">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('patient.customize_report') }}
                        </h3>
                        <button wire:click="closeReportModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <!-- Report Sections -->
                        <div>
                            <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">{{ __('patient.Report Sections') }}</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" wire:model="reportSections.patient_info" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('messages.personal_information') }}</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" wire:model="reportSections.appointments" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.tabs.Appointment') }}</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" wire:model="reportSections.medical_history" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.tabs.medical_history') }}</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" wire:model="reportSections.treatments" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.tabs.Treatment') }}</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" wire:model="reportSections.payments" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.tabs.Payment') }}</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" wire:model="reportSections.prescriptions" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.tabs.prescriptions') }}</span>
                                </label>
                            </div>
                        </div>

                        <!-- Specific Selections -->
                        <div>
                            @if($reportSections['treatments'] && $patient->treatement_plans->count())
                                <div class="mb-4">
                                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">{{ __('patient.Treatment Plans') }}</h4>
                                    <div class="mb-2">
                                        <label class="flex items-center mb-1">
                                            <input type="radio" wire:model="treatmentSelectionType" value="all" class="text-blue-600">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.All Treatments') }}</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" wire:model="treatmentSelectionType" value="specific" class="text-blue-600">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.Select Specific') }}</span>
                                        </label>
                                    </div>
                                    @if($treatmentSelectionType === 'specific')
                                        <div class="space-y-2 max-h-32 overflow-y-auto border rounded p-2">
                                            @foreach($patient->treatement_plans->sortByDesc('created_at') as $treatment)
                                                <label class="flex items-center">
                                                    <input type="checkbox" wire:model="selectedTreatments" value="{{ $treatment->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm">
                                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                                        {{ $treatment->description }} ({{ \App\Services\ShamsiDateConverter::formatForDisplay($treatment->created_at->format('Y-m-d'), $calendar_type) }})
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if($reportSections['appointments'] && $patient->appointments->count())
                                <div class="mb-4">
                                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">{{ __('patient.Appointments') }}</h4>
                                    <div class="mb-2">
                                        <label class="flex items-center mb-1">
                                            <input type="radio" wire:model="appointmentSelectionType" value="all" class="text-blue-600">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.All Appointments') }}</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" wire:model="appointmentSelectionType" value="specific" class="text-blue-600">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.Select Specific') }}</span>
                                        </label>
                                    </div>
                                    @if($appointmentSelectionType === 'specific')
                                        <div class="space-y-2 max-h-32 overflow-y-auto border rounded p-2">
                                            @foreach($patient->appointments->sortByDesc('appointment_date') as $appointment)
                                                <label class="flex items-center">
                                                    <input type="checkbox" wire:model="selectedAppointments" value="{{ $appointment->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm">
                                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                                        {{ \App\Services\ShamsiDateConverter::formatForDisplay($appointment->appointment_date->format('Y-m-d'), $calendar_type) }} - {{ $appointment->service->name ?? 'Service' }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if($reportSections['payments'] && $patient->payments->count())
                                <div class="mb-4">
                                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">{{ __('patient.Payments') }}</h4>
                                    <div class="mb-2">
                                        <label class="flex items-center mb-1">
                                            <input type="radio" wire:model="paymentSelectionType" value="all" class="text-blue-600">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.All Payments') }}</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" wire:model="paymentSelectionType" value="specific" class="text-blue-600">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('Select Specific') }}</span>
                                        </label>
                                    </div>
                                    @if($paymentSelectionType === 'specific')
                                        <div class="space-y-2 max-h-32 overflow-y-auto border rounded p-2">
                                            @foreach($patient->payments->sortByDesc('created_at') as $payment)
                                                <label class="flex items-center">
                                                    <input type="checkbox" wire:model="selectedPayments" value="{{ $payment->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm">
                                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                                        AFG {{ number_format($payment->total_amount, 2) }} ({{ \App\Services\ShamsiDateConverter::formatForDisplay($payment->created_at->format('Y-m-d'), $calendar_type) }})
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if($reportSections['prescriptions'] && $patient->prescriptions->count())
                                <div class="mb-4">
                                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">{{ __('patient.Prescriptions') }}</h4>
                                    <div class="mb-2">
                                        <label class="flex items-center mb-1">
                                            <input type="radio" wire:model="prescriptionSelectionType" value="all" class="text-blue-600">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.All Prescriptions') }}</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" wire:model="prescriptionSelectionType" value="specific" class="text-blue-600">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('Select Specific') }}</span>
                                        </label>
                                    </div>
                                    @if($prescriptionSelectionType === 'specific')
                                        <div class="space-y-2 max-h-32 overflow-y-auto border rounded p-2">
                                            @foreach($patient->prescriptions->sortByDesc('created_at') as $prescription)
                                                <label class="flex items-center">
                                                    <input type="checkbox" wire:model="selectedPrescriptions" value="{{ $prescription->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm">
                                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                                        {{ \App\Services\ShamsiDateConverter::formatForDisplay($prescription->created_at->format('Y-m-d'), $calendar_type) }} - Dr. {{ $prescription->doctor->name ?? 'Unknown' }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if($reportSections['medical_history'] && $patient->medicalHistories->count())
                                <div class="mb-4">
                                    <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">{{ __('patient.Medical History') }}</h4>
                                    <div class="mb-2">
                                        <label class="flex items-center mb-1">
                                            <input type="radio" wire:model="medicalHistorySelectionType" value="all" class="text-blue-600">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('patient.All History') }}</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" wire:model="medicalHistorySelectionType" value="specific" class="text-blue-600">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('Select Specific') }}</span>
                                        </label>
                                    </div>
                                    @if($medicalHistorySelectionType === 'specific')
                                        <div class="space-y-2 max-h-32 overflow-y-auto border rounded p-2">
                                            @foreach($patient->medicalHistories->sortByDesc('diagnosis_date') as $history)
                                                <label class="flex items-center">
                                                    <input type="checkbox" wire:model="selectedMedicalHistories" value="{{ $history->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm">
                                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                                        {{ $history->condition }} ({{ \App\Services\ShamsiDateConverter::formatForDisplay($history->diagnosis_date->format('Y-m-d'), $calendar_type) }})
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button wire:click="closeReportModal" class="px-4 py-2 bg-gray-300 text-gray-700 text-base font-medium rounded-md shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            {{ __('patient.Cancel') }}
                        </button>
                        <button wire:click="generateReport" class="px-4 py-2 bg-blue-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            {{ __('patient.Generate Report') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>




