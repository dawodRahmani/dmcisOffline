<div>
    <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold text-center mb-2 dark:text-gray-100">{{ __('treatment_plan.edit_treatment_plan') }}</h1>
        
        <!-- Flash Messages -->
        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 dark:bg-green-800 dark:text-green-100 dark:border-green-600 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 dark:bg-red-800 dark:text-red-100 dark:border-red-600 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Treatment Plan Information -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Start Date -->
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.start_date') }}</label>
                    <input type="date" wire:model="start_date" id="start_date" 
                           class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- End Date -->
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.end_date') }}</label>
                    <input type="date" wire:model="end_date" id="end_date" 
                           class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('end_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Doctor -->
                <div>
                    <x-doctor-search 
                        :selectedDoctorId="$doctor"
                        :selectedDoctorName="$selectedDoctorName ?? ''"
                        placeholder="treatment_plan.search_doctor_placeholder"
                        wireModel="doctorSearch"
                        wireSelectMethod="selectDoctor"
                        showDropdown="showDoctorDropdown"
                        :doctors="$this->searchedDoctors"
                        label="treatment_plan.doctor"
                        :required="true"
                        :error="$errors->first('doctor')"
                        size="md" />
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.status') }}</label>
                    <select wire:model="status" id="status" 
                            class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">{{ __('treatment_plan.select_status') }}</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                    @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Treatment Description -->
            <div class="mt-6">
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.treatment_description') }}</label>
                <textarea wire:model="description" id="description" rows="3" 
                          class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          placeholder="{{ __('treatment_plan.treatment_description_placeholder') }}"></textarea>
                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- General Services Section -->
            <div class="mt-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('treatment_plan.additional_services') }}</h3>
                    <button wire:click="addGeneralService" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        {{ __('treatment_plan.add_service') }}
                    </button>
                </div>

                <!-- List of General Services -->
                <div class="space-y-4">
                    @foreach($generalServices as $index => $service)
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex-1 mr-4">
                                <select wire:model="generalServices.{{ $index }}.service_id" 
                                        class="w-full rounded-md border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-gray-300">
                                    <option value="">{{ __('treatment_plan.select_service') }}</option>
                                    @foreach($additionalServices as $additionalService)
                                        <option value="{{ $additionalService->id }}">{{ $additionalService->name }} ({{ $additionalService->base_price }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex-1 mr-4">
                                <textarea wire:model="generalServices.{{ $index }}.note" rows="1" 
                                          placeholder="{{ __('treatment_plan.notes') }}"
                                          class="w-full rounded-md border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-gray-300"></textarea>
                            </div>
                            <button wire:click="deleteGeneralService({{ $index }})" 
                                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Treatment Grid Chart -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md mb-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('treatment_plan.treatment_chart') }}</h3>
            
            <!-- Grid Container -->
            <div class="overflow-x-auto">
                <div class="space-y-8">
                    <!-- Upper Jaw (Q1 and Q2) -->
                    <div class="border-2 border-gray-300 dark:border-gray-600 rounded-lg p-4">
                        <h4 class="text-center font-semibold mb-4 text-gray-700 dark:text-gray-300">{{ __('treatment_plan.upper_jaw') }}</h4>
                        <div class="grid grid-cols-2 gap-6">
                            <!-- Q1 (Upper Right) -->
                            <div>
                                <h5 class="text-center font-medium mb-2 text-gray-600 dark:text-gray-400">Q1 (R U Q)</h5>
                                <div class="border border-gray-200 dark:border-gray-700 rounded">
                                    <table class="w-full text-xs">
                                        <thead>
                                            <tr class="bg-gray-100 dark:bg-gray-700">
                                                <th class="p-2 text-left border-r border-gray-200 dark:border-gray-600">{{ __('treatment_plan.service') }}</th>
                                                @for($tooth = 8; $tooth >= 1; $tooth--)
                                                    <th class="p-1 text-center border-r border-gray-200 dark:border-gray-600">{{ $tooth }}</th>
                                                @endfor
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($services as $service)
                                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                                <td class="p-2 font-medium border-r border-gray-200 dark:border-gray-600">
                                                    {{ $service->name }}
                                                    <br><small class="text-gray-500">({{ $service->base_price }})</small>
                                                </td>
                                                @for($tooth = 8; $tooth >= 1; $tooth--)
                                                    <td class="p-1 text-center border-r border-gray-200 dark:border-gray-600">
                                                        <input type="checkbox" 
                                                               wire:click="toggleTreatment('Q1', {{ $tooth }}, {{ $service->id }})"
                                                               @if(isset($treatmentGrid['Q1'][$tooth][$service->id]) && $treatmentGrid['Q1'][$tooth][$service->id]['selected']) checked @endif
                                                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                    </td>
                                                @endfor
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- Q2 (Upper Left) -->
                            <div>
                                <h5 class="text-center font-medium mb-2 text-gray-600 dark:text-gray-400">Q2 (L U Q)</h5>
                                <div class="border border-gray-200 dark:border-gray-700 rounded">
                                    <table class="w-full text-xs">
                                        <thead>
                                            <tr class="bg-gray-100 dark:bg-gray-700">
                                                <th class="p-2 text-left border-r border-gray-200 dark:border-gray-600">{{ __('treatment_plan.service') }}</th>
                                                @for($tooth = 1; $tooth <= 8; $tooth++)
                                                    <th class="p-1 text-center border-r border-gray-200 dark:border-gray-600">{{ $tooth }}</th>
                                                @endfor
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($services as $service)
                                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                                <td class="p-2 font-medium border-r border-gray-200 dark:border-gray-600">
                                                    {{ $service->name }}
                                                    <br><small class="text-gray-500">({{ $service->base_price }})</small>
                                                </td>
                                                @for($tooth = 1; $tooth <= 8; $tooth++)
                                                    <td class="p-1 text-center border-r border-gray-200 dark:border-gray-600">
                                                        <input type="checkbox" 
                                                               wire:click="toggleTreatment('Q2', {{ $tooth }}, {{ $service->id }})"
                                                               @if(isset($treatmentGrid['Q2'][$tooth][$service->id]) && $treatmentGrid['Q2'][$tooth][$service->id]['selected']) checked @endif
                                                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                    </td>
                                                @endfor
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lower Jaw (Q4 and Q3) -->
                    <div class="border-2 border-gray-300 dark:border-gray-600 rounded-lg p-4">
                        <h4 class="text-center font-semibold mb-4 text-gray-700 dark:text-gray-300">{{ __('treatment_plan.lower_jaw') }}</h4>
                        <div class="grid grid-cols-2 gap-6">
                            <!-- Q4 (Lower Right) -->
                            <div>
                                <h5 class="text-center font-medium mb-2 text-gray-600 dark:text-gray-400">Q4 (R L Q)</h5>
                                <div class="border border-gray-200 dark:border-gray-700 rounded">
                                    <table class="w-full text-xs">
                                        <thead>
                                            <tr class="bg-gray-100 dark:bg-gray-700">
                                                <th class="p-2 text-left border-r border-gray-200 dark:border-gray-600">{{ __('treatment_plan.service') }}</th>
                                                @for($tooth = 8; $tooth >= 1; $tooth--)
                                                    <th class="p-1 text-center border-r border-gray-200 dark:border-gray-600">{{ $tooth }}</th>
                                                @endfor
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($services as $service)
                                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                                <td class="p-2 font-medium border-r border-gray-200 dark:border-gray-600">
                                                    {{ $service->name }}
                                                    <br><small class="text-gray-500">({{ $service->base_price }})</small>
                                                </td>
                                                @for($tooth = 8; $tooth >= 1; $tooth--)
                                                    <td class="p-1 text-center border-r border-gray-200 dark:border-gray-600">
                                                        <input type="checkbox" 
                                                               wire:click="toggleTreatment('Q4', {{ $tooth }}, {{ $service->id }})"
                                                               @if(isset($treatmentGrid['Q4'][$tooth][$service->id]) && $treatmentGrid['Q4'][$tooth][$service->id]['selected']) checked @endif
                                                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                    </td>
                                                @endfor
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- Q3 (Lower Left) -->
                            <div>
                                <h5 class="text-center font-medium mb-2 text-gray-600 dark:text-gray-400">Q3 (L L Q)</h5>
                                <div class="border border-gray-200 dark:border-gray-700 rounded">
                                    <table class="w-full text-xs">
                                        <thead>
                                            <tr class="bg-gray-100 dark:bg-gray-700">
                                                <th class="p-2 text-left border-r border-gray-200 dark:border-gray-600">{{ __('treatment_plan.service') }}</th>
                                                @for($tooth = 1; $tooth <= 8; $tooth++)
                                                    <th class="p-1 text-center border-r border-gray-200 dark:border-gray-600">{{ $tooth }}</th>
                                                @endfor
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($services as $service)
                                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                                <td class="p-2 font-medium border-r border-gray-200 dark:border-gray-600">
                                                    {{ $service->name }}
                                                    <br><small class="text-gray-500">({{ $service->base_price }})</small>
                                                </td>
                                                @for($tooth = 1; $tooth <= 8; $tooth++)
                                                    <td class="p-1 text-center border-r border-gray-200 dark:border-gray-600">
                                                        <input type="checkbox" 
                                                               wire:click="toggleTreatment('Q3', {{ $tooth }}, {{ $service->id }})"
                                                               @if(isset($treatmentGrid['Q3'][$tooth][$service->id]) && $treatmentGrid['Q3'][$tooth][$service->id]['selected']) checked @endif
                                                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                                    </td>
                                                @endfor
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 text-center">
                <button wire:click="updatePlan" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-md">
                    {{ __('treatment_plan.update_treatment') }}
                </button>
            </div>
        </div>
    </div>
</div>