@props(['placeholder'])

<div class="mb-4">
    <input type="text" wire:model.live="search" placeholder="{{ $placeholder }}"
           class="w-[400px] px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
</div>
