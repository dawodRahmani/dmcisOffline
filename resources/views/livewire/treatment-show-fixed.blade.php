<div>
    <!-- Page Header -->
    <div class="bg-blue-600 dark:bg-blue-800 text-white p-4 rounded-t-lg shadow-md mb-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <a href="{{ route('patients.show', $patientId) }}" class="text-white hover:text-blue-200 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold">{{ __('treatment_plan.treatment_plan_view') }}</h1>
                    @if($this->patient)
                        <p class="mt-1 text-sm text-blue-100">
                            {{ __('treatment_plan.patient') }}: {{ $this->patient->first_name }} {{ $this->patient->last_name }}
                        </p>
                    @endif
                </div>
            </div>
            
            <!-- Treatment Plan Selector -->
            @if($this->treatmentPlans && $this->treatmentPlans->count() > 1)
                <div class="max-w-xs">
                    <select wire:change="selectTreatmentPlan($event.target.value)" 
                            class="block w-full rounded-md border-gray-300 bg-white text-gray-900">
                        @foreach($this->treatmentPlans as $plan)
                            <option value="{{ $plan->id }}" {{ ($this->selectedTreatmentPlan && $this->selectedTreatmentPlan->id === $plan->id) ? 'selected' : '' }}>
                                {{ __('treatment_plan.treatment_plan_view') }} #{{ $plan->id }} - {{ ucfirst($plan->status ?? 'pending') }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
    </div>

    <!-- Main Content -->
        @if($this->selectedTreatmentPlan)
            <!-- Treatment Plan Info -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6 p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('treatment_plan.plan_id') }}</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">#{{ $this->selectedTreatmentPlan->id }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('treatment_plan.status') }}</h3>
                        <span class="mt-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            {{ ($this->selectedTreatmentPlan->status ?? 'pending') === 'completed' ? 'bg-green-100 text-green-800' : 
                               (($this->selectedTreatmentPlan->status ?? 'pending') === 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                               (($this->selectedTreatmentPlan->status ?? 'pending') === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                            {{ ucfirst(str_replace('_', ' ', $this->selectedTreatmentPlan->status ?? 'pending')) }}
                        </span>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('treatment_plan.doctor') }}</h3>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            @if($this->selectedTreatmentPlan->doctor)
                                {{ $this->selectedTreatmentPlan->doctor->name }}
                            @else
                                {{ __('treatment_plan.not_assigned') }}
                            @endif
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('treatment_plan.date_range') }}</h3>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            @if($this->selectedTreatmentPlan->start_date && $this->selectedTreatmentPlan->start_date->year > 1900)
                                @if($calendar_type === 'shamsi')
                                    {{ \App\Services\ShamsiDateConverter::toShamsi($this->selectedTreatmentPlan->start_date->format('Y-m-d')) }}
                                @else
                                    {{ $this->selectedTreatmentPlan->start_date->format('M d, Y') }}
                                @endif
                            @elseif($this->selectedTreatmentPlan->created_at)
                                @if($calendar_type === 'shamsi')
                                    {{ \App\Services\ShamsiDateConverter::toShamsi($this->selectedTreatmentPlan->created_at->format('Y-m-d')) }}
                                @else
                                    {{ $this->selectedTreatmentPlan->created_at->format('M d, Y') }}
                                @endif
                            @else
                                @if($calendar_type === 'shamsi')
                                    {{ $current_shamsi_date }}
                                @else
                                    {{ now()->format('M d, Y') }}
                                @endif
                            @endif
                            - 
                            @if($this->selectedTreatmentPlan->end_date && $this->selectedTreatmentPlan->end_date->year > 1900)
                                @if($calendar_type === 'shamsi')
                                    {{ \App\Services\ShamsiDateConverter::toShamsi($this->selectedTreatmentPlan->end_date->format('Y-m-d')) }}
                                @else
                                    {{ $this->selectedTreatmentPlan->end_date->format('M d, Y') }}
                                @endif
                            @elseif($this->selectedTreatmentPlan->created_at)
                                @if($calendar_type === 'shamsi')
                                    {{ \App\Services\ShamsiDateConverter::toShamsi($this->selectedTreatmentPlan->created_at->addDays(7)->format('Y-m-d')) }}
                                @else
                                    {{ $this->selectedTreatmentPlan->created_at->addDays(7)->format('M d, Y') }}
                                @endif
                            @else
                                @if($calendar_type === 'shamsi')
                                    {{ $current_shamsi_date }}
                                @else
                                    {{ now()->addDays(7)->format('M d, Y') }}
                                @endif
                            @endif
                        </p>
                    </div>
                </div>
                
                <!-- Download PDF Button -->
                <div class="mt-4 flex justify-end">
                    <button wire:click="downloadTreatmentPlan" 
                            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        {{ __('treatment_plan.download_pdf') }}
                    </button>
                </div>
                
                @if($this->selectedTreatmentPlan->description)
                    <div class="mt-4">
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('treatment_plan.description') }}</h3>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $this->selectedTreatmentPlan->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Dental Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-6">{{ __('treatment_plan.dental_chart_treatment_plan') }}</h2>
                    
                    <!-- Patient View - Simplified Dental Arch -->
                    <div class="flex flex-col items-center space-y-8">
                        <!-- Upper Jaw -->
                        <div class="w-full max-w-4xl">
                            <h3 class="text-center text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">{{ __('treatment_plan.upper_jaw') }}</h3>
                            <div class="grid grid-cols-2 gap-8">
                                <!-- Upper Right (Q1) -->
                                <div class="text-center">
                                    <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-3">{{ __('treatment_plan.right_side') }} (Q1)</h4>
                                    <div class="flex justify-center space-x-2">
                                        @for($tooth = 8; $tooth >= 1; $tooth--)
                                            <div class="relative group">
                                                <div class="w-12 h-16 rounded-lg border-2 flex flex-col items-center justify-center cursor-pointer transition-all duration-200
                                                    {{ isset($this->teethTreatments['Q1'][$tooth]) ? 'border-red-500 bg-red-50 dark:bg-red-900 shadow-md' : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 hover:border-gray-400' }}">
                                                    <span class="text-xs font-bold {{ isset($this->teethTreatments['Q1'][$tooth]) ? 'text-red-700 dark:text-red-300' : 'text-gray-600 dark:text-gray-400' }}">{{ $tooth }}</span>
                                                    @if(isset($this->teethTreatments['Q1'][$tooth]))
                                                        <div class="w-2 h-2 bg-red-500 rounded-full mt-1"></div>
                                                    @endif
                                                </div>
                                                
                                                <!-- Tooth Treatment Details -->
                                                @if(isset($this->teethTreatments['Q1'][$tooth]))
                                                    <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-10">
                                                        <div class="bg-gray-900 text-white text-xs rounded-lg p-3 shadow-lg max-w-xs">
                                                            <div class="font-semibold mb-1">Q1-{{ $tooth }} {{ __('treatment_plan.treatments') }}:</div>
                                                            @foreach($this->teethTreatments['Q1'][$tooth] as $treatment)
                                                                <div class="border-b border-gray-700 pb-1 mb-1 last:border-b-0 last:pb-0 last:mb-0">
                                                                    <div class="font-medium">{{ $treatment['service_name'] }}</div>
                                                                    <div class="text-gray-300">AFG{{ number_format($treatment['final_price'], 2) }}</div>
                                                                    @if($treatment['note'])
                                                                        <div class="text-gray-400 text-xs">{{ $treatment['note'] }}</div>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                                
                                <!-- Upper Left (Q2) -->
                                <div class="text-center">
                                    <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-3">{{ __('treatment_plan.left_side') }} (Q2)</h4>
                                    <div class="flex justify-center space-x-2">
                                        @for($tooth = 1; $tooth <= 8; $tooth++)
                                            <div class="relative group">
                                                <div class="w-12 h-16 rounded-lg border-2 flex flex-col items-center justify-center cursor-pointer transition-all duration-200
                                                    {{ isset($this->teethTreatments['Q2'][$tooth]) ? 'border-red-500 bg-red-50 dark:bg-red-900 shadow-md' : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 hover:border-gray-400' }}">
                                                    <span class="text-xs font-bold {{ isset($this->teethTreatments['Q2'][$tooth]) ? 'text-red-700 dark:text-red-300' : 'text-gray-600 dark:text-gray-400' }}">{{ $tooth }}</span>
                                                    @if(isset($this->teethTreatments['Q2'][$tooth]))
                                                        <div class="w-2 h-2 bg-red-500 rounded-full mt-1"></div>
                                                    @endif
                                                </div>
                                                
                                                <!-- Tooth Treatment Details -->
                                                @if(isset($this->teethTreatments['Q2'][$tooth]))
                                                    <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-10">
                                                        <div class="bg-gray-900 text-white text-xs rounded-lg p-3 shadow-lg max-w-xs">
                                                            <div class="font-semibold mb-1">Q2-{{ $tooth }} Treatments:</div>
                                                            @foreach($this->teethTreatments['Q2'][$tooth] as $treatment)
                                                                <div class="border-b border-gray-700 pb-1 mb-1 last:border-b-0 last:pb-0 last:mb-0">
                                                                    <div class="font-medium">{{ $treatment['service_name'] }}</div>
                                                                    <div class="text-gray-300">AFG{{ number_format($treatment['final_price'], 2) }}</div>
                                                                    @if($treatment['note'])
                                                                        <div class="text-gray-400 text-xs">{{ $treatment['note'] }}</div>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Lower Jaw -->
                        <div class="w-full max-w-4xl">
                            <h3 class="text-center text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">{{ __('treatment_plan.lower_jaw') }}</h3>
                            <div class="grid grid-cols-2 gap-8">
                                <!-- Lower Right (Q4) -->
                                <div class="text-center">
                                    <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-3">{{ __('treatment_plan.right_side') }} (Q4)</h4>
                                    <div class="flex justify-center space-x-2">
                                        @for($tooth = 8; $tooth >= 1; $tooth--)
                                            <div class="relative group">
                                                <div class="w-12 h-16 rounded-lg border-2 flex flex-col items-center justify-center cursor-pointer transition-all duration-200
                                                    {{ isset($this->teethTreatments['Q4'][$tooth]) ? 'border-red-500 bg-red-50 dark:bg-red-900 shadow-md' : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 hover:border-gray-400' }}">
                                                    <span class="text-xs font-bold {{ isset($this->teethTreatments['Q4'][$tooth]) ? 'text-red-700 dark:text-red-300' : 'text-gray-600 dark:text-gray-400' }}">{{ $tooth }}</span>
                                                    @if(isset($this->teethTreatments['Q4'][$tooth]))
                                                        <div class="w-2 h-2 bg-red-500 rounded-full mt-1"></div>
                                                    @endif
                                                </div>
                                                
                                                <!-- Tooth Treatment Details -->
                                                @if(isset($this->teethTreatments['Q4'][$tooth]))
                                                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 mt-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-10">
                                                        <div class="bg-gray-900 text-white text-xs rounded-lg p-3 shadow-lg max-w-xs">
                                                            <div class="font-semibold mb-1">Q4-{{ $tooth }} Treatments:</div>
                                                            @foreach($this->teethTreatments['Q4'][$tooth] as $treatment)
                                                                <div class="border-b border-gray-700 pb-1 mb-1 last:border-b-0 last:pb-0 last:mb-0">
                                                                    <div class="font-medium">{{ $treatment['service_name'] }}</div>
                                                                    <div class="text-gray-300">AFG{{ number_format($treatment['final_price'], 2) }}</div>
                                                                    @if($treatment['note'])
                                                                        <div class="text-gray-400 text-xs">{{ $treatment['note'] }}</div>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                                
                                <!-- Lower Left (Q3) -->
                                <div class="text-center">
                                    <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-3">Left Side (Q3)</h4>
                                    <div class="flex justify-center space-x-2">
                                        @for($tooth = 1; $tooth <= 8; $tooth++)
                                            <div class="relative group">
                                                <div class="w-12 h-16 rounded-lg border-2 flex flex-col items-center justify-center cursor-pointer transition-all duration-200
                                                    {{ isset($this->teethTreatments['Q3'][$tooth]) ? 'border-red-500 bg-red-50 dark:bg-red-900 shadow-md' : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 hover:border-gray-400' }}">
                                                    <span class="text-xs font-bold {{ isset($this->teethTreatments['Q3'][$tooth]) ? 'text-red-700 dark:text-red-300' : 'text-gray-600 dark:text-gray-400' }}">{{ $tooth }}</span>
                                                    @if(isset($this->teethTreatments['Q3'][$tooth]))
                                                        <div class="w-2 h-2 bg-red-500 rounded-full mt-1"></div>
                                                    @endif
                                                </div>
                                                
                                                <!-- Tooth Treatment Details -->
                                                @if(isset($this->teethTreatments['Q3'][$tooth]))
                                                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 mt-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-10">
                                                        <div class="bg-gray-900 text-white text-xs rounded-lg p-3 shadow-lg max-w-xs">
                                                            <div class="font-semibold mb-1">Q3-{{ $tooth }} Treatments:</div>
                                                            @foreach($this->teethTreatments['Q3'][$tooth] as $treatment)
                                                                <div class="border-b border-gray-700 pb-1 mb-1 last:border-b-0 last:pb-0 last:mb-0">
                                                                    <div class="font-medium">{{ $treatment['service_name'] }}</div>
                                                                    <div class="text-gray-300">AFG{{ number_format($treatment['final_price'], 2) }}</div>
                                                                    @if($treatment['note'])
                                                                        <div class="text-gray-400 text-xs">{{ $treatment['note'] }}</div>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6">
                        <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">{{ __('treatment_plan.legend') }}:</h3>
                        <div class="flex flex-wrap gap-4 text-sm">
                            <div class="flex items-center">
                                <div class="w-4 h-4 border-2 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">{{ __('treatment_plan.no_treatment_needed') }}</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 border-2 border-red-500 bg-red-50 dark:bg-red-900 rounded mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">{{ __('treatment_plan.treatment_required') }}</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">{{ __('treatment_plan.hover_for_details') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Treatment Summary -->
            @if(!empty($this->teethTreatments))
                <div class="mt-6 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <div class="p-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-6">{{ __('treatment_plan.treatment_summary') }}</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            @foreach(['Q1' => 'Upper Right', 'Q2' => 'Upper Left', 'Q4' => 'Lower Right', 'Q3' => 'Lower Left'] as $quadrant => $quadrantName)
                                @if(isset($this->teethTreatments[$quadrant]))
                                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                        <h3 class="font-medium text-gray-900 dark:text-gray-100 mb-3">{{ $quadrantName }} ({{ $quadrant }})</h3>
                                        <div class="space-y-2">
                                            @foreach($this->teethTreatments[$quadrant] as $tooth => $treatments)
                                                <div class="text-sm">
                                                    <div class="font-medium text-gray-700 dark:text-gray-300">Tooth {{ $tooth }}:</div>
                                                    @foreach($treatments as $treatment)
                                                        <div class="text-gray-600 dark:text-gray-400 ml-2">
                                                            • {{ $treatment['service_name'] }}
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <!-- External Services Section -->
                        @if(!empty($this->externalServices))
                            <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6">
                                <h3 class="font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('treatment_plan.external_services') }}</h3>
                                <div class="space-y-3">
                                    @foreach($this->externalServices as $service)
                                        <div class="p-3 border border-gray-200 dark:border-gray-700 rounded-lg">
                                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $service['service_name'] }}</div>
                                            @if(!empty($service['note']))
                                                <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $service['note'] }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        @else
            <!-- No Treatment Plan Selected -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 text-center">
                <div class="text-gray-500 dark:text-gray-400">
                    <svg class="mx-auto h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">No Treatment Plan Available</h3>
                    <p>This patient doesn't have any treatment plans yet.</p>
                </div>
            </div>
        @endif
</div>