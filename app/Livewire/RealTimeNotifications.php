<?php

namespace App\Livewire;

use App\Models\Setting;
use App\Services\ShamsiDateConverter;
use Livewire\Attributes\On;
use Livewire\Component;

class RealTimeNotifications extends Component
{
    public $notifications = [];

    public $unreadCount = 0;

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $this->notifications = auth()->user()
            ->unreadNotifications()
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'data' => $notification->data,
                    'created_at' => $notification->created_at->toDateTimeString(),
                ];
            })
            ->toArray();

        $this->unreadCount = auth()->user()->unreadNotifications()->count();
    }

    #[On('appointment-created')]
    public function refreshNotifications($data)
    {
        // Reload notifications when a new appointment is created
        $this->loadNotifications();

        // Show browser notification
        $this->dispatch('show-browser-notification', [
            'title' => 'New Appointment',
            'body' => "New appointment for {$data['patient_name']} with Dr. {$data['dentist_name']}",
            'icon' => '/favicon.ico',
        ]);
    }

    public function markAsRead($notificationId)
    {
        $notification = auth()->user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            $this->loadNotifications();
        }
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
        $this->loadNotifications();
    }

    public function render()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        
        return view('livewire.real-time-notifications', [
            'calendar_type' => $calendar_type,
        ]);
    }
}
