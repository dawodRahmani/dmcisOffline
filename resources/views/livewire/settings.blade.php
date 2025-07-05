<div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow">
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Clinic Name</label>
            <input type="text" wire:model.defer="clinic_name" class="mt-1 block w-full rounded-md border-gray-300" />
            @error('clinic_name')<span class="text-red-600 text-sm">{{ \$message }}</span>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Logo</label>
            @if ($current_logo_path)
                <img src="{{ Storage::url($current_logo_path) }}" alt="Logo" class="h-16 mb-2">
            @endif
            <input type="file" wire:model="logo" class="mt-1 block w-full" />
            @error('logo')<span class="text-red-600 text-sm">{{ \$message }}</span>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Clinic Address</label>
            <input type="text" wire:model.defer="clinic_address" class="mt-1 block w-full rounded-md border-gray-300" />
            @error('clinic_address')<span class="text-red-600 text-sm">{{ \$message }}</span>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                <input type="text" wire:model.defer="phone_number" class="mt-1 block w-full rounded-md border-gray-300" />
                @error('phone_number')<span class="text-red-600 text-sm">{{ \$message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" wire:model.defer="email" class="mt-1 block w-full rounded-md border-gray-300" />
                @error('email')<span class="text-red-600 text-sm">{{ \$message }}</span>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Website</label>
                <input type="url" wire:model.defer="website" class="mt-1 block w-full rounded-md border-gray-300" />
                @error('website')<span class="text-red-600 text-sm">{{ \$message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Working Hours</label>
                <input type="text" wire:model.defer="working_hours" class="mt-1 block w-full rounded-md border-gray-300" />
                @error('working_hours')<span class="text-red-600 text-sm">{{ \$message }}</span>@enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Time Zone</label>
            <input type="text" wire:model.defer="time_zone" class="mt-1 block w-full rounded-md border-gray-300" />
            @error('time_zone')<span class="text-red-600 text-sm">{{ \$message }}</span>@enderror
        </div>

        <div class="text-right">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Save Settings</button>
        </div>
    </form>
</div>

