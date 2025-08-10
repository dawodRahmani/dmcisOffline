<div>
    <div class="mb-4 flex justify-between items-center">
        <h2 class="text-xl font-semibold dark:text-gray-100">{{ __('lab.payments') }}</h2>
        <div>
            @if($order->balance_due > 0)
                <button wire:click="create" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">{{ __('lab.add_payment') }}</button>
            @else
                <span class="bg-gray-400 text-white px-4 py-2 rounded cursor-not-allowed opacity-50">{{ __('lab.fully_paid') }}</span>
            @endif
            <button wire:click="downloadReport" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">{{ __('lab.download_report') }}</button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 dark:bg-green-900 dark:border-green-700 dark:text-green-200">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mb-4">
        <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded">
            <p class="text-sm text-blue-800 dark:text-blue-200">{{ __('lab.total_amount') }}</p>
            <p class="text-2xl font-semibold text-blue-900 dark:text-blue-100">AFG{{ number_format($order->total_amount,2) }}</p>
        </div>
        <div class="bg-green-50 dark:bg-green-900 p-4 rounded">
            <p class="text-sm text-green-800 dark:text-green-200">{{ __('lab.paid_amount') }}</p>
            <p class="text-2xl font-semibold text-green-900 dark:text-green-100">AFG{{ number_format($order->paid_amount,2) }}</p>
        </div>
        <div class="bg-yellow-50 dark:bg-yellow-900 p-4 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200">{{ __('lab.balance_due') }}</p>
            <p class="text-2xl font-semibold text-yellow-900 dark:text-yellow-100">AFG{{ number_format($order->balance_due,2) }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700 hidden sm:table-header-group">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.payment_date') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.amount') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.method') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.actions') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($order->payments as $payment)
                    <tr class="block sm:table-row border-b sm:border-none dark:border-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap block sm:table-cell dark:text-gray-200" data-label="{{ __('lab.payment_date') }}">
                            {{ \App\Services\ShamsiDateConverter::formatForDisplay($payment->payment_date, $calendar_type) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap block sm:table-cell dark:text-gray-200" data-label="{{ __('lab.amount') }}">AFG{{ number_format($payment->amount,2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap block sm:table-cell dark:text-gray-200" data-label="{{ __('lab.method') }}">{{ $payment->payment_method }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm block sm:table-cell" data-label="{{ __('lab.actions') }}">
                            <button wire:click="downloadInvoice({{ $payment->id }})" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">{{ __('lab.invoice') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">{{ __('lab.no_payments_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($isModalOpen)
        <div class="fixed inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form wire:submit.prevent="save">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('lab.add_payment') }}</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.payment_date') }}</label>
                                    @if($calendar_type === 'shamsi')
                                        <input type="text" id="lab-payment-shamsi-date" wire:model="payment_date"
                                               class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                               placeholder="{{ $current_shamsi_date }}"
                                               value="{{ $current_shamsi_date }}">
                                    @else
                                        <input type="date" wire:model="payment_date" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                    @endif
                                    @error('payment_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.amount') }}</label>
                                    <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        {{ __('lab.remaining_balance') }}: <span class="font-semibold text-yellow-600 dark:text-yellow-400">AFG{{ number_format($order->balance_due, 2) }}</span>
                                    </div>
                                    <input type="text" wire:model.lazy="amount" data-convert-numbers class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹.]+" title="Enter amount with numbers" placeholder="Maximum: AFG{{ number_format($order->balance_due, 2) }}" dir="ltr" />
                                    @error('amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.method') }}</label>
                                    <input type="text" wire:model="payment_method" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('lab.reference') }}</label>
                                    <input type="text" wire:model.lazy="reference_number" data-convert-numbers class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹]+" title="Enter reference number" placeholder="Enter reference number" dir="ltr" />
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
                    // Payment Date Picker
                    var paymentDateInput = $("#lab-payment-shamsi-date");
                    if (paymentDateInput.length && !paymentDateInput.hasClass('shamsi-initialized')) {
                        paymentDateInput.addClass('shamsi-initialized').persianDatepicker({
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
                                    var inputElement = document.getElementById('lab-payment-shamsi-date');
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
