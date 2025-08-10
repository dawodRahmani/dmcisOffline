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
                                <a href="{{ route('LabOrders.edit', [$lab->id, $order->id]) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">{{ __('lab.edit') }}</a>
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
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                    <form wire:submit.prevent="save">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('lab.create_order') }}</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.patient') }}</label>
                                    <input type="text" wire:model.live="patientSearch" placeholder="Search Patients..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    <select wire:model="patient_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        <option value="">{{ __('lab.select_patient') }}</option>
                                        @foreach($patients as $patient)
                                            <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('patient_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div class="flex space-x-4">
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.order_date') }}</label>
                                        @if($calendar_type === 'shamsi')
                                            <input type="text" id="lab-order-shamsi-date" wire:model="order_date"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                   placeholder="{{ $current_shamsi_date }}"
                                                   value="{{ $current_shamsi_date }}">
                                        @else
                                            <input type="date" wire:model="order_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                        @endif
                                        @error('order_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.due_date') }}</label>
                                        @if($calendar_type === 'shamsi')
                                            <input type="text" id="lab-due-shamsi-date" wire:model="due_date"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                   placeholder="{{ __('lab.select_due_date') }}">
                                        @else
                                            <input type="date" wire:model="due_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                        @endif
                                        @error('due_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <h4 class="font-medium text-gray-800 dark:text-gray-200">{{ __('lab.items') }}</h4>
                                    @foreach($orderItems as $index => $item)
                                        <div class="grid grid-cols-1 sm:grid-cols-6 gap-2 items-end">
                                            <div class="col-span-1 sm:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.service') }}</label>
                                                <select wire:model="orderItems.{{ $index }}.lab_service_id" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                                    <option value="">{{ __('lab.select_service') }}</option>
                                                    @foreach($services as $service)
                                                        <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-span-1">
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.teeth') }}</label>
                                                <input type="text" wire:model.lazy="orderItems.{{ $index }}.tooth_numbers" data-convert-numbers class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹,]+" title="Enter tooth numbers" placeholder="Enter tooth numbers" dir="ltr" />
                                            </div>
                                            <div class="col-span-1">
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.qty') }}</label>
                                                <input type="text" wire:model.lazy="orderItems.{{ $index }}.quantity" data-convert-numbers class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹]+" title="Enter quantity" placeholder="Enter quantity" dir="ltr" />
                                            </div>
                                            <div class="col-span-1">
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.price') }}</label>
                                                <input type="text" wire:model.lazy="orderItems.{{ $index }}.unit_price" data-convert-numbers class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹.]+" title="Enter unit price" placeholder="Enter unit price" dir="ltr" />
                                            </div>
                                            <div class="flex items-center justify-between space-x-2">
                                                <span class="text-sm dark:text-gray-200">AFG{{ number_format($item['total_price'],2) }}</span>
                                                <button type="button" wire:click="removeItem({{ $index }})" class="text-red-500">X</button>
                                            </div>
                                        </div>
                                    @endforeach
                                    <button type="button" wire:click="addItem" class="text-blue-600 dark:text-blue-400 text-sm">+ {{ __('lab.add_item') }}</button>
                                </div>

                                <div class="mt-4">
                                    <p class="text-sm dark:text-gray-200">{{ __('lab.subtotal') }}: AFG{{ number_format($subtotal,2) }}</p>
                                    <p class="text-sm font-semibold dark:text-gray-200">{{ __('lab.total') }}: AFG{{ number_format($total_amount,2) }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.notes_label') }}</label>
                                    <textarea wire:model="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">
                                {{ __('lab.create') }}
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
            var shamsiJQuery = jQuery.noConflict(true);
            
            shamsiJQuery(document).ready(function($) {
                setTimeout(function() {
                    // Order Date Picker
                    var orderDateInput = $("#lab-order-shamsi-date");
                    if (orderDateInput.length && !orderDateInput.hasClass('shamsi-initialized')) {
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
                            minDate: "1400/01/01",
                            theme: 'default',
                            alwaysShow: false,
                            onSelect: function () {
                                setTimeout(function() {
                                    var inputElement = document.getElementById('lab-order-shamsi-date');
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

                    // Due Date Picker
                    var dueDateInput = $("#lab-due-shamsi-date");
                    if (dueDateInput.length && !dueDateInput.hasClass('shamsi-initialized')) {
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
                            theme: 'default',
                            alwaysShow: false,
                            onSelect: function () {
                                setTimeout(function() {
                                    var inputElement = document.getElementById('lab-due-shamsi-date');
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
