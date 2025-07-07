<div>
<div class="max-w-6xl mx-auto p-4 sm:p-6 lg:px-8">
    <!-- Header -->
    <div class="bg-blue-600 dark:bg-blue-800 text-white p-4 rounded-t-lg shadow">
        <h1 class="text-2xl font-bold">{{ __('patient.patient_records') }}: {{ $patient->full_name }}</h1>
    </div>
    
    <!-- Patient Info Card -->
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-b-lg overflow-hidden">
        <!-- Basic Info Section -->
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-2 sm:space-y-0">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ $patient->full_name." ".  $patient->surname}}</h2>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        <span class="font-medium">{{ __('patient.patient_code') }}:</span> {{ $patient->patient_code }}
                    </p>
                </div>
                <!-- <div class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $patient->status }}
                </div> -->
            </div>
        </div>
        
        <!-- Details Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-6">
            <!-- Column 1 -->
            <div class="space-y-4">

                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('patient.age') }}</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->age }}</p>
                </div>
                
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('patient.address') }}</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->address }}</p>
                </div>
                
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('patient.registration_date') }}</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->created_at->format('Y-m-d') }}</p>
                </div>
                
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('patient.gender') }}</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->sex }}</p>
                </div>
            </div>
            
            <!-- Column 2 -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('patient.phone') }}</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->phone }} years</p>
                </div>
                
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('patient.blood_type') }}</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->blood_type }}</p>
                </div>
                
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('patient.marital_status') }}</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->marital_status }}</p>
                </div>
                
              
            </div>
        </div>

        <div class="p-6 flex justify-end">
            <button wire:click="downloadReport" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                {{ __('patient.download_report') }}
            </button>
        </div>

        <!-- Navigation Tabs -->
        <div class="border-t border-gray-200 dark:border-gray-700">
            <nav class="flex flex-wrap overflow-x-auto sm:overflow-visible whitespace-nowrap space-x-1">
                @foreach($tabs as $key => $label)
                    <button wire:click="setActiveTab('{{ $key }}')" 
                            class="px-6 py-3 text-sm font-medium {{ $activeTab === $key ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </nav>
        </div>
        
        <!-- Content Area -->
        <div class="p-6 bg-gray-50 dark:bg-gray-900">
            @switch($activeTab)
                @case('Appointment')
                    <livewire:patient-appointments :patient="$patient" :key="'patient-appointments-'.$patient->id" />
                    @break
                @case('medical_history')
                    <livewire:patient-medical-history :patient="$patient" :key="'patient-medical-history-'.$patient->id" />
                    @break
                @case('xrays_files')
                    <livewire:patient-files :patient="$patient" :key="'patient-files-'.$patient->id" />
                    @break
                    @case('follow_up')
                        <livewire:patient-follow-ups :patientId="$patient->id" :key="'patient-follow-ups-'.$patient->id" />
                        @break

                @case('Treatment')
                @include('livewire.components.Treatment', ['patient' => $patient])
                @break

                @case('Payment')
                <livewire:patient-payments :patient="$patient" :key="'patient-payments-'.$patient->id" />
                @break

                @case('prescriptions')
                <livewire:patient-prescriptions :patient="$patient" :key="'patient-prescriptions-'.$patient->id" />
                @break

            @endswitch
        </div>

          <!-- Sticky Button -->
    <a href="{{ route('treatment-plan.create' , $patient->id) }}" 
    class="fixed bottom-4 right-4 md:bottom-6 md:right-6 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-full shadow-lg flex items-center space-x-2">
     <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
         <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-3-3v6m-7 4h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
     </svg>
     <span>{{ __('patient.create_treatment_plan') }}</span>
 </a>
    </div>
</div>
</div>


