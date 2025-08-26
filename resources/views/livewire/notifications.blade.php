@extends('admin.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">{{ __('Notifications') }}</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">
                {{ $totalCount }} {{ __('total') }}, {{ $unreadCount }} {{ __('unread') }}
            </p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <!-- Filter Buttons -->
            <div class="flex bg-gray-100 dark:bg-gray-700 rounded-lg p-1">
                <a href="{{ route('notifications.index', ['filter' => 'all']) }}" 
                   class="px-3 py-1.5 text-sm rounded-md transition-colors {{ $filter === 'all' ? 'bg-white dark:bg-gray-600 shadow text-gray-900 dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">
                    {{ __('All') }} ({{ $totalCount }})
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" 
                   class="px-3 py-1.5 text-sm rounded-md transition-colors {{ $filter === 'unread' ? 'bg-white dark:bg-gray-600 shadow text-gray-900 dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">
                    {{ __('Unread') }} ({{ $unreadCount }})
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'read']) }}" 
                   class="px-3 py-1.5 text-sm rounded-md transition-colors {{ $filter === 'read' ? 'bg-white dark:bg-gray-600 shadow text-gray-900 dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">
                    {{ __('Read') }} ({{ $totalCount - $unreadCount }})
                </a>
            </div>
            
            <!-- Action Buttons -->
            @if($unreadCount > 0)
                <button onclick="markAllAsRead()" 
                        class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    {{ __('Mark All Read') }}
                </button>
            @endif
            
        </div>
    </div>

    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-200 px-4 py-3 rounded-lg mb-6">
            {{ session('message') }}
        </div>
    @endif

    <!-- Notifications List -->
    <div class="space-y-2">
        @forelse($notifications as $notification)
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg {{ $notification->read_at ? 'bg-gray-50 dark:bg-gray-900' : 'bg-white dark:bg-gray-800' }} transition-colors">
                <div class="p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                @if(!$notification->read_at)
                                    <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                @endif
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                                @if($notification->read_at)
                                    <span class="text-xs text-green-600 dark:text-green-400">✓ {{ __('Read') }}</span>
                                @endif
                            </div>
                            
                            <p class="text-gray-900 dark:text-gray-100 font-medium mb-2">
                                {{ $notification->data['message'] ?? '' }}
                            </p>
                            
                            @if(isset($notification->data['date']) && isset($notification->data['time']))
                                <div class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400">
                                    <span class="flex items-center gap-1">
                                        📅 {{ \App\Services\ShamsiDateConverter::formatForDisplay(\Carbon\Carbon::parse($notification->data['date'])->format('Y-m-d'), $calendar_type) }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        🕒 {{ \Carbon\Carbon::parse($notification->data['time'])->format('g:i A') }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex items-center gap-2 ml-4">
                            @if(!$notification->read_at)
                                <button onclick="markAsRead('{{ $notification->id }}')" 
                                        class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm px-3 py-1 rounded hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors">
                                    {{ __('Mark Read') }}
                                </button>
                            @endif
                            <button onclick="deleteNotification('{{ $notification->id }}')"
                                    class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 text-sm px-3 py-1 rounded hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                {{ __('Delete') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <div class="text-6xl mb-4">🔔</div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">
                    @if($filter === 'unread')
                        {{ __('No unread notifications') }}
                    @elseif($filter === 'read')
                        {{ __('No read notifications') }}
                    @else
                        {{ __('No notifications') }}
                    @endif
                </h3>
                <p class="text-gray-500 dark:text-gray-400">
                    {{ __('You\'ll see notifications about appointments and other activities here.') }}
                </p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($notifications->hasPages())
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

<script>
    function markAllAsRead() {
        console.log('Marking all notifications as read');
        fetch('/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                window.location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to mark all as read'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Network error occurred');
        });
    }

    function markAsRead(notificationId) {
        console.log('Marking notification as read:', notificationId);
        fetch(`/notifications/${notificationId}/read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                window.location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to mark as read'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Network error occurred');
        });
    }

    function deleteNotification(notificationId) {
        if (confirm('{{ __('Are you sure you want to delete this notification?') }}')) {
            console.log('Deleting notification:', notificationId);
            fetch(`/notifications/${notificationId}/delete`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                console.log('Delete response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Delete response data:', data);
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to delete notification'));
                }
            })
            .catch(error => {
                console.error('Delete error:', error);
                alert('Network error occurred while deleting');
            });
        }
    }
</script>

</div>
@endsection