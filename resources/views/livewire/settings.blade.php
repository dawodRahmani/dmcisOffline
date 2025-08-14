<div class="max-w-7xl mx-auto p-6 space-y-6">
    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 dark:bg-green-800 dark:border-green-700 dark:text-green-200">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 dark:bg-red-900 dark:border-red-700 dark:text-red-200">
            {{ session('error') }}
        </div>
    @endif

    <!-- Clinic Settings -->
    <div class="bg-white rounded-lg shadow dark:bg-gray-800 p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-200 mb-4">Clinic Settings</h2>
        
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
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600">
                    {{ __('settings.save_settings') }}
                </button>
            </div>
        </form>
    </div>

    <!-- Storage Management -->
    <div class="bg-white rounded-lg shadow dark:bg-gray-800 p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-200">Storage Management</h2>
            <button wire:click="refreshSystemStats" class="px-3 py-1 bg-gray-500 text-white rounded text-sm hover:bg-gray-600">
                Refresh Stats
            </button>
        </div>

        @if(isset($storageStats['error']))
            <div class="text-red-600 dark:text-red-400">{{ $storageStats['error'] }}</div>
        @else
            <!-- Storage Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Storage</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-200">{{ $storageStats['total_size'] ?? '0 B' }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $storageStats['total_files'] ?? 0 }} files</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Logos</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-200">{{ $storageStats['logos_size'] ?? '0 B' }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $storageStats['logos_count'] ?? 0 }} files</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Patient Files</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-200">{{ $storageStats['patient_files_size'] ?? '0 B' }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $storageStats['patient_files_count'] ?? 0 }} files</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Backups</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-200">{{ $storageStats['backups_size'] ?? '0 B' }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $storageStats['backups_count'] ?? 0 }} files</p>
                </div>
            </div>

            <!-- Storage Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                <button wire:click="createStorageLink" 
                        wire:confirm="Create symbolic link for storage? This enables public access to uploaded files."
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Create Storage Link
                </button>
                <button wire:click="clearLogos" 
                        wire:confirm="Are you sure you want to delete all logo files? This action cannot be undone."
                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Clear Logos
                </button>
                <button wire:click="clearPatientFiles" 
                        wire:confirm="Are you sure you want to delete all patient files? This action cannot be undone."
                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Clear Patient Files
                </button>
                <button wire:click="clearOldBackups" 
                        wire:confirm="Delete backup files older than 30 days?"
                        class="px-4 py-2 bg-orange-600 text-white rounded hover:bg-orange-700">
                    Clear Old Backups
                </button>
            </div>
        @endif
    </div>

    <!-- Cache Management -->
    <div class="bg-white rounded-lg shadow dark:bg-gray-800 p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-200 mb-4">Cache Management</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            <button wire:click="clearCache" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Clear Application Cache
            </button>
            <button wire:click="clearConfigCache" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Clear Config Cache
            </button>
            <button wire:click="clearRouteCache" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Clear Route Cache
            </button>
            <button wire:click="clearViewCache" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Clear View Cache
            </button>
            <button wire:click="optimizeApplication" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Optimize Application
            </button>
            <button wire:click="clearAllCaches" 
                    wire:confirm="Clear all caches and optimizations? This may temporarily slow down the application."
                    class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                Clear All Caches
            </button>
        </div>
    </div>

    <!-- System Maintenance -->
    <div class="bg-white rounded-lg shadow dark:bg-gray-800 p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-200 mb-4">System Maintenance</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            <button wire:click="runMigrations" 
                    wire:confirm="Run database migrations? This will update the database structure."
                    class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Run Migrations
            </button>
            <button wire:click="generateAppKey" 
                    wire:confirm="Generate new application key? This will log out all users."
                    class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                Generate App Key
            </button>
            <a href="{{ route('shamsi-config.index') }}" 
               class="inline-block px-4 py-2 bg-teal-600 text-white rounded hover:bg-teal-700 text-center">
                Shamsi Calendar Config
            </a>
        </div>
    </div>

    <!-- System Information -->
    <div class="bg-white rounded-lg shadow dark:bg-gray-800 p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-200 mb-4">System Information</h2>
        
        @if(isset($systemInfo['error']))
            <div class="text-red-600 dark:text-red-400">{{ $systemInfo['error'] }}</div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">PHP Version</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-200">{{ $systemInfo['php_version'] ?? 'Unknown' }}</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Laravel Version</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-200">{{ $systemInfo['laravel_version'] ?? 'Unknown' }}</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Environment</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-200">{{ $systemInfo['environment'] ?? 'Unknown' }}</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Debug Mode</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-200">{{ $systemInfo['debug_mode'] ?? 'Unknown' }}</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Timezone</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-200">{{ $systemInfo['timezone'] ?? 'Unknown' }}</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Locale</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-200">{{ $systemInfo['locale'] ?? 'Unknown' }}</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow dark:bg-gray-800 p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-200 mb-4">Quick Actions</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            <a href="{{ route('dashboard') }}" class="inline-block px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-center">
                Dashboard
            </a>
            <a href="{{ route('patients.index') }}" class="inline-block px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-center">
                Patients
            </a>
            <a href="{{ route('Appointment.index') }}" class="inline-block px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-center">
                Appointments
            </a>
            <a href="{{ route('Services.index') }}" class="inline-block px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-center">
                Services
            </a>
        </div>
    </div>
</div>

