<div class="p-4 sm:p-6 dark:bg-gray-800">
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 dark:bg-green-800 dark:border-green-700 dark:text-green-200" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 dark:bg-red-800 dark:border-red-700 dark:text-red-200" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Tabs -->
    <div class="mb-4 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <ul class="flex flex-wrap -mb-px">
            <li class="mr-2">
                <button wire:click="$set('activeTab', 'general')"
                    class="inline-block p-4 {{ $activeTab === 'general' ? 'text-blue-600 border-b-2 border-blue-600 dark:text-blue-400 dark:border-blue-400' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}">
                    {{ __('expense.tabs.general') }}
                </button>
            </li>
            <li class="mr-2">
                <button wire:click="$set('activeTab', 'clinic_purchase')"
                    class="inline-block p-4 {{ $activeTab === 'clinic_purchase' ? 'text-blue-600 border-b-2 border-blue-600 dark:text-blue-400 dark:border-blue-400' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}">
                    {{ __('expense.tabs.clinic_purchase') }}
                </button>
            </li>
            <li class="mr-2">
                <button wire:click="$set('activeTab', 'staff')"
                    class="inline-block p-4 {{ $activeTab === 'staff' ? 'text-blue-600 border-b-2 border-blue-600 dark:text-blue-400 dark:border-blue-400' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}">
                    {{ __('expense.tabs.staff') }}
                </button>
            </li>
        </ul>
        <button wire:click="openReportModal" class="mt-4 sm:mt-0 px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 dark:bg-green-600 dark:hover:bg-green-700">
            {{ __('expense.download_report') }}
        </button>
    </div>

    <!-- Filters -->
    <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        <div>
            <input type="text" wire:model.live="search" placeholder="{{ __('expense.search_expenses') }}" class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
        </div>
        <div>
            @if($calendar_type === 'shamsi')
                <input type="text" id="filter-from-shamsi-date" wire:model.live="dateFrom"
                       class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                       placeholder="{{ __('expense.from_date') }}">
            @else
                <input type="date" wire:model.live="dateFrom" class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            @endif
        </div>
        <div>
            @if($calendar_type === 'shamsi')
                <input type="text" id="filter-to-shamsi-date" wire:model.live="dateTo"
                       class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                       placeholder="{{ __('expense.to_date') }}">
            @else
                <input type="date" wire:model.live="dateTo" class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            @endif
        </div>
        <div>
            <select wire:model.live="statusFilter" class="w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <option value="">{{ __('expense.all_status') }}</option>
                <option value="pending">{{ __('expense.status_options.pending') }}</option>
                <option value="approved">{{ __('expense.status_options.approved') }}</option>
                <option value="rejected">{{ __('expense.status_options.rejected') }}</option>
            </select>
        </div>
    </div>

    <!-- Add/Edit Form -->
    <div class="mb-6 bg-white rounded-lg shadow p-4 sm:p-6 dark:bg-gray-900">
        <h2 class="text-lg font-semibold mb-4 dark:text-white">{{ $isEditing ? __('expense.edit_expense') : __('expense.add_new_expense') }}</h2>
        <form wire:submit="{{ $isEditing ? 'update' : 'create' }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('expense.title') }}</label>
                    <input type="text" wire:model="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                    @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('expense.amount') }}</label>
                    <input type="text" wire:model.lazy="amount" data-convert-numbers class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹.]+" title="Enter amount with numbers" placeholder="Enter amount" dir="ltr">
                    @error('amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('expense.date') }}</label>
                    @if($calendar_type === 'shamsi')
                        <input type="text" id="expense-shamsi-date" wire:model="expense_date"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white"
                               placeholder="{{ $current_shamsi_date }}"
                               value="{{ $current_shamsi_date }}">
                    @else
                        <input type="date" wire:model="expense_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                    @endif
                    @error('expense_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('expense.payment_method') }}</label>
                    <select wire:model="payment_method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                        <option value="">{{ __('expense.select_payment_method') }}</option>
                        <option value="cash">{{ __('expense.cash') }}</option>
                        <option value="bank_transfer">{{ __('expense.bank_transfer') }}</option>
                        <option value="credit_card">{{ __('expense.credit_card') }}</option>
                    </select>
                    @error('payment_method') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('expense.description') }}</label>
                    <textarea wire:model="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white"></textarea>
                </div>
            </div>
            <div class="mt-4 flex justify-end space-x-2">
                @if($isEditing)
                    <button type="button" wire:click="$reset(['title', 'description', 'amount', 'expense_date', 'payment_method', 'isEditing', 'editingExpenseId'])" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 dark:bg-gray-600 dark:hover:bg-gray-700">{{ __('expense.cancel') }}</button>
                @endif
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
                    {{ $isEditing ? __('expense.update_expense') : __('expense.add_expense') }}
                </button>
            </div>
        </form>
    </div>

    <!-- Expenses List -->
    <div class="bg-white rounded-lg shadow overflow-hidden dark:bg-gray-900">
        <div class="p-4">
            <h2 class="text-lg font-semibold dark:text-white">{{ __('expense.expenses_list') }}</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">{{ __('expense.title') }}</th>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">{{ __('expense.amount') }}</th>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400 hidden sm:table-cell">{{ __('expense.date') }}</th>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400 hidden sm:table-cell">{{ __('expense.status') }}</th>
                        <th class="px-6 py-3 text-left rtl:text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">{{ __('expense.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
                    @foreach($expenses as $expense)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900 dark:text-white ltr:text-left rtl:text-right">{{ $expense->title }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 ltr:text-left rtl:text-right">{{ Str::limit($expense->description, 20) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 dark:text-white ltr:text-left rtl:text-right">AFG{{ number_format($expense->amount, 2) }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 ltr:text-left rtl:text-right">{{ __('expense.' . $expense->payment_method) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap hidden sm:table-cell">
                                <div class="text-sm text-gray-900 dark:text-white ltr:text-left rtl:text-right">
                                    {{ \App\Services\ShamsiDateConverter::formatForDisplay($expense->expense_date, $calendar_type) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap hidden sm:table-cell">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $expense->status === 'approved' ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200' : 
                                       ($expense->status === 'rejected' ? 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-200' : 
                                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-200') }}">
                                    {{ __('expense.status_options.' . $expense->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium ltr:text-left rtl:text-right">
                                <button wire:click="edit({{ $expense->id }})" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-600 mr-3">{{ __('expense.edit') }}</button>
                                @if($expense->status === 'pending')
                                    <button wire:click="approve({{ $expense->id }})" class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-600 mr-3">{{ __('expense.approve') }}</button>
                                    <button wire:click="reject({{ $expense->id }})" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-600 mr-3">{{ __('expense.reject') }}</button>
                                @endif
                                <button wire:click="delete({{ $expense->id }})" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-600" onclick="return confirm('Are you sure?')">{{ __('expense.delete') }}</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">
            {{ $expenses->links() }}
        </div>
    </div>

    @if($showReportModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full dark:bg-gray-800">
                    <form wire:submit.prevent="downloadReport">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 dark:bg-gray-800">
                            <h3 class="text-lg font-medium text-gray-900 mb-4 dark:text-white">{{ __('expense.generate_expense_report') }}</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('expense.from') }}</label>
                                    @if($calendar_type === 'shamsi')
                                        <input type="text" id="report-from-shamsi-date" wire:model="reportFrom"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                               placeholder="{{ __('expense.select_from_date') }}">
                                    @else
                                        <input type="date" wire:model="reportFrom" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @endif
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('expense.to') }}</label>
                                    @if($calendar_type === 'shamsi')
                                        <input type="text" id="report-to-shamsi-date" wire:model="reportTo"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                               placeholder="{{ __('expense.select_to_date') }}">
                                    @else
                                        <input type="date" wire:model="reportTo" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @endif
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2 dark:text-gray-300">{{ __('expense.categories') }}</label>
                                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" value="general" wire:model="reportCategories" class="rounded">
                                        <span class="ml-2 dark:text-gray-300">{{ __('expense.general') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" value="clinic_purchase" wire:model="reportCategories" class="rounded">
                                        <span class="ml-2 dark:text-gray-300">{{ __('expense.clinic_purchases') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" value="staff" wire:model="reportCategories" class="rounded">
                                        <span class="ml-2 dark:text-gray-300">{{ __('expense.staff') }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse dark:bg-gray-700">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm dark:bg-blue-500 dark:hover:bg-blue-600">{{ __('expense.generate') }}</button>
                            <button type="button" wire:click="closeReportModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500 dark:border-gray-500">{{ __('expense.cancel') }}</button>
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
                    // Expense Date Picker
                    var expenseInput = $("#expense-shamsi-date");
                    if (expenseInput.length && !expenseInput.hasClass('shamsi-initialized')) {
                        expenseInput.addClass('shamsi-initialized').persianDatepicker({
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
                                    var inputElement = document.getElementById('expense-shamsi-date');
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

                    // Filter From Date Picker
                    var filterFromInput = $("#filter-from-shamsi-date");
                    if (filterFromInput.length && !filterFromInput.hasClass('shamsi-initialized')) {
                        filterFromInput.addClass('shamsi-initialized').persianDatepicker({
                            months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                            dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                            shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                            showGregorianDate: false,
                            persianNumbers: true,
                            formatDate: "YYYY/MM/DD",
                            selectedBefore: false,
                            startDate: "1400/01/01",
                            endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                            theme: 'default',
                            alwaysShow: false,
                            onSelect: function () {
                                setTimeout(function() {
                                    var inputElement = document.getElementById('filter-from-shamsi-date');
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

                    // Filter To Date Picker
                    var filterToInput = $("#filter-to-shamsi-date");
                    if (filterToInput.length && !filterToInput.hasClass('shamsi-initialized')) {
                        filterToInput.addClass('shamsi-initialized').persianDatepicker({
                            months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                            dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                            shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                            showGregorianDate: false,
                            persianNumbers: true,
                            formatDate: "YYYY/MM/DD",
                            selectedBefore: false,
                            startDate: "1400/01/01",
                            endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                            theme: 'default',
                            alwaysShow: false,
                            onSelect: function () {
                                setTimeout(function() {
                                    var inputElement = document.getElementById('filter-to-shamsi-date');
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

                    // Report From Date Picker
                    var reportFromInput = $("#report-from-shamsi-date");
                    if (reportFromInput.length && !reportFromInput.hasClass('shamsi-initialized')) {
                        reportFromInput.addClass('shamsi-initialized').persianDatepicker({
                            months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                            dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                            shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                            showGregorianDate: false,
                            persianNumbers: true,
                            formatDate: "YYYY/MM/DD",
                            selectedBefore: false,
                            startDate: "1400/01/01",
                            endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                            theme: 'default',
                            alwaysShow: false,
                            onSelect: function () {
                                setTimeout(function() {
                                    var inputElement = document.getElementById('report-from-shamsi-date');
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

                    // Report To Date Picker
                    var reportToInput = $("#report-to-shamsi-date");
                    if (reportToInput.length && !reportToInput.hasClass('shamsi-initialized')) {
                        reportToInput.addClass('shamsi-initialized').persianDatepicker({
                            months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                            dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                            shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                            showGregorianDate: false,
                            persianNumbers: true,
                            formatDate: "YYYY/MM/DD",
                            selectedBefore: false,
                            startDate: "1400/01/01",
                            endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                            theme: 'default',
                            alwaysShow: false,
                            onSelect: function () {
                                setTimeout(function() {
                                    var inputElement = document.getElementById('report-to-shamsi-date');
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
                
                // Re-initialize date pickers when Livewire updates (for modals)
                document.addEventListener('livewire:updated', function() {
                    setTimeout(function() {
                        // Force re-initialize report date pickers (remove previous initialization)
                        var reportFromInput = $("#report-from-shamsi-date");
                        var reportToInput = $("#report-to-shamsi-date");
                        
                        // Remove previous initialization markers and destroy old pickers
                        if (reportFromInput.length) {
                            reportFromInput.removeClass('shamsi-initialized');
                            // Try to destroy existing datepicker if it exists
                            try {
                                reportFromInput.persianDatepicker('destroy');
                            } catch(e) {}
                            
                            // Re-initialize
                            reportFromInput.addClass('shamsi-initialized').persianDatepicker({
                                months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                                dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                                shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                                showGregorianDate: false,
                                persianNumbers: true,
                                formatDate: "YYYY/MM/DD",
                                selectedBefore: false,
                                startDate: "1400/01/01",
                                endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                                theme: 'default',
                                alwaysShow: false,
                                onSelect: function () {
                                    setTimeout(function() {
                                        var inputElement = document.getElementById('report-from-shamsi-date');
                                        if (inputElement) {
                                            var selectedDate = inputElement.value;
                                            if (selectedDate && selectedDate.trim() !== '') {
                                                // Trigger Livewire model update
                                                inputElement.dispatchEvent(new Event('input', { bubbles: true }));
                                                inputElement.dispatchEvent(new Event('change', { bubbles: true }));
                                                
                                                // Also try direct Livewire update
                                                if (window.Livewire) {
                                                    var component = window.Livewire.find(inputElement.closest('[wire\\:id]')?.getAttribute('wire:id'));
                                                    if (component) {
                                                        component.set('reportFrom', selectedDate);
                                                    }
                                                }
                                            }
                                        }
                                    }, 50);
                                }
                            });
                        }

                        if (reportToInput.length) {
                            reportToInput.removeClass('shamsi-initialized');
                            // Try to destroy existing datepicker if it exists
                            try {
                                reportToInput.persianDatepicker('destroy');
                            } catch(e) {}
                            
                            // Re-initialize
                            reportToInput.addClass('shamsi-initialized').persianDatepicker({
                                months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                                dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                                shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                                showGregorianDate: false,
                                persianNumbers: true,
                                formatDate: "YYYY/MM/DD",
                                selectedBefore: false,
                                startDate: "1400/01/01",
                                endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                                theme: 'default',
                                alwaysShow: false,
                                onSelect: function () {
                                    setTimeout(function() {
                                        var inputElement = document.getElementById('report-to-shamsi-date');
                                        if (inputElement) {
                                            var selectedDate = inputElement.value;
                                            if (selectedDate && selectedDate.trim() !== '') {
                                                // Trigger Livewire model update
                                                inputElement.dispatchEvent(new Event('input', { bubbles: true }));
                                                inputElement.dispatchEvent(new Event('change', { bubbles: true }));
                                                
                                                // Also try direct Livewire update
                                                if (window.Livewire) {
                                                    var component = window.Livewire.find(inputElement.closest('[wire\\:id]')?.getAttribute('wire:id'));
                                                    if (component) {
                                                        component.set('reportTo', selectedDate);
                                                    }
                                                }
                                            }
                                        }
                                    }, 50);
                                }
                            });
                        }
                        
                        console.log('Shamsi date pickers re-initialized for modal');
                    }, 300);
                });
                
                // Also watch for modal visibility changes
                var modalObserver = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.type === 'childList') {
                            mutation.addedNodes.forEach(function(node) {
                                if (node.nodeType === 1 && node.querySelector && node.querySelector('#report-from-shamsi-date, #report-to-shamsi-date')) {
                                    setTimeout(function() {
                                        console.log('Modal with date inputs detected, initializing...');
                                        
                                        var reportFromInput = $("#report-from-shamsi-date");
                                        var reportToInput = $("#report-to-shamsi-date");
                                        
                                        if (reportFromInput.length) {
                                            reportFromInput.persianDatepicker({
                                                months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                                                dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                                                shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                                                showGregorianDate: false,
                                                persianNumbers: true,
                                                formatDate: "YYYY/MM/DD",
                                                selectedBefore: false,
                                                startDate: "1400/01/01",
                                                endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                                                theme: 'default',
                                                alwaysShow: false,
                                                onSelect: function () {
                                                    var inputElement = document.getElementById('report-from-shamsi-date');
                                                    if (inputElement) {
                                                        inputElement.dispatchEvent(new Event('input', { bubbles: true }));
                                                        inputElement.dispatchEvent(new Event('change', { bubbles: true }));
                                                    }
                                                }
                                            });
                                        }
                                        
                                        if (reportToInput.length) {
                                            reportToInput.persianDatepicker({
                                                months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                                                dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                                                shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                                                showGregorianDate: false,
                                                persianNumbers: true,
                                                formatDate: "YYYY/MM/DD",
                                                selectedBefore: false,
                                                startDate: "1400/01/01",
                                                endDate: "{{ $current_shamsi_year + 4 }}/12/29",
                                                theme: 'default',
                                                alwaysShow: false,
                                                onSelect: function () {
                                                    var inputElement = document.getElementById('report-to-shamsi-date');
                                                    if (inputElement) {
                                                        inputElement.dispatchEvent(new Event('input', { bubbles: true }));
                                                        inputElement.dispatchEvent(new Event('change', { bubbles: true }));
                                                    }
                                                }
                                            });
                                        }
                                    }, 100);
                                }
                            });
                        }
                    });
                });
                
                modalObserver.observe(document.body, { childList: true, subtree: true });
            });
        </script>
    @endif
</div>
