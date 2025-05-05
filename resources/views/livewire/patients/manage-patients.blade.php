<div x-data="{ darkMode: false }" :class="{ 'dark': darkMode }" class="min-h-screen">
    <div class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen transition-colors duration-300">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <!-- Header -->
            <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
                <h1 class="text-xl font-semibold">Client Records</h1>
                <div class="flex items-center gap-2">
                    <button wire:click="openCreateModal"
                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                        Create New Entry
                    </button>
                   
                </div>
            </div>

            <!-- Search Input -->
            <div class="mb-4">
                <input type="text" id="searchInput" placeholder="Search..."
                    class="block w-full max-w-sm border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-white dark:bg-gray-800 focus:outline-none focus:ring focus:border-blue-300 dark:focus:border-blue-500"
                    onkeyup="filterTable()" />
            </div>

            <!-- Flash Messages -->
            @if ($successMessage)
                <div class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 p-3 rounded mb-4">{{ $successMessage }}</div>
            @endif
            @if ($successMessageUpdate)
                <div class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 p-3 rounded mb-4">{{ $successMessageUpdate }}</div>
            @endif
            @if ($errorMessage)
                <div class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 p-3 rounded mb-4">{{ $errorMessage }}</div>
            @endif

            @include('livewire.patients.table')
        </div>
    </div>

    <!-- Create Entry Modal -->
    @include('livewire.patients.create')

    <!-- Edit Entry Modal -->
    @include('livewire.patients.edit')

  
</div>