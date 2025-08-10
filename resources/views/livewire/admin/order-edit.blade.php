<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100 mb-6">Edit Order {{ $order->order_number }}</h1>
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 dark:bg-green-900 dark:border-green-700 dark:text-green-200" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif
    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Patient</label>
            <select wire:model="patient_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <option value="">Select patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                @endforeach
            </select>
            @error('patient_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="flex space-x-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Order Date</label>
                <input type="date" wire:model="order_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Due Date</label>
                <input type="date" wire:model="due_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
            <select wire:model="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                @foreach($statuses as $stat)
                    <option value="{{ $stat }}">{{ ucfirst(str_replace('_', ' ', $stat)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-2">
            <h4 class="font-medium text-gray-800 dark:text-gray-200">Items</h4>
            @foreach($orderItems as $index => $item)
                <div class="grid grid-cols-1 sm:grid-cols-6 gap-2 items-end">
                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Service</label>
                        <select wire:model="orderItems.{{ $index }}.lab_service_id" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Select service</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Teeth</label>
                        <input type="text" wire:model.lazy="orderItems.{{ $index }}.tooth_numbers" data-convert-numbers class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹,]+" title="Enter tooth numbers" placeholder="Enter tooth numbers" dir="ltr" />
                    </div>
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Qty</label>
                        <input type="text" wire:model.lazy="orderItems.{{ $index }}.quantity" data-convert-numbers class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹]+" title="Enter quantity" placeholder="Enter quantity" dir="ltr" />
                    </div>
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Price</label>
                        <input type="text" wire:model.lazy="orderItems.{{ $index }}.unit_price" data-convert-numbers class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white ltr:text-left rtl:text-right" pattern="[0-9۰-۹.]+" title="Enter unit price" placeholder="Enter unit price" dir="ltr" />
                    </div>
                    <div class="flex items-center justify-between space-x-2">
                        <span class="text-sm dark:text-gray-200">AFG{{ number_format($item['total_price'],2) }}</span>
                        <button type="button" wire:click="removeItem({{ $index }})" class="text-red-500">X</button>
                    </div>
                </div>
            @endforeach
            <button type="button" wire:click="addItem" class="text-blue-600 dark:text-blue-400 text-sm">+ Add Item</button>
        </div>
        <div class="mt-4">
            <p class="text-sm dark:text-gray-200">Subtotal: AFG{{ number_format($subtotal,2) }}</p>
            <p class="text-sm font-semibold dark:text-gray-200">Total: AFG{{ number_format($total_amount,2) }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Notes</label>
            <textarea wire:model="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
        </div>
        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            <a href="{{ route('LabOrders.show', [$lab->id, $order->id]) }}" class="ml-4 text-gray-600 dark:text-gray-300">Cancel</a>
        </div>
    </form>
</div>
