<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">{{ __('patient.tabs.Appointment') }}</h3>
        <button wire:click="openModal" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white rounded-lg text-sm font-medium">
            {{ __('appointment.schedule_appointment') }}
        </button>
    </div>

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

    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 space-y-4 lg:space-y-0">
        <div class="flex items-center space-x-4">
            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('appointment.filter_by_date') }}</label>
            @if($calendar_type === 'shamsi')
                <input type="text" id="filter-shamsi-date" wire:model.live="filterDate" 
                       class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                       placeholder="انتخاب تاریخ فیلتر / Select Filter Date">
            @else
                <input type="date" wire:model.live="filterDate"
                       class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
            @endif
        </div>
        <div class="flex items-center space-x-4">
            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('appointment.filter_by_status') }}</label>
            <select wire:model.live="filterStatus" 
                    class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                <option value="all">{{ __('appointment.all') }}</option>
                <option value="scheduled">{{ __('appointment.scheduled') }}</option>
                <option value="completed">{{ __('appointment.completed') }}</option>
                <option value="cancelled">{{ __('appointment.cancelled') }}</option>
            </select>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
        <ul class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($appointments as $appointment)
                <li class="px-6 py-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between space-y-4 lg:space-y-0">
                        <div>
                            <p class="text-base font-medium text-gray-900 dark:text-white">
                                {{ __('appointment.with_doctor') }} {{ $appointment->dentist->name }}
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                @if($calendar_type === 'shamsi')
                                    {{ \App\Services\ShamsiDateConverter::toShamsi($appointment->appointment_date->format('Y-m-d')) }} {{ __('appointment.at') }} 
                                @else
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F j, Y') }} {{ __('appointment.at') }} 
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
                            @if($appointment->status === 'scheduled')
                                <button wire:click="updateStatus({{ $appointment->id }}, 'completed')"
                                        class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 transition-colors duration-200">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                                <button wire:click="updateStatus({{ $appointment->id }}, 'cancelled')"
                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors duration-200">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-6 py-6 text-center text-gray-500 dark:text-gray-400 text-sm">
                    {{ __('appointment.no_appointments') }}
                </li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $appointments->links() }}
    </div>

    <!-- Appointment Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form wire:submit.prevent="createAppointment">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-200">{{ __('patient.schedule_new_appointment') }}</h3>
                            </div>
                            
                            <div class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!-- Date -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('appointment.appointment_date') }}</label>
                                        @if($calendar_type === 'shamsi')
                                            <input type="text" id="shamsi-date-input" wire:model.live="appointmentDate" 
                                                   class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="{{ $current_shamsi_date }}">
                                        @else
                                            <input type="date" wire:model="appointmentDate"
                                                   class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                        @endif
                                        @error('appointmentDate') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Time -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('appointment.appointment_time') }}</label>
                                        <input type="time" wire:model="appointmentTime"
                                               class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                        @error('appointmentTime') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!-- Doctor -->
                                    <div x-data="{ open: @entangle('showDentistDropdown') }" @click.away="open = false" class="relative">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('appointment.dentist') }}</label>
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

                                    <!-- Status -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('appointment.status') }}</label>
                                        <select wire:model="status"
                                                class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            <option value="scheduled">{{ __('appointment.scheduled') }}</option>
                                            <option value="completed">{{ __('appointment.completed') }}</option>
                                            <option value="cancelled">{{ __('appointment.cancelled') }}</option>
                                        </select>
                                        @error('status') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit"
                                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                                {{ __('appointment.submit') }}
                            </button>
                            <button type="button" wire:click="closeModal"
                                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white dark:bg-gray-700 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                {{ __('appointment.cancel') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if($calendar_type === 'shamsi')
        <!-- Shamsi Calendar Styles and Scripts -->
        <link type="text/css" rel="stylesheet" href="{{ asset('shamsi_calender/css/persianDatepicker-default.css') }}" />
        
        <!-- Load scripts directly -->
        <script type="text/javascript" src="{{ asset('shamsi_calender/js/jquery-1.10.1.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('shamsi_calender/js/persianDatepicker.min.js') }}"></script>
        
        <script type="text/javascript">
            // Store jQuery reference to avoid conflicts
            var shamsiJQuery = jQuery.noConflict(true);
            
            function initializeShamsiDatePickers() {
                console.log('Initializing Shamsi date pickers...');
                
                var input = shamsiJQuery("#shamsi-date-input");
                var filterInput = shamsiJQuery("#filter-shamsi-date");
                
                // Also check for modal date pickers
                var medicalHistoryInput = shamsiJQuery("#medical-history-shamsi-date");
                var followUpInput = shamsiJQuery("#followup-shamsi-date");
                var prescriptionInput = shamsiJQuery("#prescription-shamsi-date");
                var xraysFilesInput = shamsiJQuery("#xrays-files-shamsi-date");
                
                console.log('Found input elements:', input.length, filterInput.length);
                console.log('Found modal elements:', medicalHistoryInput.length, followUpInput.length, prescriptionInput.length, xraysFilesInput.length);
                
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
                            selectedDate: null,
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
                            onSelect: function () { 
                                setTimeout(function() {
                                    var inputElement = document.getElementById('shamsi-date-input');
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
                                                console.error('Error dispatching DOM events:', error);
                                            }
                                        }
                                    }
                                }, 100);
                            }
                        });
                        console.log('Persian datepicker initialized for main input');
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
                        console.log('Persian datepicker initialized for filter input');
                    } catch (error) {
                        console.error('Error initializing filter Persian datepicker:', error);
                    }
                }
                
                // Initialize modal date pickers
                var modalInputs = [
                    { input: medicalHistoryInput, id: 'medical-history-shamsi-date', name: 'medical history' },
                    { input: followUpInput, id: 'followup-shamsi-date', name: 'follow-up' },
                    { input: prescriptionInput, id: 'prescription-shamsi-date', name: 'prescription' },
                    { input: xraysFilesInput, id: 'xrays-files-shamsi-date', name: 'x-rays/files' }
                ];
                
                modalInputs.forEach(function(item) {
                    if (item.input.length && !item.input.hasClass('shamsi-initialized')) {
                        console.log('Initializing Persian datepicker for', item.name, 'modal...');
                        
                        try {
                            item.input.addClass('shamsi-initialized').persianDatepicker({
                                months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                                dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                                shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                                showGregorianDate: false,
                                persianNumbers: true,
                                formatDate: "YYYY/MM/DD",
                                selectedBefore: false,
                                selectedDate: null,
                                prevArrow: '◄',
                                nextArrow: '►',
                                theme: 'default',
                                alwaysShow: false,
                                cellWidth: 30,
                                cellHeight: 25,
                                fontSize: 13,
                                isRTL: false,
                                autoClose: true,
                                modalMode: true,
                                onSelect: function () { 
                                    setTimeout(function() {
                                        var inputElement = document.getElementById(item.id);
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
                                                    console.error('Error dispatching DOM events for ' + item.name + ':', error);
                                                }
                                            }
                                        }
                                    }, 100);
                                }
                            });
                            console.log('Persian datepicker initialized for', item.name, 'modal');
                            
                            // Add click event listener for debugging and manual triggering
                            item.input.on('click focus', function(e) {
                                console.log('🖱️ Click detected on', item.name, 'date input');
                                console.log('Calendar container exists:', shamsiJQuery('.datepicker').length);
                                
                                // Manual trigger if calendar doesn't exist
                                if (shamsiJQuery('.datepicker').length === 0) {
                                    console.log('🔧 Manually triggering Persian datepicker for', item.name);
                                    try {
                                        // Force trigger the datepicker
                                        item.input.persianDatepicker('show');
                                    } catch (error) {
                                        console.log('Manual trigger failed, trying alternative method');
                                        // Alternative: reinitialize
                                        item.input.removeClass('shamsi-initialized');
                                        setTimeout(function() {
                                            initializeShamsiDatePickers();
                                        }, 100);
                                    }
                                }
                            });
                            
                        } catch (error) {
                            console.error('Error initializing Persian datepicker for', item.name, ':', error);
                        }
                    }
                });
            }
            
            shamsiJQuery(document).ready(function($) {
                console.log('Shamsi jQuery loaded, scheduling date picker initialization...');
                
                // Initial load
                setTimeout(initializeShamsiDatePickers, 500);
                
                // Re-initialize when modal opens or DOM changes
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(initializeShamsiDatePickers, 1000);
                });
                
                // Listen for Livewire updates
                document.addEventListener('livewire:navigated', function () {
                    setTimeout(initializeShamsiDatePickers, 500);
                });
                
                // Specifically handle modal opening
                var observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.type === 'childList') {
                            mutation.addedNodes.forEach(function(node) {
                                if (node.nodeType === 1 && (node.matches('.fixed.inset-0') || node.querySelector('#shamsi-date-input') || node.querySelector('[id*="shamsi-date"]'))) {
                                    console.log('Modal detected, reinitializing date pickers...');
                                    // Remove existing initialization to force reinit
                                    shamsiJQuery('[id*="shamsi-date"]').removeClass('shamsi-initialized');
                                    setTimeout(initializeShamsiDatePickers, 300);
                                    setTimeout(initializeShamsiDatePickers, 1000); // Double initialization for modals
                                }
                            });
                        }
                    });
                });
                
                observer.observe(document.body, {
                    childList: true,
                    subtree: true
                });
            });
        </script>
    @endif
</div>