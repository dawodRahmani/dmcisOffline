<div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">{{ $lab->name }} {{ __('lab.orders') }}</h1>
            <div>
                <a href="{{ route('Laboratories.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">{{ __('lab.back') }}</a>
                <button wire:click="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    {{ __('lab.add_order') }}
                </button>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('lab.order_number') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('lab.patient') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('lab.date') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('lab.status') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('lab.total') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('lab.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($orders as $order)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $order->order_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $order->patient->full_name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $order->order_date->format('Y-m-d') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $order->status === 'completed' || $order->status === 'delivered' ? 'bg-green-100 text-green-800' : ($order->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">AFG{{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('LabOrders.show', [$lab->id, $order->id]) }}" class="text-blue-600 hover:text-blue-900 mr-3">{{ __('lab.show') }}</a>
                                <a href="{{ route('LabOrders.edit', [$lab->id, $order->id]) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('lab.edit') }}</a>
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
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                    <form wire:submit.prevent="save">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">{{ __('lab.create_order') }}</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('lab.patient') }}</label>
                                    <select wire:model="patient_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        <option value="">{{ __('lab.select_patient') }}</option>
                                        @foreach($patients as $patient)
                                            <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('patient_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div class="flex space-x-4">
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-gray-700">{{ __('lab.order_date') }}</label>
                                        <input type="date" wire:model="order_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                                    </div>
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-gray-700">{{ __('lab.due_date') }}</label>
                                        <input type="date" wire:model="due_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <h4 class="font-medium text-gray-800">{{ __('lab.items') }}</h4>
                                    @foreach($orderItems as $index => $item)
                                        <div class="grid grid-cols-6 gap-2 items-end">
                                            <div class="col-span-2">
                                                <label class="block text-sm font-medium text-gray-700">{{ __('lab.service') }}</label>
                                                <select wire:model="orderItems.{{ $index }}.lab_service_id" class="w-full rounded-md border-gray-300">
                                                    <option value="">{{ __('lab.select_service') }}</option>
                                                    @foreach($services as $service)
                                                        <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">{{ __('lab.teeth') }}</label>
                                                <input type="text" wire:model="orderItems.{{ $index }}.tooth_numbers" class="w-full rounded-md border-gray-300" />
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">{{ __('lab.qty') }}</label>
                                                <input type="number" min="1" wire:model="orderItems.{{ $index }}.quantity" class="w-full rounded-md border-gray-300" />
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">{{ __('lab.price') }}</label>
                                                <input type="number" step="0.01" wire:model="orderItems.{{ $index }}.unit_price" class="w-full rounded-md border-gray-300" />
                                            </div>
                                            <div class="flex items-center justify-between space-x-2">
                                                <span class="text-sm">AFG{{ number_format($item['total_price'],2) }}</span>
                                                <button type="button" wire:click="removeItem({{ $index }})" class="text-red-500">X</button>
                                            </div>
                                        </div>
                                    @endforeach
                                    <button type="button" wire:click="addItem" class="text-blue-600 text-sm">+ {{ __('lab.add_item') }}</button>
                                </div>

                                <div class="mt-4">
                                    <p class="text-sm">{{ __('lab.subtotal') }}: AFG{{ number_format($subtotal,2) }}</p>
                                    <p class="text-sm font-semibold">{{ __('lab.total') }}: AFG{{ number_format($total_amount,2) }}</p>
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
