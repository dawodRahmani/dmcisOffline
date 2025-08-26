<div>
    @if (session()->has('message'))
        <div class="p-4 bg-green-100 text-green-800 rounded mb-4">{{ session('message') }}</div>
    @endif
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
        <!-- Header -->
        <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                {{ __('patient.tab_titles.payment_history') }}
            </h3>
        </div>

        <!-- Payment Summary -->
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                    <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">{{ __('patient.total_amount') }}</h4>
                    <p class="mt-1 text-2xl font-semibold text-blue-900 dark:text-blue-100">
                        AFG{{ number_format($patient->payments->sum('total_amount'), 2) }}
                    </p>
                </div>
                <div class="bg-green-50 dark:bg-green-900 p-4 rounded-lg">
                    <h4 class="text-sm font-medium text-green-800 dark:text-green-200">{{ __('patient.paid_amount') }}</h4>
                    <p class="mt-1 text-2xl font-semibold text-green-900 dark:text-green-100">
                        AFG{{ number_format($patient->payments->sum('paid_amount'), 2) }}
                    </p>
                </div>
                <div class="bg-yellow-50 dark:bg-yellow-900 p-4 rounded-lg">
                    <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">{{ __('patient.remaining_amount') }}</h4>
                    <p class="mt-1 text-2xl font-semibold text-yellow-900 dark:text-yellow-100">
                        AFG{{ number_format($patient->payments->sum('remaining_amount'), 2) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Payment List -->
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($patient->payments as $payment)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <div class="flex flex-col sm:flex-row justify-between items-start">
                        <div class="w-full sm:w-auto">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('patient.payment_number', ['id' => $payment->id]) }}
                            </h4>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ __('patient.for_treatment_plan_number', ['id' => $payment->treatment_plan_id]) }}
                            </p>
                            <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                <div class="flex items-center mt-2 sm:mt-0">
                                    <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ \App\Services\ShamsiDateConverter::formatForDisplay($payment->created_at->format('Y-m-d'), $calendar_type) }}
                                </div>
                                <div class="flex items-center mt-2 sm:mt-0">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $payment->status === 'paid' ? 'bg-green-100 text-green-800' : ($payment->status === 'partial' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="text-left sm:text-right space-y-2 mt-4 sm:mt-0">
                            @if($payment->original_amount > 0 && ($payment->discount_percentage > 0 || $payment->discount_amount > 0))
                                <!-- Show discount information -->
                                <div class="mb-2 p-2 bg-green-50 dark:bg-green-900 rounded text-xs">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">{{ __('payment.original') }}:</span>
                                        <span class="line-through">AFG{{ number_format($payment->original_amount, 2) }}</span>
                                    </div>
                                    <div class="flex justify-between text-green-600 dark:text-green-400">
                                        <span>{{ __('payment.discount') }}:</span>
                                        <span>{{ $payment->discount_percentage }}% + AFG{{ number_format($payment->discount_amount, 2) }}</span>
                                    </div>
                                </div>
                            @endif
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-x-4 gap-y-2">
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Amount</p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                        AFG{{ number_format($payment->total_amount, 2) }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Paid Amount</p>
                                    <p class="text-lg font-semibold text-green-600 dark:text-green-400">
                                        AFG{{ number_format($payment->paid_amount, 2) }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('patient.remaining') }}</p>
                                    <p class="text-lg font-semibold text-yellow-600 dark:text-yellow-400">
                                        AFG{{ number_format($payment->remaining_amount, 2) }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex justify-start sm:justify-end space-x-2 mt-2">
                                <button wire:click="openPaymentModal({{ $payment->id }})" class="px-3 py-1 bg-blue-600 text-white rounded text-sm">{{ __('patient.record_payment') }}</button>
                                <button wire:click="openDiscountModal({{ $payment->id }})" class="px-3 py-1 bg-purple-600 text-white rounded text-sm">{{ __('payment.manage_discount') }}</button>
                                <button wire:click="downloadInvoice({{ $payment->id }})" class="px-3 py-1 bg-green-600 text-white rounded text-sm">{{ __('patient.download_invoice') }}</button>
                                <button wire:click="printInvoice({{ $payment->id }})" class="px-3 py-1 bg-gray-600 text-white rounded text-sm">{{ __('patient.print_invoice') }}</button>
                            </div>
                        </div>
                    </div>
                    @if($payment->notes)
                        <div class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            <p class="font-medium">{{ __('patient.notes_label') }}</p>
                            <p>{{ $payment->notes }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                    {{ __('patient.no_payment_records') }}
                </div>
            @endforelse
        </div>
    </div>

    <!-- Payment Modal -->
    @if($showPaymentModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm sm:w-full">
                    <form wire:submit.prevent="processPayment">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-200">{{ __('patient.add_payment') }}</h3>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.amount') }}</label>
                                <input type="text" wire:model.lazy="paymentAmount" data-convert-numbers class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹.]+" title="Enter payment amount" placeholder="Enter payment amount" dir="ltr">
                                @error('paymentAmount') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">{{ __('patient.save') }}</button>
                            <button type="button" wire:click="closePaymentModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">{{ __('patient.cancel') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Discount Modal -->
    @if($showDiscountModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form wire:submit.prevent="applyDiscount">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-200">{{ __('payment.apply_payment_discount') }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">{{ __('payment.apply_discount_description') }}</p>
                            </div>

                            @if($selectedPayment)
                                <!-- Payment Summary -->
                                <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-2">Payment Summary</h4>
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <span class="text-gray-600 dark:text-gray-400">{{ __('payment.original_amount') }}:</span>
                                            <span class="font-medium">AFG{{ number_format($selectedPayment->original_amount > 0 ? $selectedPayment->original_amount : $selectedPayment->total_amount, 2) }}</span>
                                        </div>
                                        <div>
                                            <span class="text-gray-600 dark:text-gray-400">{{ __('payment.current_total') }}:</span>
                                            <span class="font-medium">AFG{{ number_format($selectedPayment->total_amount, 2) }}</span>
                                        </div>
                                        @if($selectedPayment->discount_percentage > 0 || $selectedPayment->discount_amount > 0)
                                            <div class="col-span-2">
                                                <span class="text-gray-600 dark:text-gray-400">{{ __('payment.current_discount') }}:</span>
                                                <span class="font-medium text-green-600">
                                                    {{ $selectedPayment->discount_percentage }}% + AFG{{ number_format($selectedPayment->discount_amount, 2) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Discount Percentage -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('payment.discount_percentage') }}</label>
                                <input type="text" wire:model="discountPercentage" 
                                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                       placeholder="{{ __('payment.discount_percentage_placeholder') }}"
                                       oninput="convertPersianNumbers(this)">
                                @error('discountPercentage') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <!-- Fixed Discount Amount -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('payment.fixed_discount_amount') }} ({{ __('currency') }})</label>
                                <input type="text" wire:model="discountAmount" 
                                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                       placeholder="{{ __('payment.fixed_discount_placeholder') }}"
                                       oninput="convertPersianNumbers(this)">
                                @error('discountAmount') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <!-- Preview Calculation -->
                            @if($selectedPayment && ($discountPercentage > 0 || $discountAmount > 0))
                                <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900 rounded-lg">
                                    <h5 class="font-medium text-blue-900 dark:text-blue-100 mb-2">{{ __('payment.preview') }}</h5>
                                    @php
                                        $originalAmount = $selectedPayment->original_amount > 0 ? $selectedPayment->original_amount : $selectedPayment->total_amount;
                                        $discountPercentageValue = (float) ($discountPercentage ?: 0);
                                        $discountAmountValue = (float) ($discountAmount ?: 0);
                                        $totalDiscount = $discountAmountValue + ($discountPercentageValue * $originalAmount / 100);
                                        $finalAmount = max($originalAmount - $totalDiscount, 0);
                                    @endphp
                                    <div class="text-sm space-y-1">
                                        <div class="flex justify-between">
                                            <span>{{ __('payment.original_amount') }}:</span>
                                            <span>AFG{{ number_format($originalAmount, 2) }}</span>
                                        </div>
                                        <div class="flex justify-between text-red-600">
                                            <span>{{ __('payment.total_discount') }}:</span>
                                            <span>-AFG{{ number_format($totalDiscount, 2) }}</span>
                                        </div>
                                        <div class="flex justify-between font-medium border-t pt-1">
                                            <span>{{ __('payment.final_amount') }}:</span>
                                            <span>AFG{{ number_format($finalAmount, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                <strong>{{ __('payment.note') }}:</strong> {{ __('payment.discount_note') }}
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-purple-600 text-base font-medium text-white hover:bg-purple-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">{{ __('payment.apply_discount') }}</button>
                            <button type="button" wire:click="closeDiscountModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">{{ __('payment.cancel') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    function convertPersianNumbers(input) {
        const persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        const arabicNumbers = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        const englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        
        let value = input.value;
        
        // Convert Persian numbers to English
        for (let i = 0; i < 10; i++) {
            value = value.replace(new RegExp(persianNumbers[i], 'g'), englishNumbers[i]);
        }
        
        // Convert Arabic numbers to English
        for (let i = 0; i < 10; i++) {
            value = value.replace(new RegExp(arabicNumbers[i], 'g'), englishNumbers[i]);
        }
        
        // Update the input value
        input.value = value;
        
        // Trigger Livewire update
        input.dispatchEvent(new Event('input', { bubbles: true }));
    }
</script>
