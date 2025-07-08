<div>
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
        <!-- Header -->
        <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                {{ __('patient.tab_titles.payment_history') }}
            </h3>
        </div>

        <!-- Payment Summary -->
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                    <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Total Amount</h4>
                    <p class="mt-1 text-2xl font-semibold text-blue-900 dark:text-blue-100">
                        AFG{{ number_format($patient->payments->sum('total_amount'), 2) }}
                    </p>
                </div>
                <div class="bg-green-50 dark:bg-green-900 p-4 rounded-lg">
                    <h4 class="text-sm font-medium text-green-800 dark:text-green-200">Paid Amount</h4>
                    <p class="mt-1 text-2xl font-semibold text-green-900 dark:text-green-100">
                        AFG{{ number_format($patient->payments->sum('paid_amount'), 2) }}
                    </p>
                </div>
                <div class="bg-yellow-50 dark:bg-yellow-900 p-4 rounded-lg">
                    <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Remaining Amount</h4>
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
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                Payment #{{ $payment->id }}
                            </h4>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                For Treatment Plan #{{ $payment->treatment_plan_id }}
                            </p>
                            <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $payment->created_at->format('M d, Y') }}
                                </div>
                                <div class="flex items-center">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $payment->status === 'paid' ? 'bg-green-100 text-green-800' : 
                                           ($payment->status === 'partial' ? 'bg-yellow-100 text-yellow-800' : 
                                           'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="space-y-1">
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
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Remaining</p>
                                    <p class="text-lg font-semibold text-yellow-600 dark:text-yellow-400">
                                        AFG{{ number_format($payment->remaining_amount, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($payment->notes)
                        <div class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            <p class="font-medium">Notes:</p>
                            <p>{{ $payment->notes }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                    No payment records found for this patient.
                </div>
            @endforelse
        </div>
    </div>
</div>
