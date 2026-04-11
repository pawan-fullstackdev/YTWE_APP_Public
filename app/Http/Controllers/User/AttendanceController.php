<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\MeetingAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display user's attendance history
     */
    /**
     * Display user's session usage history (Attendance + Recordings)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Fetch Redemptions (Usage History)
        $query = \App\Models\SubscriptionRedemption::where('user_id', $user->id)
            ->with(['subscription.plan'])
            ->orderBy('created_at', 'desc');

        // Filter: Search (Meeting ID or Topic)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('meta->meeting_id', 'like', "%{$search}%")
                  ->orWhere('meta->meeting_topic', 'like', "%{$search}%")
                  ->orWhere('meta->zoom_meeting_id', 'like', "%{$search}%") // legacy check
                  ->orWhere('source', 'like', "%{$search}%");
            });
        }

        // Filter: Type/Method
        if ($request->filled('type') && $request->type !== 'all') {
            if ($request->type === 'live') {
                $query->where('source', 'zoom_attendance');
            } elseif ($request->type === 'recording') {
                $query->where('source', 'recording_access');
            }
        }

        // Filter: Date Range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Legacy Month Filter (keep for backward compatibility if needed, or remove)
        if ($request->filled('month') && !$request->filled('from_date') && !$request->filled('to_date')) {
            $date = Carbon::parse($request->month);
            $query->whereYear('created_at', $date->year)
                  ->whereMonth('created_at', $date->month);
        }

        $redemptions = $query->paginate(15);
        $activeSubscription = $user->activeSubscription;

        // Calculate specific stats
        $stats = [
            'total_used' => \App\Models\SubscriptionRedemption::where('user_id', $user->id)->sum('sessions_used'),
            'attendance_count' => \App\Models\SubscriptionRedemption::where('user_id', $user->id)->where('source', 'zoom_attendance')->count(),
            'recording_count' => \App\Models\SubscriptionRedemption::where('user_id', $user->id)->where('source', 'recording_access')->count(),
            'balance' => $activeSubscription ? $activeSubscription->remaining_sessions : 0,
        ];
        
        return view('user.attendance.index', compact('redemptions', 'stats', 'activeSubscription'));
    }

}
