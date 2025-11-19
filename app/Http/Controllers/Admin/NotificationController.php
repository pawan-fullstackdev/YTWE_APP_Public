<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display admin notifications.
     */
    public function index()
    {
        $admin = Auth::user();

        $notifications = $admin->notifications()->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(string $id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return back()->with('success', 'Notification marked as read');
    }

    /**
     * Mark all unread notifications as read.
     */
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read');
    }

    public function summary(): JsonResponse
    {
        $admin = Auth::user();

        $unreadCount = $admin->unreadNotifications()->count();

        $latest = $admin->notifications()
            ->latest()
            ->limit(5)
            ->get(['id', 'data', 'created_at', 'read_at']);

        return response()->json([
            'unread_count' => $unreadCount,
            'latest' => $latest->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->data['title'] ?? 'Notification',
                    'body' => $notification->data['body'] ?? null,
                    'created_at' => $notification->created_at->toDateTimeString(),
                    'created_human' => $notification->created_at->diffForHumans(),
                    'read_at' => optional($notification->read_at)?->toDateTimeString(),
                ];
            }),
        ]);
    }
}
