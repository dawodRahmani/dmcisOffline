@if ($showModal)
<div class="fixed inset-0 z-50 overflow-y-auto" wire:click.self="$set('showModal', false)" style="background-color: rgba(0,0,0,0.5);">
    <div class="w-full min-h-full p-4 flex justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-4xl my-8 p-4 sm:p-6" style="min-height: fit-content;">
        <div class="flex justify-between items-center pb-3">
            <h2 class="text-xl sm:text-2xl font-semibold text-gray-800 dark:text-gray-200">{{ __('patient.edit_entry') }}</h2>
            <button wire:click="$set('showModal', false)" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form wire:submit.prevent="saveEdit">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 lg:gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.full_name') }}</label>
                    <input type="text" wire:model.lazy="full_name" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required />
                    @error('full_name') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.surname') }}</label>
                    <input type="text" wire:model.lazy="surname" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required />
                    @error('surname') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.age') }}</label>
                    <input type="text" wire:model.lazy="age" data-convert-numbers class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
                           pattern="[0-9۰-۹]+" title="Enter numbers between 2-100" placeholder="Enter age" />
                    @error('age') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.sex') }}</label>
                    <select wire:model="sex" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
                        <option value="">{{ __('patient.select_sex') }}</option>
                        <option value="Male">{{ __('patient.male') }}</option>
                        <option value="Female">{{ __('patient.female') }}</option>
                    </select>
                    @error('sex') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.marital_status') }}</label>
                    <select wire:model="marital_status" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">{{ __('patient.select_status') }}</option>
                        <option value="single">{{ __('patient.single') }}</option>
                        <option value="married">{{ __('patient.married') }}</option>
                        <option value="divorced">{{ __('patient.divorced') }}</option>
                        <option value="widowed">{{ __('patient.widowed') }}</option>
                    </select>
                    @error('marital_status') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.phone') }}</label>
                    <input type="text" wire:model.lazy="phone" data-convert-numbers class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" />
                    @error('phone') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.blood_type') }}</label>
                    <select wire:model="blood_type" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">{{ __('patient.select_blood_type') }}</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="Unknown">{{ __('patient.unknown') }}</option>
                    </select>
                    @error('blood_type') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.address') }}</label>
                    <input type="text" wire:model.lazy="address" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" />
                    @error('address') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-end items-center pt-4 sm:pt-6 space-y-3 sm:space-y-0 sm:space-x-4 rtl:space-x-reverse">
                <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    {{ __('patient.cancel') }}
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    {{ __('patient.save') }}
                </button>
            </div>
        </form>
        </div>
    </div>
</div>
@endif


