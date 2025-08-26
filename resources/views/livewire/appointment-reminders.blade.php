@if($showOnlyDropdown)
    <!-- Header Dropdown Version -->
    <div class="relative">
        <button onclick="toggleDropdown('reminderMenu')" class="relative px-2 py-2 sm:px-3 bg-gray-800 dark:bg-gray-700 hover:bg-gray-700 dark:hover:bg-gray-600 rounded-lg text-gray-200 dark:text-gray-300 text-sm sm:text-lg focus:outline-none">
            ⏰
            @if($reminderCount > 0)
                <span class="absolute -top-1 ltr:-right-1 rtl:-left-1 bg-orange-600 text-white rounded-full text-xs w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center">{{ $reminderCount }}</span>
            @endif
        </button>
        <div id="reminderMenu" class="absolute ltr:right-0 rtl:left-0 mt-2 w-80 sm:w-96 bg-white dark:bg-gray-800 text-black dark:text-gray-200 rounded shadow-lg hidden z-50 ring-1 ring-black ring-opacity-5 dark:ring-gray-700">
            <div class="px-4 py-2 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                <div class="flex justify-between items-center">
                    <h3 class="font-semibold text-sm">{{ __('appointment.upcoming_appointments_24h') }}</h3>
                    <button wire:click="loadUpcomingAppointments" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-xs">
                        {{ __('appointment.refresh') }}
                    </button>
                </div>
            </div>
            <div class="max-h-96 overflow-y-auto">
                @forelse($upcomingAppointments->take(5) as $appointment)
                    <div class="px-4 py-3 text-sm border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="text-gray-900 dark:text-gray-100 font-medium">
                                    {{ $appointment->patient->full_name ?? __('notifications.Unknown Patient') }}
                                </p>
                                <p class="text-gray-600 dark:text-gray-400 text-xs">
                                    Dr. {{ $appointment->dentist->name ?? __('notifications.Unknown Doctor') }}
                                </p>
                                <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">
                                    📅 {{ \App\Services\ShamsiDateConverter::formatForDisplay($appointment->appointment_date) }} 
                                    at {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                                </p>
                                <p class="text-orange-600 dark:text-orange-400 text-xs font-medium mt-1">
                                    In {{ $this->getTimeUntilAppointment($appointment->appointment_date, $appointment->appointment_time) }}
                                </p>
                            </div>
                            <div class="flex flex-col gap-1 ml-2">
                                <a href="{{ route('patients.show', $appointment->patient_id) }}" 
                                   class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-xs">
                                    {{ __('notifications.View') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                        <div class="text-2xl mb-2">⏰</div>
                        <p>{{ __('appointment.no_appointments_in_next_24_hours') }}</p>
                    </div>
                @endforelse
            </div>
            <div class="px-4 py-2 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600 text-center">
                <a href="{{ route('appointment-reminders.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-xs">
                    {{ __('appointment.view_all_reminders') }}
                    @if($reminderCount > 5)
                        ({{ $reminderCount - 5 }} more)
                    @endif
                </a>
            </div>
        </div>
    </div>
@else
    <!-- Full Page Version -->
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-200">
                {{ __('appointment.appointment_reminders') }}
            </h1>
            <button wire:click="loadUpcomingAppointments" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600">
                {{ __('appointment.refresh') }}
            </button>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-orange-100 dark:bg-orange-900">
                        <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('appointment.next_24_hours') }}</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-gray-200">{{ $reminderCount }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('appointment.today') }}</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-gray-200">
                            {{ $upcomingAppointments->filter(function($apt) { return \Carbon\Carbon::parse($apt->appointment_date)->isToday(); })->count() }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 dark:bg-green-900">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('appointment.tomorrow') }}</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-gray-200">
                            {{ $upcomingAppointments->filter(function($apt) { return \Carbon\Carbon::parse($apt->appointment_date)->isTomorrow(); })->count() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appointments List -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-200">
                    {{ __('Upcoming Appointments') }}
                </h2>
            </div>
            
            @if($upcomingAppointments->count() > 0)
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($upcomingAppointments as $appointment)
                        <div class="px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-200">
                                            {{ $appointment->patient->full_name ?? __('notifications.Unknown Patient') }}
                                        </p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            Dr. {{ $appointment->dentist->name ?? __('notifications.Unknown Doctor') }}
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-4">
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-200">
                                            {{ \App\Services\ShamsiDateConverter::formatForDisplay($appointment->appointment_date) }}
                                        </p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                                        </p>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-orange-600 dark:text-orange-400">
                                            In {{ $this->getTimeUntilAppointment($appointment->appointment_date, $appointment->appointment_time) }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            Status: {{ ucfirst($appointment->status) }}
                                        </p>
                                    </div>
                                    
                                    <div class="flex space-x-2">
                                        <a href="{{ route('patients.show', $appointment->patient_id) }}" 
                                           class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                            View Patient
                                        </a>
                                        
                                        @if($appointment->status !== 'completed')
                                            <button wire:click="markAsCompleted({{ $appointment->id }})"
                                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                                                Mark Complete
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-200">{{ __('No upcoming appointments') }}</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('No appointments scheduled for the next 24 hours.') }}</p>
                </div>
            @endif
        </div>
    </div>
@endif