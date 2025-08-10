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
                                    {{ $payment->created_at->format('M d, Y') }}
                                </div>
                                <div class="flex items-center mt-2 sm:mt-0">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $payment->status === 'paid' ? 'bg-green-100 text-green-800' : ($payment->status === 'partial' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="text-left sm:text-right space-y-2 mt-4 sm:mt-0">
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
</div>
