@if ($showModal)
<div
    class="fixed inset-0 bg-black bg-opacity-50 dark:bg-opacity-70 flex items-center justify-center transition-opacity duration-300">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-11/12 md:w-3/4 lg:w-1/2 mx-auto max-w-4xl p-8 transform transition-transform duration-300 scale-100 mt-[100px] max-h-[80vh] overflow-y-auto">
        <h2 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('patient.edit_entry') }}</h2>
        <form wire:submit.prevent="saveEdit">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1">{{ __('patient.full_name') }}</label>
                    <input type="text" wire:model="full_name" class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200" required />
                    @error('full_name') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>
      
              
      
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1">{{ __('patient.surname') }}</label>
                    <input type="text" wire:model="surname" class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200" required />
                    @error('surname') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1">{{ __('patient.age') }}</label>
                    <input type="number" wire:model="age" class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200" />
                    @error('age') <span class="text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1">{{ __('patient.sex') }}</label>
                    <select wire:model="sex" class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200" required>
                        <option value="">{{ __('patient.select_sex') }}</option>
                        <option value="Male">{{ __('patient.male') }}</option>
                        <option value="Female">{{ __('patient.female') }}</option>
                    </select>
                    @error('sex') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1">{{ __('patient.marital_status') }}</label>
                    <select wire:model="marital_status" class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                        <option value="">{{ __('patient.select_status') }}</option>
                        <option value="single">{{ __('patient.single') }}</option>
                        <option value="married">{{ __('patient.married') }}</option>
                        <option value="divorced">{{ __('patient.divorced') }}</option>
                        <option value="widowed">{{ __('patient.widowed') }}</option>
                    </select>
                    @error('marital_status') <span class="text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1">{{ __('patient.phone') }}</label>
                    <input type="text" wire:model="phone" class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200" />
                    @error('phone') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 mb-1">{{ __('patient.blood_type') }}</label>
                    <select wire:model="blood_type" class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200">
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
      
                <div class="md:col-span-2">
                    <label class="block text-gray-700 dark:text-gray-300 mb-1">{{ __('patient.address') }}</label>
                    <input type="text" wire:model="address" class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200" />
                    @error('address') <span class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</span> @enderror
                </div>
      
            
            </div>
      
            <div class="flex justify-end mt-8">
                <button type="button" wire:click="$set('showModal', false)"
                    class="mr-4 px-6 py-2 border border-gray-300 dark:border-gray-600 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-800 dark:text-gray-200">
                    {{ __('patient.cancel') }}
                </button>
                <button type="submit" class="px-6 py-2 bg-blue-600 dark:bg-blue-700 text-white rounded hover:bg-blue-700 dark:hover:bg-blue-800">
                    {{ __('patient.save') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endif

