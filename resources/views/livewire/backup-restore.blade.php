<div class="max-w-3xl mx-auto mt-6 p-6 bg-white rounded-lg shadow">
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <div class="flex items-center space-x-4">
        <button wire:click="runBackup" wire:loading.attr="disabled" class="px-4 py-2 bg-blue-600 text-white rounded-md">
            {{ __('settings.run_backup') }}
        </button>
        <div wire:loading.flex wire:target="runBackup" class="items-center ml-2">
            <svg class="animate-spin h-5 w-5 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
        </div>
    </div>

    @if (count($backups) > 0)
        <div class="mt-6">
            <h3 class="text-lg font-medium mb-2">{{ __('settings.available_backups') }}</h3>
            <ul class="divide-y divide-gray-200">
                @foreach ($backups as $backup)
                    <li class="py-2 flex items-center justify-between">
                        <span>{{ $backup['name'] }}</span>
                        <div class="space-x-2">
                            <button wire:click="downloadBackup('{{ $backup['path'] }}')" class="px-2 py-1 text-sm bg-gray-200 rounded">
                                {{ __('settings.download') }}
                            </button>
                            <button
                            x-data
                            @click.prevent="if (confirm('{{ __('settings.delete_backup_confirm') }}')) $wire.deleteBackup('{{ $backup['path'] }}')"
                            class="px-2 py-1 text-sm bg-red-600 text-white rounded"
                        >
                            {{ __('settings.delete') }}
                        </button>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-4">
        <form wire:submit.prevent="restore" class="space-y-3">
            <input type="file" wire:model="backupFile" class="block w-full" />
            @error('backupFile')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
            <button type="submit" wire:loading.attr="disabled" class="px-4 py-2 bg-green-600 text-white rounded-md">
                {{ __('settings.restore_backup') }}
            </button>
            <div wire:loading.flex wire:target="restore" class="items-center ml-2">
                <svg class="animate-spin h-5 w-5 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
            </div>
        </form>
    </div>
</div>
