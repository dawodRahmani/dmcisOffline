<div>
    <div class="mb-4 flex justify-between items-center">
        <h2 class="text-xl font-semibold">{{ __('lab.payments') }}</h2>
        <div>
            <button wire:click="create" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">{{ __('lab.add_payment') }}</button>
            <button wire:click="downloadReport" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">{{ __('lab.download_report') }}</button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
        <div class="bg-blue-50 p-4 rounded">
            <p class="text-sm text-blue-800">{{ __('lab.total_amount') }}</p>
            <p class="text-2xl font-semibold text-blue-900">AFG{{ number_format($order->total_amount,2) }}</p>
        </div>
        <div class="bg-green-50 p-4 rounded">
            <p class="text-sm text-green-800">{{ __('lab.paid_amount') }}</p>
            <p class="text-2xl font-semibold text-green-900">AFG{{ number_format($order->paid_amount,2) }}</p>
        </div>
        <div class="bg-yellow-50 p-4 rounded">
            <p class="text-sm text-yellow-800">{{ __('lab.balance_due') }}</p>
            <p class="text-2xl font-semibold text-yellow-900">AFG{{ number_format($order->balance_due,2) }}</p>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('lab.payment_date') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('lab.amount') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('lab.method') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('lab.actions') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($order->payments as $payment)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->payment_date->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">AFG{{ number_format($payment->amount,2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $payment->payment_method }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <button wire:click="downloadInvoice({{ $payment->id }})" class="text-indigo-600 hover:text-indigo-900">{{ __('lab.invoice') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">{{ __('lab.no_payments_found') }}</td>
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
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form wire:submit.prevent="save">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">{{ __('lab.add_payment') }}</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('lab.payment_date') }}</label>
                                    <input type="date" wire:model="payment_date" class="mt-1 block w-full rounded-md border-gray-300" />
                                    @error('payment_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('lab.amount') }}</label>
                                    <input type="number" step="0.01" wire:model="amount" class="mt-1 block w-full rounded-md border-gray-300" />
                                    @error('amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('lab.method') }}</label>
                                    <input type="text" wire:model="payment_method" class="mt-1 block w-full rounded-md border-gray-300" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('lab.reference') }}</label>
                                    <input type="text" wire:model="reference_number" class="mt-1 block w-full rounded-md border-gray-300" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('lab.notes_label') }}</label>
                                    <textarea wire:model="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">
                                {{ __('lab.create') }}
                            </button>
                            <button type="button" wire:click="$set('isModalOpen', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                {{ __('lab.cancel') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
