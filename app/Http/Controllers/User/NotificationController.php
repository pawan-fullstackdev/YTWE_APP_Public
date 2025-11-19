<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Support\SubscriptionNoticeBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display user's notifications
     */
    public function index()
    {
        $user = Auth::user();
        $notice = SubscriptionNoticeBuilder::buildFor($user, [
            'suppress_acknowledged' => false,
        ]);

        if ($user->unreadNotifications->isNotEmpty()) {
            $user->unreadNotifications->markAsRead();
        }

        session(['subscription_notices_acknowledged' => true]);

        $notifications = $user->notifications()->paginate(20);

        return view('user.notifications.index', [
            'notifications' => $notifications,
            'syntheticNotifications' => $notice['notifications'],
            'subscriptionNotice' => $notice,
        ]);
    }
    
    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        
        return back()->with('success', 'Notification marked as read');
    }
    
    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        
        return back()->with('success', 'All notifications marked as read');
    }

    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();

        $unreadCount = $user->unreadNotifications()->count();

        $latestNotifications = $user->notifications()
            ->latest()
            ->limit(5)
            ->get(['id', 'data', 'created_at', 'read_at']);

        return response()->json([
            'unread_count' => $unreadCount,
            'latest' => $latestNotifications->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->data['title'] ?? 'Notification',
                    'body' => $notification->data['body'] ?? null,
                    'read_at' => optional($notification->read_at)?->toDateTimeString(),
                    'created_at' => $notification->created_at->toDateTimeString(),
                    'created_human' => $notification->created_at->diffForHumans(),
                ];
            }),
        ]);
    }
}
