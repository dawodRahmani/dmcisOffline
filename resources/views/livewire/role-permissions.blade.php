<div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 max-w-3xl">
        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="mb-4">
                <label for="role" class="block text-sm font-medium text-gray-700">{{ __('access.select_role') }}</label>
                <div class="flex gap-2">
                    <select id="role" wire:model="roleId" class="flex-1 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">{{ __('access.choose_role') }}</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                    <button wire:click="loadRole" class="mt-1 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">{{ __('access.load') }}</button>
                </div>
            </div>

            @if($isRoleLoaded)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($permissions as $permission)
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" value="{{ $permission->id }}" wire:model.defer="selectedPermissions" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span>{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>

                <div class="mt-4">
                    <button wire:click="save" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">{{ __('access.update_permissions') }}</button>
                </div>
            @endif

            @if (session()->has('message'))
                <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('message') }}
                </div>
            @endif
        </div>
    </div>
</div>
