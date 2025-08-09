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
                        <button wire:click="downloadReport" class="px-3 py-2 sm:px-4 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm sm:text-base whitespace-nowrap">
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
                    <p class="text-base text-gray-800 dark:text-gray-200">{{ $patient->created_at->format('Y-m-d') }}</p>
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
                    <div wire:key="tab-treatment">@include('livewire.components.Treatment', ['patient' => $patient])</div>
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
</div>




