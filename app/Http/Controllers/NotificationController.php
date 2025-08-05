<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Setting;

class NotificationController extends Controller
{
    /**
     * Display notifications page
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $query = auth()->user()->notifications();
        
        if ($filter === 'unread') {
            $query = auth()->user()->unreadNotifications();
        } elseif ($filter === 'read') {
            $query = auth()->user()->readNotifications();
        }
        
        $notifications = $query->latest()->paginate(20);
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        
        return view('livewire.notifications', [
            'notifications' => $notifications,
            'calendar_type' => $calendar_type,
            'unreadCount' => auth()->user()->unreadNotifications()->count(),
            'totalCount' => auth()->user()->notifications()->count(),
            'filter' => $filter,
        ]);
    }
    /**
     * Mark a single notification as read
     */
    public function markAsRead(Request $request, string $id): JsonResponse
    {
        try {
            $notification = auth()->user()->notifications()->find($id);

            if ($notification && !$notification->read_at) {
                $notification->markAsRead();

                return response()->json(['success' => true]);
            }

            return response()->json(['success' => false, 'message' => 'Notification not found or already read'], 404);
        } catch (\Exception $e) {
            \Log::error('Error marking notification as read: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error marking notification as read'], 500);
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        try {
            $unreadNotifications = auth()->user()->unreadNotifications;
            foreach ($unreadNotifications as $notification) {
                $notification->markAsRead();
            }

            return response()->json(['success' => true, 'message' => 'All notifications marked as read']);
        } catch (\Exception $e) {
            \Log::error('Error marking all notifications as read: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Error marking notifications as read'], 500);
        }
    }

    /**
     * Delete a single notification
     */
    public function deleteNotification(Request $request, string $id): JsonResponse
    {
        try {
            $notification = auth()->user()->notifications()->find($id);

            if ($notification) {
                $notification->delete();

                return response()->json(['success' => true, 'message' => 'Notification deleted successfully']);
            }

            return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
        } catch (\Exception $e) {
            \Log::error('Error deleting notification: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error deleting notification'], 500);
        }
    }
}
