<div class="max-w-3xl mx-auto mt-6 p-6 bg-white rounded-lg shadow">
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <div class="flex items-center space-x-4">
        <button wire:click="runBackup" wire:loading.attr="disabled" class="px-4 py-2 bg-blue-600 text-white rounded-md">
            Run Backup
        </button>
    </div>

    <div class="mt-4">
        <form wire:submit.prevent="restore" class="space-y-3">
            <input type="file" wire:model="backupFile" class="block w-full" />
            @error('backupFile')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
            <button type="submit" wire:loading.attr="disabled" class="px-4 py-2 bg-green-600 text-white rounded-md">
                Restore Backup
            </button>
        </form>
    </div>
</div>
