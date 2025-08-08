<?php

namespace App\Livewire;

use App\Models\Setting;
use Livewire\Component;
use Livewire\WithPagination;

class Notifications extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $filter = 'all'; // all, unread, read

    public function markAsRead($notificationId)
    {
        $notification = auth()->user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            $this->dispatch('notification-updated');
        }
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
        $this->dispatch('notification-updated');
        session()->flash('message', __('messages.all_notifications_marked_read'));
    }

    public function deleteNotification($notificationId)
    {
        $notification = auth()->user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->delete();
            $this->dispatch('notification-updated');
            session()->flash('message', __('messages.notification_deleted'));
        }
    }

    public function deleteAllRead()
    {
        auth()->user()->readNotifications()->delete();
        $this->dispatch('notification-updated');
        session()->flash('message', __('messages.all_read_notifications_deleted'));
    }

    public function updatedFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = auth()->user()->notifications();

        if ($this->filter === 'unread') {
            $query = auth()->user()->unreadNotifications();
        } elseif ($this->filter === 'read') {
            $query = auth()->user()->readNotifications();
        }

        $notifications = $query->latest()->paginate(20);
        $calendar_type = Setting::first()->calendar_type ?? 'AD';

        return view('livewire.notifications', [
            'notifications' => $notifications,
            'calendar_type' => $calendar_type,
            'unreadCount' => auth()->user()->unreadNotifications()->count(),
            'totalCount' => auth()->user()->notifications()->count(),
        ]);
    }
}
