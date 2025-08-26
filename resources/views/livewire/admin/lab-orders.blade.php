<div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <x-page-header
            title="{{ $lab->name }} {{ __('lab.orders') }}"
            buttonText="{{ __('lab.add_order') }}"
            buttonAction="create"
        />

        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 dark:bg-green-900 dark:border-green-700 dark:text-green-200" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700 hidden sm:table-header-group">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.order_number') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.patient') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.date') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.status') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.total') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($orders as $order)
                        <tr class="block sm:table-row border-b sm:border-none dark:border-gray-700">
                            <td class="px-6 py-4 whitespace-nowrap block sm:table-cell dark:text-gray-200" data-label="{{ __('lab.order_number') }}">{{ $order->order_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap block sm:table-cell dark:text-gray-200" data-label="{{ __('lab.patient') }}">{{ $order->patient->full_name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap block sm:table-cell dark:text-gray-200" data-label="{{ __('lab.date') }}">
                                {{ \App\Services\ShamsiDateConverter::formatForDisplay($order->order_date, $calendar_type) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap block sm:table-cell" data-label="{{ __('lab.status') }}">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $order->status === 'completed' || $order->status === 'delivered' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : ($order->status === 'in_progress' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200') }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap block sm:table-cell dark:text-gray-200" data-label="{{ __('lab.total') }}">AFG{{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium block sm:table-cell" data-label="{{ __('lab.actions') }}">
                                <a href="{{ route('LabOrders.show', [$lab->id, $order->id]) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 mr-3">{{ __('lab.show') }}</a>
                                <button wire:click="edit({{ $order->id }})" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">{{ __('lab.edit') }}</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>

    @if($isModalOpen)
        <div class="fixed inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-5xl sm:w-full max-h-screen overflow-y-auto">
                    <form wire:submit.prevent="save">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-6">
                                {{ $order_id ? __('lab.edit_order') : __('lab.create_order') }}
                            </h3>
                            <div class="space-y-6">
                                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    <h4 class="text-md font-medium text-gray-800 dark:text-gray-200 mb-3">{{ __('lab.patient') }} {{ __('lab.information') }}</h4>
                                    <div class="space-y-3">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('lab.patient') }}</label>
                                            <input type="text" wire:model.live="patientSearch" placeholder="Search Patients..." class="mb-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                            <select wire:model="patient_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                                <option value="">{{ __('lab.select_patient') }}</option>
                                                @foreach($patients as $patient)
                                                    <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('patient_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    <h4 class="text-md font-medium text-gray-800 dark:text-gray-200 mb-3">{{ __('lab.order_information') }}</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('lab.order_date') }}</label>
                                            @if($calendar_type === 'shamsi')
                                                <input type="text" id="lab-order-shamsi-date" wire:model="order_date"
                                                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white"
                                                       placeholder="{{ $current_shamsi_date }}"
                                                       value="{{ $current_shamsi_date }}">
                                            @else
                                                <input type="date" wire:model="order_date" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white" />
                                            @endif
                                            @error('order_date') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('lab.due_date') }}</label>
                                            @if($calendar_type === 'shamsi')
                                                <input type="text" id="lab-due-shamsi-date" wire:model="due_date"
                                                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white"
                                                       placeholder="{{ __('lab.select_due_date') }}">
                                            @else
                                                <input type="date" wire:model="due_date" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white" />
                                            @endif
                                            @error('due_date') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                        @if($order_id)
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('lab.status') }}</label>
                                                <select wire:model="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                                    <option value="pending">{{ __('lab.pending') }}</option>
                                                    <option value="in_progress">{{ __('lab.in_progress') }}</option>
                                                    <option value="completed">{{ __('lab.completed') }}</option>
                                                    <option value="delivered">{{ __('lab.delivered') }}</option>
                                                    <option value="cancelled">{{ __('lab.cancelled') }}</option>
                                                </select>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    <div class="flex items-center justify-between mb-4">
                                        <h4 class="text-md font-medium text-gray-800 dark:text-gray-200">{{ __('lab.items') }}</h4>
                                        <button type="button" wire:click="addItem" class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">+ {{ __('lab.add_item') }}</button>
                                    </div>
                                    <div class="space-y-4">
                                        @foreach($orderItems as $index => $item)
                                            <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4 bg-white dark:bg-gray-800">
                                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                                                    <div class="lg:col-span-2">
                                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('lab.service') }}</label>
                                                        <select wire:model="orderItems.{{ $index }}.lab_service_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                                            <option value="">{{ __('lab.select_service') }}</option>
                                                            @foreach($services as $service)
                                                                <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('lab.teeth') }}</label>
                                                        <input type="text" wire:model.lazy="orderItems.{{ $index }}.tooth_numbers" data-convert-numbers class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹,]+" title="Enter tooth numbers" placeholder="1,2,3" dir="ltr" />
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('lab.qty') }}</label>
                                                        <input type="text" wire:model.lazy="orderItems.{{ $index }}.quantity" data-convert-numbers class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹]+" title="Enter quantity" placeholder="1" dir="ltr" />
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('lab.price') }}</label>
                                                        <input type="text" wire:model.lazy="orderItems.{{ $index }}.unit_price" data-convert-numbers class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹.]+" title="Enter unit price" placeholder="0.00" dir="ltr" />
                                                    </div>
                                                </div>
                                                <div class="mt-3 flex justify-between items-center">
                                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ __('lab.total') }}: <span class="text-green-600 dark:text-green-400">AFG{{ number_format($item['total_price'],2) }}</span></span>
                                                    <button type="button" wire:click="removeItem({{ $index }})" class="inline-flex items-center px-2 py-1 border border-red-300 rounded-md text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 dark:bg-red-800 dark:text-red-200 dark:border-red-600 dark:hover:bg-red-700">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        {{ __('lab.remove') }}
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-300">{{ __('lab.subtotal') }}: <span class="font-medium">AFG{{ number_format($subtotal,2) }}</span></p>
                                            <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ __('lab.total_amount') }}: <span class="text-blue-600 dark:text-blue-400">AFG{{ number_format($total_amount,2) }}</span></p>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('lab.notes_label') }}</label>
                                    <textarea wire:model="notes" rows="4" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white" placeholder="{{ __('lab.notes') }}..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">
                                {{ $order_id ? __('lab.update') : __('lab.create') }}
                            </button>
                            <button type="button" wire:click="$set('isModalOpen', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500 dark:border-gray-500">
                                {{ __('lab.cancel') }}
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
        
        <script type="text/javascript" src="{{ asset('shamsi_calender/js/jquery-1.10.1.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('shamsi_calender/js/persianDatepicker.min.js') }}"></script>
        
        <script type="text/javascript">
            // Store jQuery reference to avoid conflicts
            var shamsiJQuery = jQuery.noConflict(true);
            
            function initializeShamsiDatePickers() {
                shamsiJQuery(document).ready(function($) {
                    console.log('Initializing Shamsi date pickers...');
                    
                    setTimeout(function() {
                        var orderDateInput = $("#lab-order-shamsi-date");
                        var dueDateInput = $("#lab-due-shamsi-date");
                        console.log('Found input elements:', orderDateInput.length, dueDateInput.length);
                        
                        // Initialize Order Date Picker
                        if (orderDateInput.length && !orderDateInput.hasClass('shamsi-initialized')) {
                            console.log('Initializing Persian datepicker for order date...');
                            
                            try {
                                orderDateInput.addClass('shamsi-initialized').persianDatepicker({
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
                                    console.log('Order date shamsi calendar shown');
                                },
                                onHide: function () { 
                                    console.log('Order date shamsi calendar hidden');
                                },
                                onSelect: function () { 
                                    console.log('Order date onSelect called');
                                    
                                    // Use a timeout to let the datepicker update the input field first
                                    setTimeout(function() {
                                        var inputElement = document.getElementById('lab-order-shamsi-date');
                                        if (inputElement) {
                                            var selectedDate = inputElement.value;
                                            console.log('Order date from input field:', selectedDate);
                                            
                                            if (selectedDate && selectedDate.trim() !== '') {
                                                console.log('Processing selected order date:', selectedDate);
                                                
                                                // Trigger DOM events to make wire:model work
                                                try {
                                                    console.log('Triggering DOM events for order date wire:model');
                                                    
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
                                                    
                                                    console.log('Order date DOM events dispatched successfully');
                                                } catch (error) {
                                                    console.error('Error dispatching order date events:', error);
                                                }
                                            }
                                        }
                                    }, 100);
                                }
                            });
                            console.log('Order date Persian datepicker initialized successfully');
                        } catch (error) {
                            console.error('Error initializing order date Persian datepicker:', error);
                        }
                    }

                    // Initialize Due Date Picker
                    if (dueDateInput.length && !dueDateInput.hasClass('shamsi-initialized')) {
                        console.log('Initializing Persian datepicker for due date...');
                        
                        try {
                            dueDateInput.addClass('shamsi-initialized').persianDatepicker({
                                months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                                dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                                shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                                showGregorianDate: false,
                                persianNumbers: true,
                                formatDate: "YYYY/MM/DD",
                                selectedBefore: false,
                                startDate: "{{ $current_shamsi_date }}",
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
                                onShow: function () { 
                                    console.log('Due date shamsi calendar shown');
                                },
                                onHide: function () { 
                                    console.log('Due date shamsi calendar hidden');
                                },
                                onSelect: function () { 
                                    console.log('Due date onSelect called');
                                    
                                    // Use a timeout to let the datepicker update the input field first
                                    setTimeout(function() {
                                        var inputElement = document.getElementById('lab-due-shamsi-date');
                                        if (inputElement) {
                                            var selectedDate = inputElement.value;
                                            console.log('Due date from input field:', selectedDate);
                                            
                                            if (selectedDate && selectedDate.trim() !== '') {
                                                console.log('Processing selected due date:', selectedDate);
                                                
                                                // Trigger DOM events to make wire:model work
                                                try {
                                                    console.log('Triggering DOM events for due date wire:model');
                                                    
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
                                                    
                                                    console.log('Due date DOM events dispatched successfully');
                                                } catch (error) {
                                                    console.error('Error dispatching due date events:', error);
                                                }
                                            }
                                        }
                                    }, 100);
                                }
                            });
                            console.log('Due date Persian datepicker initialized successfully');
                        } catch (error) {
                            console.error('Error initializing due date Persian datepicker:', error);
                        }
                    }
                }, 500);
                });
            }
            
            // Initialize on page load
            initializeShamsiDatePickers();
            
            // Re-initialize when Livewire updates the DOM (modal opens/closes)
            document.addEventListener('livewire:navigated', function() {
                console.log('Livewire navigated, reinitializing date pickers...');
                setTimeout(initializeShamsiDatePickers, 100);
            });
            
            // For Livewire v3 - listen for DOM updates
            document.addEventListener('livewire:update', function() {
                console.log('Livewire updated, reinitializing date pickers...');
                setTimeout(initializeShamsiDatePickers, 100);
            });
            
            // Alternative approach - use MutationObserver to detect when modal opens
            var observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'childList') {
                        var orderDateInput = document.getElementById('lab-order-shamsi-date');
                        var dueDateInput = document.getElementById('lab-due-shamsi-date');
                        
                        if ((orderDateInput || dueDateInput) && !orderDateInput.hasClass('shamsi-initialized')) {
                            console.log('Modal detected via MutationObserver, reinitializing...');
                            setTimeout(initializeShamsiDatePickers, 200);
                        }
                    }
                });
            });
            
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
            
            // Additional fallback - check periodically for modal inputs
            var checkInterval = setInterval(function() {
                var orderDateInput = document.getElementById('lab-order-shamsi-date');
                var dueDateInput = document.getElementById('lab-due-shamsi-date');
                
                if (orderDateInput && !orderDateInput.classList.contains('shamsi-initialized')) {
                    console.log('Found uninitialzed inputs via interval check, initializing...');
                    initializeShamsiDatePickers();
                    clearInterval(checkInterval);
                }
            }, 1000);
        </script>
    @endif
</div>
