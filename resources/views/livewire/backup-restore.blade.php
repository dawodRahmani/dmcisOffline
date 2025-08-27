<div class="max-w-4xl mx-auto mt-6 p-6 bg-white rounded-lg shadow dark:bg-gray-800">
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 dark:bg-green-800 dark:border-green-700 dark:text-green-200">
            <div class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                {{ session('message') }}
            </div>
        </div>
    @endif
    
    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 dark:bg-red-800 dark:border-red-700 dark:text-red-200">
            <div class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Backup Creation Section -->
    <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg mb-6">
        <h2 class="text-lg font-semibold mb-3 text-blue-800 dark:text-blue-200">{{ __('settings.create_backup') }}</h2>
        <p class="text-sm text-blue-600 dark:text-blue-300 mb-4">{{ __('settings.backup_description') }}</p>
        <div class="flex items-center space-x-4">
            <button wire:click="runBackup" wire:loading.attr="disabled" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                {{ __('settings.run_backup') }}
            </button>
            <div wire:loading.flex wire:target="runBackup" class="items-center">
                <svg class="animate-spin h-5 w-5 text-blue-600 dark:text-blue-400 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span class="text-blue-600 dark:text-blue-400">{{ __('settings.creating_backup') }}</span>
            </div>
        </div>
    </div>

    <!-- Available Backups Section -->
    @if (count($backups) > 0)
        <div class="bg-gray-50 dark:bg-gray-900/20 p-4 rounded-lg mb-6">
            <h3 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-200">{{ __('settings.available_backups') }} ({{ count($backups) }})</h3>
            <div class="space-y-2">
                @foreach ($backups as $backup)
                    <div class="flex items-center justify-between p-3 bg-white dark:bg-gray-800 rounded border border-gray-200 dark:border-gray-700">
                        <div class="flex-1">
                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $backup['name'] }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                {{ __('settings.created') }}: {{ $backup['created_date'] ?? date('Y-m-d H:i:s', $backup['date']) }} | 
                                {{ __('settings.size') }}: {{ $backup['size_formatted'] ?? number_format($backup['size'] ?? 0) . ' bytes' }}
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <button wire:click="downloadBackup('{{ $backup['path'] }}')" 
                                    class="px-3 py-1 text-sm bg-green-600 text-white rounded hover:bg-green-700 dark:bg-green-500 dark:hover:bg-green-600">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                {{ __('settings.download') }}
                            </button>
                            <button x-data @click.prevent="if (confirm('{{ __('settings.delete_backup_confirm') }}')) $wire.deleteBackup('{{ $backup['path'] }}')"
                                    class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                {{ __('settings.delete') }}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-yellow-50 dark:bg-yellow-900/20 p-4 rounded-lg mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.864-.833-2.634 0L5.232 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <span class="text-yellow-800 dark:text-yellow-200">{{ __('settings.no_backups_available') }}</span>
            </div>
        </div>
    @endif

    <!-- Restore Section -->
    <div class="bg-orange-50 dark:bg-orange-900/20 p-4 rounded-lg">
        <h2 class="text-lg font-semibold mb-3 text-orange-800 dark:text-orange-200">{{ __('settings.restore_backup') }}</h2>
        <div class="bg-orange-100 dark:bg-orange-800/50 border border-orange-200 dark:border-orange-700 rounded-lg p-3 mb-4">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-orange-600 dark:text-orange-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.864-.833-2.634 0L5.232 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <div>
                    <p class="text-sm text-orange-800 dark:text-orange-200 font-medium">{{ __('settings.restore_warning') }}</p>
                    <p class="text-xs text-orange-700 dark:text-orange-300 mt-1">{{ __('settings.restore_warning_details') }}</p>
                </div>
            </div>
        </div>
        
        <form wire:submit.prevent="restore" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('settings.select_backup_file') }}</label>
                <input type="file" wire:model="backupFile" 
                       class="block w-full text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                       accept=".zip" />
                @if(!empty($this->backupFileError)) <span class="text-red-600 text-sm block mt-1">{{ $this->backupFileError }}</span> @endif
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ __('settings.upload_zip_only') }}</p>
            </div>
            
            <div class="flex space-x-3">
                <button type="button" wire:click="validateBackup" wire:loading.attr="disabled"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ __('settings.validate_backup') }}
                </button>
                
                <button type="submit" wire:loading.attr="disabled" 
                        class="px-6 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 disabled:opacity-50 dark:bg-orange-500 dark:hover:bg-orange-600 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    {{ __('settings.restore_backup') }}
                </button>
            </div>
            
            <!-- Loading States -->
            <div wire:loading.flex wire:target="validateBackup" class="items-center text-blue-600 dark:text-blue-400">
                <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span class="text-sm">{{ __('settings.validating_backup') }}</span>
            </div>
            
            <div wire:loading.flex wire:target="restore" class="items-center text-orange-600 dark:text-orange-400">
                <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span class="text-sm">{{ __('settings.restoring_backup') }}</span>
            </div>
        </form>
    </div>
</div>
