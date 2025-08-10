<div>
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">{{ __('patient.tab_titles.prescriptions') }}</h3>
        <button wire:click="openModal" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">{{ __('patient.create_prescription') }}</button>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden mb-6">
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($prescriptions as $prescription)
                <div class="p-4 flex flex-col sm:flex-row justify-between items-start">
                    <div class="w-full sm:w-auto">
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $prescription->date->format('Y-m-d') }}</p>
                        <p class="text-gray-800 dark:text-gray-200 mt-1">{{ \Illuminate\Support\Str::limit($prescription->instructions, 50) }}</p>
                    </div>
                    <button wire:click="downloadPdf({{ $prescription->id }})" class="mt-2 sm:mt-0 px-3 py-1 bg-green-600 text-white rounded text-sm self-start sm:self-center">{{ __('patient.download_pdf') }}</button>
                </div>
            @empty
                <div class="p-4 text-center text-gray-500 dark:text-gray-400">{{ __('patient.no_prescriptions_found') }}</div>
            @endforelse
        </div>
    </div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-800 bg-opacity-50">
            <div class="bg-white dark:bg-gray-800 rounded-lg overflow-hidden w-full max-w-2xl">
                <form wire:submit.prevent="save">
                    <div class="p-4 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.date') }}</label>
                            <input type="date" wire:model="prescriptionDate" class="mt-1 block w-full border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                            @error('prescriptionDate') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.instructions') }}</label>
                            <textarea wire:model="instructions" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                        </div>
                        <div class="space-y-2">
                            <h4 class="font-semibold text-gray-800 dark:text-gray-200">{{ __('patient.medications') }}</h4>
                            @foreach($items as $index => $item)
                                <div class="grid grid-cols-1 sm:grid-cols-6 gap-2 items-center">
                                    <input type="text" wire:model="items.{{ $index }}.medicine_name" placeholder="{{ __('patient.medicine') }}" class="sm:col-span-1 border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                    <input type="text" wire:model.lazy="items.{{ $index }}.dosage" data-convert-numbers placeholder="{{ __('patient.dosage') }}" class="sm:col-span-1 border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white ltr:text-left rtl:text-right" title="Enter dosage" dir="ltr" />
                                    <input type="text" wire:model="items.{{ $index }}.frequency" placeholder="{{ __('patient.frequency') }}" class="sm:col-span-1 border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                    <input type="text" wire:model="items.{{ $index }}.duration" placeholder="{{ __('patient.duration') }}" class="sm:col-span-1 border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                    <input type="text" wire:model="items.{{ $index }}.note" placeholder="{{ __('patient.note') }}" class="sm:col-span-1 border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                    <button type="button" wire:click="removeItem({{ $index }})" class="text-red-500 justify-self-center sm:justify-self-auto">&times;</button>
                                    @error('items.'.$index.'.medicine_name') <span class="text-sm text-red-600 sm:col-span-full">{{ $message }}</span> @enderror
                                </div>
                            @endforeach
                            <button type="button" wire:click="addItem" class="mt-2 px-3 py-1 bg-gray-200 dark:bg-gray-700 text-sm rounded">{{ __('patient.add_medicine') }}</button>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 flex justify-end space-x-2">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-500 text-white rounded">{{ __('patient.cancel') }}</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ __('patient.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
