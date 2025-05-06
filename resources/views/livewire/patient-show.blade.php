<div>
<div class="w-full p-4 lg:px-8">
    <!-- Header -->
    <div class="bg-blue-600 dark:bg-blue-800 text-white p-4 rounded-t-lg shadow">
        <h1 class="text-2xl font-bold">Patient Records: {{ $patient->full_name }}</h1>
    </div>
    
    <!-- Patient Info Card -->
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-b-lg overflow-hidden">
        <!-- Basic Info Section -->
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ $patient->full_name." ".  $patient->surname}}</h2>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        <span class="font-medium">Patient Code:</span> {{ $patient->patient_code }}
                    </p>
                </div>
                <!-- <div class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $patient->status }}
                </div> -->
            </div>
        </div>
        
        <!-- Details Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
            <!-- Column 1 -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Age</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->age }}</p>
                </div>
                
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Address</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->address }}</p>
                </div>
                
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Registration Date</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->created_at->format('Y-m-d') }}</p>
                </div>
                
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Gender</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->sex }}</p>
                </div>
            </div>
            
            <!-- Column 2 -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Phone</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->phone }} years</p>
                </div>
                
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Blood Type</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->blood_type }}</p>
                </div>
                
                <div>
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Marital Status</h3>
                    <p class="text-gray-800 dark:text-gray-200 mt-1">{{ $patient->marital_status }}</p>
                </div>
                
              
            </div>
        </div>
        
        <!-- Navigation Tabs -->
        <div class="border-t border-gray-200 dark:border-gray-700">
            <nav class="flex flex-wrap">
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
                @case('sessions')
                    @include('livewire.components.patient-tabs-sessions', ['patient' => $patient])
                    @break
                @case('medical_history')
                    <livewire:patient-medical-history :patient="$patient" :key="'patient-medical-history-'.$patient->id" />
                    @break
                @case('xrays_files')
                    <livewire:patient-files :patient="$patient" :key="'patient-files-'.$patient->id" />
                    @break
                    @case('follow_up')
                        @include('livewire.components.patient-tabs-follow-up', ['patient' => $patient])
                        @break

                @case('Treatment')
                @include('livewire.components.Treatment', ['patient' => $patient])
                @break

                @case('Payment')
                @include('livewire.components.Payment', ['patient' => $patient])
                @break

            @endswitch
        </div>
    </div>
</div>
</div>
