<div>
     <style>
    .tooth-btn {
      transition: all 0.2s ease;
    }
    .tooth-btn.selected {
      transform: scale(1.05);
    }
    .quadrant-container {
      border: 2px solid #94a3b8;
      border-radius: 0.5rem;
      padding: 1rem;
      background-color: white;
    }
    .jaw-container {
      border: 3px solid #334155;
      border-radius: 0.75rem;
      padding: 1.5rem;
      background-color: #f1f5f9;
      margin-bottom: 1.5rem;
    }
    .dark .quadrant-container {
        background-color: #1f2937;
        border-color: #4b5563;
    }
    .dark .jaw-container {
        background-color: #374151;
        border-color: #6b7280;
    }
  </style>
   
    <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold text-center mb-2 dark:text-gray-100">{{ __('treatment_plan.teeth_chart') }}</h1>
        <h2 class="text-xl text-center mb-6 text-gray-600 dark:text-gray-400"></h2>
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

        <!-- Add new form fields -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Start Date -->
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.start_date') }}</label>
                    @if($calendar_type === 'shamsi')
                        <input type="text" id="treatment-start-shamsi-date" wire:model="start_date"
                               class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="{{ $current_shamsi_date }}"
                               value="{{ $current_shamsi_date }}">
                    @else
                        <input type="date" wire:model="start_date" id="start_date" 
                               class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @endif
                    @error('start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- End Date -->
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.end_date') }}</label>
                    @if($calendar_type === 'shamsi')
                        <input type="text" id="treatment-end-shamsi-date" wire:model="end_date"
                               class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="انتخاب تاریخ پایان / Select End Date">
                    @else
                        <input type="date" wire:model="end_date" id="end_date" 
                               class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @endif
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
              

                <!-- Patient -->
          {{-- <div>
            <label for="patient_id" class="block text-sm font-medium text-gray-700">Patient</label>
            <select wire:model="patient_id" id="patient_id" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Select Patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                @endforeach
            </select>
            @error('patient_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
          </div> --}}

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
                <label for="treatment_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.treatment_description') }}</label>
                <textarea wire:model="treatment_description" id="treatment_description" rows="3" 
                          class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          placeholder="{{ __('treatment_plan.treatment_description_placeholder') }}"></textarea>
                @error('treatment_description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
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
                            <div>
                                <p class="font-medium dark:text-gray-100">{{ $additionalServices->firstWhere('id', $service['service_id'])->name }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $service['note'] }}</p>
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
                                                <td class="p-2 font-medium border-r border-gray-200 dark:border-gray-600">{{ $service->name }}</td>
                                                @for($tooth = 8; $tooth >= 1; $tooth--)
                                                    <td class="p-1 text-center border-r border-gray-200 dark:border-gray-600">
                                                        <input type="checkbox" 
                                                               wire:click="toggleTreatment('Q1', {{ $tooth }}, {{ $service->id }})"
                                                               @if(isset($treatmentGrid['Q1'][$tooth][$service->id]) && $treatmentGrid['Q1'][$tooth][$service->id]) checked @endif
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
                                                <td class="p-2 font-medium border-r border-gray-200 dark:border-gray-600">{{ $service->name }}</td>
                                                @for($tooth = 1; $tooth <= 8; $tooth++)
                                                    <td class="p-1 text-center border-r border-gray-200 dark:border-gray-600">
                                                        <input type="checkbox" 
                                                               wire:click="toggleTreatment('Q2', {{ $tooth }}, {{ $service->id }})"
                                                               @if(isset($treatmentGrid['Q2'][$tooth][$service->id]) && $treatmentGrid['Q2'][$tooth][$service->id]) checked @endif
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
                                                <td class="p-2 font-medium border-r border-gray-200 dark:border-gray-600">{{ $service->name }}</td>
                                                @for($tooth = 8; $tooth >= 1; $tooth--)
                                                    <td class="p-1 text-center border-r border-gray-200 dark:border-gray-600">
                                                        <input type="checkbox" 
                                                               wire:click="toggleTreatment('Q4', {{ $tooth }}, {{ $service->id }})"
                                                               @if(isset($treatmentGrid['Q4'][$tooth][$service->id]) && $treatmentGrid['Q4'][$tooth][$service->id]) checked @endif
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
                                                <td class="p-2 font-medium border-r border-gray-200 dark:border-gray-600">{{ $service->name }}</td>
                                                @for($tooth = 1; $tooth <= 8; $tooth++)
                                                    <td class="p-1 text-center border-r border-gray-200 dark:border-gray-600">
                                                        <input type="checkbox" 
                                                               wire:click="toggleTreatment('Q3', {{ $tooth }}, {{ $service->id }})"
                                                               @if(isset($treatmentGrid['Q3'][$tooth][$service->id]) && $treatmentGrid['Q3'][$tooth][$service->id]) checked @endif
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
                <button wire:click="SaveTreatement" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-md">
                    {{ __('treatment_plan.save_treatment') }}
                </button>
            </div>
        </div>
      </div>
    
      {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
          const selectedTeeth = [];
          const toothButtons = document.querySelectorAll('.tooth-btn');
          
          toothButtons.forEach(button => {
            button.addEventListener('click', function() {
              const quadrant = this.dataset.quadrant;
              const tooth = this.dataset.tooth;
              const toothId = `${quadrant}-${tooth}`;
              
              // Toggle selection
              const index = selectedTeeth.indexOf(toothId);
              if (index === -1) {
                selectedTeeth.push(toothId);
                this.classList.add('bg-blue-500', 'text-white', 'border-blue-700', 'selected');
                this.classList.remove('bg-gray-200', 'border-gray-300');
              } else {
                selectedTeeth.splice(index, 1);
                this.classList.remove('bg-blue-500', 'text-white', 'border-blue-700', 'selected');
                this.classList.add('bg-gray-200', 'border-gray-300');
              }
              
              console.log('Selected teeth:', selectedTeeth);
            });
            
            // Add hover effect
            button.addEventListener('mouseenter', function() {
              if (!this.classList.contains('selected')) {
                this.classList.add('bg-gray-300');
                this.classList.remove('bg-gray-200');
              }
            });
            
            button.addEventListener('mouseleave', function() {
              if (!this.classList.contains('selected')) {
                this.classList.remove('bg-gray-300');
                this.classList.add('bg-gray-200');
              }
            });
          });
        });
      </script> --}}


<!-- General Service Modal -->
@if($showGeneralServiceModal)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                        {{ __('treatment_plan.add_service') }}
                    </h3>

                    <div class="mb-4">
                        <label for="servicesid" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.service') }}</label>
                        <select wire:model="servicesid" id="servicesid" 
                                class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">{{ __('treatment_plan.select_service') }}</option>
                            @foreach($additionalServices as $service)
                                <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                        </select>
                        @error('servicesid') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="note" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.notes') }}</label>
                        <textarea wire:model="note" id="note" rows="4" 
                                  class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="{{ __('treatment_plan.service_notes_placeholder') }}"></textarea>
                        @error('note') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button wire:click="saveGeneralService" type="button" 
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                        {{ __('patient.save') }}
                    </button>
                    <button wire:click="closeGeneralServiceModal" type="button" 
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-700 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        {{ __('patient.cancel') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif

@if($calendar_type === 'shamsi')
    <!-- Shamsi Calendar Styles and Scripts -->
    <link type="text/css" rel="stylesheet" href="{{ asset('shamsi_calender/css/persianDatepicker-default.css') }}" />
    
    <script type="text/javascript" src="{{ asset('shamsi_calender/js/jquery-1.10.1.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('shamsi_calender/js/persianDatepicker.min.js') }}"></script>
    
    <script type="text/javascript">
        var shamsiJQuery = jQuery.noConflict(true);
        
        shamsiJQuery(document).ready(function($) {
            setTimeout(function() {
                var startInput = $("#treatment-start-shamsi-date");
                var endInput = $("#treatment-end-shamsi-date");
                
                // Initialize Start Date picker
                if (startInput.length && !startInput.hasClass('shamsi-initialized')) {
                    startInput.addClass('shamsi-initialized').persianDatepicker({
                        months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                        dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                        shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                        showGregorianDate: false,
                        persianNumbers: true,
                        formatDate: "YYYY/MM/DD",
                        selectedBefore: false,
                        selectedDate: "{{ $current_shamsi_date }}",
                        startDate: "{{ $current_shamsi_date }}",
                        endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                        minDate: "{{ $current_shamsi_date }}",
                        theme: 'default',
                        alwaysShow: false,
                        onSelect: function () {
                            setTimeout(function() {
                                var inputElement = document.getElementById('treatment-start-shamsi-date');
                                if (inputElement) {
                                    var selectedDate = inputElement.value;
                                    if (selectedDate && selectedDate.trim() !== '') {
                                        var inputEvent = new Event('input', { bubbles: true, cancelable: true });
                                        inputElement.dispatchEvent(inputEvent);
                                        var changeEvent = new Event('change', { bubbles: true, cancelable: true });
                                        inputElement.dispatchEvent(changeEvent);
                                    }
                                }
                            }, 100);
                        }
                    });
                }
                
                // Initialize End Date picker
                if (endInput.length && !endInput.hasClass('shamsi-initialized')) {
                    endInput.addClass('shamsi-initialized').persianDatepicker({
                        months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                        dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                        shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                        showGregorianDate: false,
                        persianNumbers: true,
                        formatDate: "YYYY/MM/DD",
                        selectedBefore: false,
                        startDate: "{{ $current_shamsi_date }}",
                        endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                        minDate: "{{ $current_shamsi_date }}",
                        theme: 'default',
                        alwaysShow: false,
                        onSelect: function () {
                            setTimeout(function() {
                                var inputElement = document.getElementById('treatment-end-shamsi-date');
                                if (inputElement) {
                                    var selectedDate = inputElement.value;
                                    if (selectedDate && selectedDate.trim() !== '') {
                                        var inputEvent = new Event('input', { bubbles: true, cancelable: true });
                                        inputElement.dispatchEvent(inputEvent);
                                        var changeEvent = new Event('change', { bubbles: true, cancelable: true });
                                        inputElement.dispatchEvent(changeEvent);
                                    }
                                }
                            }, 100);
                        }
                    });
                }
            }, 500);
        });
    </script>
@endif

</div>
