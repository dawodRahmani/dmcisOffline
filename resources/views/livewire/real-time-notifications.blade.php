<div>
    <!-- Notifications Dropdown -->
    <div class="relative">
        <button onclick="toggleDropdown('notifMenu')" class="relative px-2 py-2 sm:px-3 bg-gray-800 dark:bg-gray-700 hover:bg-gray-700 dark:hover:bg-gray-600 rounded-lg text-gray-200 dark:text-gray-300 text-sm sm:text-lg focus:outline-none">
            🔔
            @if($unreadCount > 0)
                <span class="absolute -top-1 ltr:-right-1 rtl:-left-1 bg-red-600 text-white rounded-full text-xs w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center">{{ $unreadCount }}</span>
            @endif
        </button>
        <div id="notifMenu" class="absolute ltr:right-0 rtl:left-0 mt-2 w-72 sm:w-80 bg-white dark:bg-gray-800 text-black dark:text-gray-200 rounded shadow-lg hidden z-50 ring-1 ring-black ring-opacity-5 dark:ring-gray-700">
            <div class="px-4 py-2 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                <div class="flex justify-between items-center">
                    <h3 class="font-semibold text-sm">{{ __('notifications.Notifications') }}</h3>
                    @if($unreadCount > 0)
                        <button wire:click="markAllAsRead" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-xs">
                            {{ __('notifications.Mark all read') }}
                        </button>
                    @endif
                </div>
            </div>
            <div class="max-h-96 overflow-y-auto">
                @forelse($notifications as $notification)
                    <div class="px-4 py-3 text-sm border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="text-gray-900 dark:text-gray-100 font-medium">{{ $notification['data']['message'] ?? '' }}</p>
                                @if(isset($notification['data']['date']) && isset($notification['data']['time']))
                                    <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">
                                        📅 {{ \App\Services\ShamsiDateConverter::formatForDisplay(\Carbon\Carbon::parse($notification['data']['date'])->format('Y-m-d'), $calendar_type) }} at {{ \Carbon\Carbon::parse($notification['data']['time'])->format('g:i A') }}
                                    </p>
                                @endif
                                <p class="text-gray-400 dark:text-gray-500 text-xs mt-1">
                                    {{ \Carbon\Carbon::parse($notification['created_at'])->diffForHumans() }}
                                </p>
                            </div>
                            <button wire:click="markAsRead('{{ $notification['id'] }}')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 ms-2">
                                ×
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                        <div class="text-2xl mb-2">🔔</div>
                        <p>{{ __('notifications.No new notifications') }}</p>
                    </div>
                @endforelse
            </div>
            <div class="px-4 py-2 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600 text-center">
                <a href="{{ route('notifications.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-xs">
                    {{ __('notifications.View all notifications') }}
                    @if($unreadCount > 10)
                        ({{ $unreadCount - 10 }} more)
                    @endif
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Request browser notification permission
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }

        // Listen for browser notification events
        Livewire.on('show-browser-notification', (event) => {
            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification(event[0].title, {
                    body: event[0].body,
                    icon: event[0].icon,
                    tag: 'appointment-notification'
                });
            }
        });

        // Auto-refresh notifications every 30 seconds as fallback
        setInterval(() => {
            Livewire.find('{{ $this->getId() }}').call('loadNotifications');
        }, 30000);
    });
</script>
@endpush