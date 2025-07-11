@props(['title', 'buttonText', 'buttonAction'])

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $title }}</h1>
    <button wire:click="{{ $buttonAction }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        {{ $buttonText }}
    </button>
</div>
