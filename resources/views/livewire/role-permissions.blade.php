<div class="dark:bg-gray-800 min-h-screen">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6 dark:bg-gray-700">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Role Permissions Management</h1>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Role</label>
                        <select id="role" wire:model.live="roleId" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-200">
                            <option value="">Choose a role...</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button wire:click="loadRole" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50" 
                                @if(!$roleId) disabled @endif>
                            Load Role
                        </button>
                    </div>
                </div>
            </div>

            @if($isRoleLoaded)
                <!-- Permission Sections -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach($groupedPermissions as $sectionName => $section)
                        @if($section['permissions']->count() > 0)
                            <div class="bg-white shadow-sm rounded-lg dark:bg-gray-700">
                                <!-- Section Header -->
                                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $section['icon'] }}"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $sectionName }}</h3>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $section['permissions']->count() }} permissions</p>
                                        </div>
                                        <div class="ml-auto">
                                            <label class="flex items-center">
                                                <input type="checkbox" 
                                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-600"
                                                       wire:click="toggleSectionPermissions('{{ $sectionName }}')"
                                                       @if($section['permissions']->whereIn('id', $selectedPermissions)->count() === $section['permissions']->count()) checked @endif>
                                                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Select All</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Section Permissions -->
                                <div class="p-6">
                                    <div class="grid grid-cols-1 gap-3">
                                        @foreach($section['permissions'] as $permission)
                                            <label class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                                <input type="checkbox" 
                                                       value="{{ $permission->id }}" 
                                                       wire:model.defer="selectedPermissions" 
                                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-600">
                                                <div class="flex-1">
                                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-200">
                                                        {{ ucfirst(str_replace('.', ' → ', $permission->name)) }}
                                                    </span>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                        {{ $permission->name }}
                                                    </p>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 bg-white shadow-sm rounded-lg p-6 dark:bg-gray-700">
                    <div class="flex flex-col sm:flex-row gap-4 justify-between">
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            Selected: <span class="font-semibold text-blue-600 dark:text-blue-400">{{ count($selectedPermissions) }}</span> 
                            out of <span class="font-semibold">{{ $permissions->count() }}</span> permissions
                        </div>
                        <div class="flex gap-3">
                            <button wire:click="clearAllPermissions" 
                                    class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 disabled:opacity-50">
                                Clear All
                            </button>
                            <button wire:click="save" 
                                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50">
                                Update Permissions
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <!-- No Role Selected State -->
                <div class="bg-white shadow-sm rounded-lg p-12 text-center dark:bg-gray-700">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Select a Role to Manage Permissions</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Choose a role from the dropdown above to view and modify its permissions.</p>
                </div>
            @endif

            @if (session()->has('message'))
                <div class="mt-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg dark:bg-green-900 dark:border-green-700 dark:text-green-200">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        {{ session('message') }}
                    </div>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mt-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg dark:bg-red-900 dark:border-red-700 dark:text-red-200">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ session('error') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
