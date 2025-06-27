<div>
    <div class="max-w-5xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Edit Treatment Plan</h1>
        @if (session()->has('message'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">{{ session('message') }}</div>
        @endif
        <form wire:submit.prevent="updatePlan" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="date" wire:model="start_date" class="mt-1 block w-full border-gray-300 rounded-md" />
                    @error('start_date')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">End Date</label>
                    <input type="date" wire:model="end_date" class="mt-1 block w-full border-gray-300 rounded-md" />
                    @error('end_date')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Doctor</label>
                    <select wire:model="doctor" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">Select Doctor</option>
                        @foreach($doctors as $doc)
                            <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                        @endforeach
                    </select>
                    @error('doctor')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select wire:model="status" class="mt-1 block w-full border-gray-300 rounded-md">
                        <option value="">Select Status</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st }}">{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea wire:model="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md"></textarea>
                @error('description')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
            </div>
            <div class="mt-4">
                <h2 class="font-semibold mb-2">Items</h2>
                <div class="space-y-2">
                    @foreach($items as $index => $it)
                        <div wire:key="item-{{ $index }}" class="grid grid-cols-1 md:grid-cols-5 gap-2 items-center">
                            <div class="md:col-span-2">
                                <select wire:model="items.{{ $index }}.service_id" class="w-full border-gray-300 rounded-md">
                                    <option value="">Service</option>
                                    @foreach($services as $srv)
                                        <option value="{{ $srv->id }}">{{ $srv->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <input type="number" step="0.01" wire:model="items.{{ $index }}.services_price" class="w-full border-gray-300 rounded-md" />
                            </div>
                            <div>
                                <input type="text" wire:model="items.{{ $index }}.quadrant" placeholder="Quadrant" class="w-full border-gray-300 rounded-md" />
                            </div>
                            <div>
                                <input type="text" wire:model="items.{{ $index }}.tooth_number" placeholder="Tooth" class="w-full border-gray-300 rounded-md" />
                            </div>
                            <div class="flex items-center justify-center ml-2">
                                <button type="button"
                                    wire:click="removeItem({{ $index }})"
                                    onclick="if(!confirm('Are you sure you want to remove this item?')){ event.stopImmediatePropagation(); }"
                                    class="text-red-600 hover:text-red-800">
                                    &times;
                                </button>
                            </div>
                        </div>
                        <div wire:key="note-{{ $index }}" class="mt-1">
                            <textarea wire:model="items.{{ $index }}.note" rows="1" class="w-full border-gray-300 rounded-md" placeholder="Note"></textarea>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2">
                    <button type="button" wire:click="addItem" class="px-3 py-1 bg-gray-200 rounded">Add Item</button>
                </div>
            </div>
            <div class="pt-4">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update Treatment</button>
            </div>
        </form>
    </div>
</div>
