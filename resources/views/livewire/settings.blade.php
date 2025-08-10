<div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow dark:bg-gray-800">
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 dark:bg-green-800 dark:border-green-700 dark:text-green-200">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('settings.clinic_name') }}</label>
            <input type="text" wire:model.defer="clinic_name" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            @error('clinic_name')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('settings.logo') }}</label>
            @if ($current_logo_path)
                <img src="{{ Storage::url($current_logo_path) }}" alt="Logo" class="h-16 mb-2">
            @endif
            <input type="file" wire:model="logo" class="mt-1 block w-full text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" />
            @error('logo')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('settings.clinic_address') }}</label>
            <input type="text" wire:model.defer="clinic_address" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            @error('clinic_address')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('settings.phone_number') }}</label>
                <input type="text" wire:model.defer="phone_number" data-convert-numbers class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                @error('phone_number')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('settings.email') }}</label>
                <input type="email" wire:model.defer="email" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                @error('email')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('settings.calendar_type') }}</label>
            <select wire:model.defer="calendar_type" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <option value="AD">{{ __('settings.gregorian') }}</option>
                <option value="shamsi">{{ __('settings.shamsi') }}</option>
            </select>
            @error('calendar_type')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
        </div>


        <div class="text-right">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md dark:bg-blue-500 dark:hover:bg-blue-600">{{ __('settings.save_settings') }}</button>
        </div>
    </form>
</div>

