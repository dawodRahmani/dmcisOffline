@props([
    'selectedDoctorId' => null,
    'selectedDoctorName' => '',
    'placeholder' => 'Search for a doctor...',
    'wireModel' => 'doctorSearch',
    'wireSelectMethod' => 'selectDoctor',
    'showDropdown' => 'showDoctorDropdown',
    'doctors' => [],
    'label' => 'Doctor',
    'required' => false,
    'error' => null,
    'size' => 'md' // sm, md, lg
])

@php
    $inputClasses = match($size) {
        'sm' => 'text-sm px-3 py-2',
        'lg' => 'text-lg px-4 py-3',
        default => 'text-base px-3 py-2.5'
    };
@endphp

<div x-data="{ open: @entangle($showDropdown) }" @click.away="open = false" class="relative">
    @if($label)
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
            {{ __($label) }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    
    <div class="relative">
        <input 
            type="text" 
            wire:model.live.debounce.300ms="{{ $wireModel }}" 
            @focus="open = true"
            placeholder="{{ __($placeholder) }}"
            class="block w-full {{ $inputClasses }} rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 pr-10"
            autocomplete="off"
        />
        
        <!-- Search Icon -->
        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>
    
    <!-- Dropdown -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute z-50 w-full mt-1 bg-white dark:bg-gray-700 rounded-md shadow-lg border border-gray-200 dark:border-gray-600 max-h-60 overflow-auto">
        <ul class="py-1">
            @if(count($doctors) > 0)
                @foreach($doctors as $doctor)
                    <li wire:click="{{ $wireSelectMethod }}({{ $doctor->id }}, '{{ addslashes($doctor->name) }}')" 
                        class="px-4 py-2 text-sm text-gray-900 dark:text-white cursor-pointer hover:bg-blue-500 hover:text-white transition-colors duration-150 flex items-center space-x-3">
                        <!-- Doctor Avatar -->
                        <div class="flex-shrink-0 w-8 h-8 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center">
                            <span class="text-blue-600 dark:text-blue-400 font-semibold text-xs">
                                {{ substr($doctor->name, 0, 2) }}
                            </span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium truncate">Dr. {{ $doctor->name }}</p>
                            @if(isset($doctor->specialization))
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $doctor->specialization }}</p>
                            @endif
                        </div>
                        @if($selectedDoctorId == $doctor->id)
                            <div class="flex-shrink-0">
                                <svg class="h-4 w-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        @endif
                    </li>
                @endforeach
            @else
                <li class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400 cursor-default">
                    {{ __('No doctors found') }}
                </li>
            @endif
        </ul>
    </div>
    
    @if($error)
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $error }}</p>
    @endif
    
    <!-- Selected Doctor Display (Optional) -->
    @if($selectedDoctorId && $selectedDoctorName)
        <div class="mt-2 flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
            <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
            <span>{{ __('Selected:') }} Dr. {{ $selectedDoctorName }}</span>
        </div>
    @endif
</div>