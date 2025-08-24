<div class="max-w-7xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-6">

    <!-- Appointment Form -->
    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">{{ __('appointment.schedule_appointment') }}</h2>

    @if (session()->has('message'))
        <div class="p-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-lg">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-4 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="relative">
        <!-- Loading overlay -->
        <div wire:loading wire:target="createAppointment" class="absolute inset-0 bg-gray-50 dark:bg-gray-800 bg-opacity-75 z-10 flex items-center justify-center rounded-xl">
            <div class="flex flex-col items-center space-y-3">
                <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="text-blue-600 dark:text-blue-400 font-medium">Creating appointment...</p>
            </div>
        </div>
        
        <form wire:submit.prevent="createAppointment" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Date -->
            <div>
                <label class="block text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('appointment.appointment_date') }}</label>
                @if($calendar_type === 'shamsi')
                    <input type="text" id="shamsi-date-input" wire:model.live="appointmentDate" 
                           class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg"
                           placeholder="{{ $current_shamsi_date }}"
                           value="{{ $current_shamsi_date }}">

                           @else
                    <input type="date" wire:model="appointmentDate"
                           class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                @endif
                @error('appointmentDate') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
            </div>

            <!-- Time -->
            <div>
                <label class="block text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('appointment.appointment_time') }}</label>
                <input type="time" wire:model="appointmentTime"
                       class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                @error('appointmentTime') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Patient -->
            <div x-data="{ open: @entangle('showPatientDropdown') }" @click.away="open = false" class="relative">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ __('appointment.patient') }}</label>
                <input type="text" wire:model.live.debounce.300ms="patientSearch" @focus="open = true" 
                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <div x-show="open" class="absolute z-10 w-full mt-1 bg-white dark:bg-gray-700 rounded-md shadow-lg">
                    <ul class="max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm">
                        @forelse($patients as $patient)
                            <li wire:click="selectPatient({{ $patient->id }}, '{{ addslashes($patient->full_name) }}')" 
                                class="text-gray-900 dark:text-white cursor-pointer select-none relative py-2 pl-3 pr-3 hover:bg-blue-500 hover:text-white break-words">
                                <span class="block truncate">{{ $patient->full_name }}</span>
                            </li>
                        @empty
                            <li class="text-gray-500 cursor-default select-none relative py-2 pl-3 pr-3">{{ __('appointment.no_patients_found') }}</li>
                        @endforelse
                    </ul>
                </div>
                @error('patientId') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <!-- Dentist -->
            <div x-data="{ open: @entangle('showDentistDropdown') }" @click.away="open = false" class="relative">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ __('appointment.dentist') }}</label>
                <input type="text" wire:model.live.debounce.300ms="dentistSearch" @focus="open = true"
                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <div x-show="open" class="absolute z-10 w-full mt-1 bg-white dark:bg-gray-700 rounded-md shadow-lg">
                    <ul class="max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm">
                        @forelse($dentists as $dentist)
                            <li wire:click="selectDentist({{ $dentist->id }}, '{{ addslashes($dentist->name) }}')" 
                                class="text-gray-900 dark:text-white cursor-pointer select-none relative py-2 pl-3 pr-3 hover:bg-blue-500 hover:text-white break-words">
                                <span class="block truncate">{{ $dentist->name }}</span>
                            </li>
                        @empty
                            <li class="text-gray-500 cursor-default select-none relative py-2 pl-3 pr-3">{{ __('appointment.no_dentists_found') }}</li>
                        @endforelse
                    </ul>
                </div>
                @error('dentistId') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Status -->
            <div>
                <label class="block text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('appointment.status') }}</label>
                <select wire:model="status"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                    <option value="scheduled">{{ __('appointment.scheduled') }}</option>
                    <option value="completed">{{ __('appointment.completed') }}</option>
                    <option value="cancelled">{{ __('appointment.cancelled') }}</option>
                </select>
                @error('status') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" 
                    class="relative px-6 py-3 bg-blue-600 text-white text-lg font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    wire:loading.attr="disabled">
                
                <!-- Loading spinner -->
                <div wire:loading wire:target="createAppointment" class="absolute inset-0 flex items-center justify-center">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
                
                <!-- Button text -->
                <span wire:loading.remove wire:target="createAppointment">{{ __('appointment.submit') }}</span>
                <span wire:loading wire:target="createAppointment" class="opacity-0">{{ __('appointment.submit') }}</span>
            </button>
        </div>
    </form>
    </div>

    <!-- Appointments List -->
    <div class="mt-12">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 space-y-4 lg:space-y-0">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ __('appointment.appointments') }}</h3>
            <div class="flex items-center space-x-4">
                <label class="text-lg font-medium text-gray-700 dark:text-gray-300">{{ __('appointment.filter_by_date') }}</label>
                @if($calendar_type === 'shamsi')
                    <input type="text" id="filter-shamsi-date" wire:model.live="filterDate" 
                           class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg"
                           placeholder="انتخاب تاریخ فیلتر / Select Filter Date">
                @else
                    <input type="date" wire:model.live="filterDate"
                           class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                @endif
            </div>
            <div class="flex items-center space-x-4">
                <label class="text-lg font-medium text-gray-700 dark:text-gray-300">{{ __('appointment.filter_by_status') }}</label>
                <select wire:model.live="filterStatus" 
                        class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                    <option value="all">{{ __('appointment.all') }}</option>
                    <option value="scheduled">{{ __('appointment.scheduled') }}</option>
                    <option value="completed">{{ __('appointment.completed') }}</option>
                    <option value="cancelled">{{ __('appointment.cancelled') }}</option>
                </select>
            </div>
        </div>
        
        <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg relative">
            <!-- Loading overlay for appointments list -->
            <div wire:loading wire:target="updatedFilterStatus,updatedFilterDate" class="absolute inset-0 bg-white dark:bg-gray-800 bg-opacity-75 z-10 flex items-center justify-center">
                <div class="flex flex-col items-center space-y-2">
                    <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="text-blue-600 dark:text-blue-400 text-sm">Filtering appointments...</p>
                </div>
            </div>
            
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($appointments as $appointment)
                    <li class="px-6 py-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between space-y-4 lg:space-y-0">
                            <div>
                                <p class="text-lg font-medium text-gray-900 dark:text-white">
                                    {{ $appointment->patient->full_name }} {{ __('appointment.with_doctor') }} {{ $appointment->dentist->name }}
                                </p>
                                <p class="text-base text-gray-500 dark:text-gray-400 mt-1">
                                    @if($calendar_type === 'shamsi')
                                        {{ \App\Services\ShamsiDateConverter::toShamsi($appointment->appointment_date->format('Y-m-d')) }} at 
                                    @else
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F j, Y') }} at 
                                    @endif
                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                                </p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                    @if($appointment->status === 'scheduled') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                    @elseif($appointment->status === 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                    @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 @endif">
                                    {{ __('appointment.' . $appointment->status) }}
                                </span>
                                <button wire:click="updateStatus({{ $appointment->id }}, 'completed')"
                                        class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 transition-colors duration-200"
                                        @if($appointment->status === 'completed') disabled @endif>
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                                <button wire:click="updateStatus({{ $appointment->id }}, 'cancelled')"
                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors duration-200"
                                        @if($appointment->status === 'cancelled') disabled @endif>
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="px-6 py-6 text-center text-gray-500 dark:text-gray-400 text-lg">
                        {{ __('appointment.no_appointments') }}
                    </li>
                @endforelse
            </ul>
        </div>
        
        <!-- Pagination Links -->
        <div class="mt-6">
            {{ $appointments->links() }}
        </div>
    </div>

    @if($calendar_type === 'shamsi')
        <!-- Shamsi Calendar Styles and Scripts -->
        <link type="text/css" rel="stylesheet" href="{{ asset('shamsi_calender/css/persianDatepicker-default.css') }}" />
        
        <!-- Load scripts directly -->
        <script type="text/javascript" src="{{ asset('shamsi_calender/js/jquery-1.10.1.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('shamsi_calender/js/persianDatepicker.min.js') }}"></script>
        
        <script type="text/javascript">
            // Store jQuery reference to avoid conflicts
            var shamsiJQuery = jQuery.noConflict(true);
            
            shamsiJQuery(document).ready(function($) {
                console.log('Shamsi jQuery loaded, initializing date picker...');
                
                // Wait a bit for DOM to be fully ready
                setTimeout(function() {
                    var input = $("#shamsi-date-input");
                    var filterInput = $("#filter-shamsi-date");
                    console.log('Found input elements:', input.length, filterInput.length);
                    
                    // Initialize main date input
                    if (input.length && !input.hasClass('shamsi-initialized')) {
                        console.log('Initializing Persian datepicker for main input...');
                        
                        try {
                            input.addClass('shamsi-initialized').persianDatepicker({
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
                                prevArrow: '◄',
                                nextArrow: '►',
                                theme: 'default',
                                alwaysShow: false,
                                selectableYears: [{{ $current_shamsi_year }}, {{ $current_shamsi_year + 1 }}, {{ $current_shamsi_year + 2 }}, {{ $current_shamsi_year + 3 }}, {{ $current_shamsi_year + 4 }}],
                                selectableMonths: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
                                cellWidth: 25,
                                cellHeight: 20,
                                fontSize: 13,
                                isRTL: false,
                                calendarPosition: {
                                    x: 0,
                                    y: 0,
                                },
                                onShow: function () { 
                                    console.log('Shamsi calendar shown');
                                },
                                onHide: function () { 
                                    console.log('Shamsi calendar hidden');
                                },
                                onSelect: function () { 
                                    console.log('onSelect called');
                                    console.log('Arguments received:', arguments);
                                    console.log('This context:', this);
                                    
                                    // Use a timeout to let the datepicker update the input field first
                                    setTimeout(function() {
                                        var inputElement = document.getElementById('shamsi-date-input');
                                        if (inputElement) {
                                            var selectedDate = inputElement.value;
                                            console.log('Date from input field:', selectedDate);
                                            
                                            if (selectedDate && selectedDate.trim() !== '') {
                                                console.log('Processing selected date:', selectedDate);
                                                
                                                // Trigger DOM events to make wire:model.live work
                                                try {
                                                    console.log('Triggering DOM events for wire:model.live');
                                                    
                                                    // Create and dispatch input event
                                                    var inputEvent = new Event('input', { 
                                                        bubbles: true, 
                                                        cancelable: true 
                                                    });
                                                    inputElement.dispatchEvent(inputEvent);
                                                    
                                                    // Create and dispatch change event  
                                                    var changeEvent = new Event('change', { 
                                                        bubbles: true, 
                                                        cancelable: true 
                                                    });
                                                    inputElement.dispatchEvent(changeEvent);
                                                    
                                                    console.log('DOM events dispatched successfully');
                                                    
                                                } catch (error) {
                                                    console.error('Error dispatching DOM events:', error);
                                                }
                                            } else {
                                                console.log('No valid date found in input field');
                                            }
                                        } else {
                                            console.log('Input element not found');
                                        }
                                    }, 100); // Wait 100ms for datepicker to update the field
                                },
                                onRender: function () {
                                    console.log('Shamsi calendar rendered');
                                }
                            });
                            
                            // wire:model.live should handle input changes automatically
                            console.log('Relying on wire:model.live for automatic updates');
                            
                            console.log('Shamsi date picker initialized successfully');
                            
                        } catch (error) {
                            console.error('Error initializing Persian datepicker:', error);
                        }
                    }
                    
                    // Initialize filter date input
                    if (filterInput.length && !filterInput.hasClass('shamsi-initialized')) {
                        console.log('Initializing Persian datepicker for filter input...');
                        
                        try {
                            filterInput.addClass('shamsi-initialized').persianDatepicker({
                                months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                                dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                                shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                                showGregorianDate: false,
                                persianNumbers: true,
                                formatDate: "YYYY/MM/DD",
                                selectedBefore: false,
                                startDate: "{{ $current_shamsi_year }}/01/01",
                                endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                                prevArrow: '◄',
                                nextArrow: '►',
                                theme: 'default',
                                alwaysShow: false,
                                selectableYears: [{{ $current_shamsi_year }}, {{ $current_shamsi_year + 1 }}, {{ $current_shamsi_year + 2 }}, {{ $current_shamsi_year + 3 }}, {{ $current_shamsi_year + 4 }}],
                                selectableMonths: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
                                cellWidth: 25,
                                cellHeight: 20,
                                fontSize: 13,
                                isRTL: false,
                                calendarPosition: {
                                    x: 0,
                                    y: 0,
                                },
                                onSelect: function () { 
                                    setTimeout(function() {
                                        var inputElement = document.getElementById('filter-shamsi-date');
                                        if (inputElement) {
                                            var selectedDate = inputElement.value;
                                            if (selectedDate && selectedDate.trim() !== '') {
                                                try {
                                                    var inputEvent = new Event('input', { 
                                                        bubbles: true, 
                                                        cancelable: true 
                                                    });
                                                    inputElement.dispatchEvent(inputEvent);
                                                    
                                                    var changeEvent = new Event('change', { 
                                                        bubbles: true, 
                                                        cancelable: true 
                                                    });
                                                    inputElement.dispatchEvent(changeEvent);
                                                } catch (error) {
                                                    console.error('Error dispatching DOM events for filter:', error);
                                                }
                                            }
                                        }
                                    }, 100);
                                }
                            });
                            
                            console.log('Filter shamsi date picker initialized successfully');
                            
                        } catch (error) {
                            console.error('Error initializing filter Persian datepicker:', error);
                        }
                    }
                }, 500);
            });
        </script>
    @endif
</div>




        
