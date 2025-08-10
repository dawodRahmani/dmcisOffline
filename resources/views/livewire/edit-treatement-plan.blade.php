<div>
    <div class="max-w-5xl mx-auto p-6 bg-white dark:bg-gray-900 rounded-lg shadow border dark:border-gray-700">
        <h1 class="text-2xl font-bold mb-4 dark:text-gray-100">{{ __('treatment_plan.edit_treatment_plan') }}</h1>
        @if (session()->has('message'))
            <div class="bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-100 px-4 py-2 rounded mb-4">{{ session('message') }}</div>
        @endif
        <form wire:submit.prevent="updatePlan" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.start_date') }}</label>
                    <input type="date" wire:model="start_date" class="mt-1 block w-full border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 rounded-md" />
                    @error('start_date')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.end_date') }}</label>
                    <input type="date" wire:model="end_date" class="mt-1 block w-full border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 rounded-md" />
                    @error('end_date')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>
                <div>
                    <x-doctor-search 
                        :selectedDoctorId="$doctor"
                        :selectedDoctorName="$selectedDoctorName ?? ''"
                        placeholder="treatment_plan.search_doctor_placeholder"
                        wireModel="doctorSearch"
                        wireSelectMethod="selectDoctor"
                        showDropdown="showDoctorDropdown"
                        :doctors="$this->searchedDoctors"
                        label="treatment_plan.doctor"
                        :required="true"
                        :error="$errors->first('doctor')"
                        size="md" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.status') }}</label>
                    <select wire:model="status" class="mt-1 block w-full border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 rounded-md">
                        <option value="">{{ __('treatment_plan.select_status') }}</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st }}">{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('treatment_plan.description') }}</label>
                <textarea wire:model="description" rows="3" class="mt-1 block w-full border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 rounded-md"></textarea>
                @error('description')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
            </div>
            <div class="mt-4">
                <h2 class="font-semibold mb-2 dark:text-gray-100">{{ __('treatment_plan.items') }}</h2>
                <div class="space-y-4">
                    @foreach($items as $index => $it)
                        <div wire:key="item-{{ $index }}" class="grid grid-cols-1 md:grid-cols-5 gap-2 items-center bg-gray-50 dark:bg-gray-800 p-4 rounded-lg border dark:border-gray-700">
                            <div class="md:col-span-2">
                                <select wire:model="items.{{ $index }}.service_id" class="w-full border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 rounded-md">
                                    <option value="">{{ __('treatment_plan.service') }}</option>
                                    @foreach($services as $srv)
                                        <option value="{{ $srv->id }}">{{ $srv->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <input type="text" wire:model.lazy="items.{{ $index }}.services_price" data-convert-numbers class="w-full border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 rounded-md ltr:text-left rtl:text-right" pattern="[0-9۰-۹.]+" title="Enter service price" placeholder="Enter service price" dir="ltr" />
                            </div>
                            <div>
                                <input type="text" wire:model.lazy="items.{{ $index }}.quadrant" data-convert-numbers placeholder="{{ __('treatment_plan.quadrant') }}" class="w-full border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white rounded-md ltr:text-left rtl:text-right" pattern="[0-9۰-۹]+" title="Enter quadrant" dir="ltr" />
                            </div>
                            <div>
                                <input type="text" wire:model.lazy="items.{{ $index }}.tooth_number" data-convert-numbers placeholder="{{ __('treatment_plan.tooth') }}" class="w-full border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white rounded-md ltr:text-left rtl:text-right" pattern="[0-9۰-۹]+" title="Enter tooth number" dir="ltr" />
                            </div>
                            <div class="flex items-center justify-center ml-2">
                                <button type="button"
                                    wire:click="removeItem({{ $index }})"
                                    onclick="if(!confirm('{{ __('treatment_plan.remove_item_confirmation') }}')){ event.stopImmediatePropagation(); }"
                                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
                                    &times;
                                </button>
                            </div>
                            <div class="mt-1 md:col-span-5">
                                <textarea wire:model="items.{{ $index }}.note" rows="1" class="w-full border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white rounded-md" placeholder="{{ __('treatment_plan.notes') }}"></textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2">
                    <button type="button" wire:click="addItem" class="px-3 py-1 bg-gray-200 dark:bg-gray-600 dark:text-gray-300 rounded">{{ __('treatment_plan.add_item') }}</button>
                </div>
            </div>
            <div class="pt-4">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white rounded">{{ __('treatment_plan.update_treatment') }}</button>
            </div>
        </form>
    </div>
</div>


