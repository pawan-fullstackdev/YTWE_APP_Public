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
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = MeetingAttendance::where('user_id', $user->id)
            ->with('meeting');
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by date range
        if ($request->filled('month')) {
            $date = Carbon::parse($request->month);
            $query->whereYear('join_time', $date->year)
                  ->whereMonth('join_time', $date->month);
        }
        
        $attendances = $query->orderBy('join_time', 'desc')->paginate(15);
        
        // Calculate statistics
        $stats = [
            'total_attended' => MeetingAttendance::where('user_id', $user->id)
                ->where('status', 'joined')
                ->count(),
            'total_hours' => round(MeetingAttendance::where('user_id', $user->id)
                ->where('status', 'joined')
                ->sum('duration') / 60, 1),
            'this_month' => MeetingAttendance::where('user_id', $user->id)
                ->where('status', 'joined')
                ->whereMonth('join_time', now()->month)
                ->whereYear('join_time', now()->year)
                ->count(),
            'attendance_rate' => $this->calculateAttendanceRate($user->id),
        ];
        
        // Get monthly data for chart
        $monthlyData = $this->getMonthlyAttendance($user->id);
        
        return view('user.attendance.index', compact('attendances', 'stats', 'monthlyData'));
    }
    
    /**
     * Calculate attendance rate
     */
    private function calculateAttendanceRate($userId)
    {
        // ✅ FIXED - Use proper Eloquent query instead of DB::table with whereHas
        $totalInvited = \App\Models\ZoomMeetingRegistrant::where('user_id', $userId)
            ->whereHas('meeting', function($q) {
                $q->where('start_time', '<', now());
            })
            ->count();
        
        if ($totalInvited == 0) {
            return 0;
        }
        
        $totalAttended = MeetingAttendance::where('user_id', $userId)
            ->where('status', 'joined')
            ->count();
        
        return round(($totalAttended / $totalInvited) * 100);
    }
    
    /**
     * Get monthly attendance data for last 6 months
     */
    private function getMonthlyAttendance($userId)
    {
        $data = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = MeetingAttendance::where('user_id', $userId)
                ->where('status', 'joined')
                ->whereYear('join_time', $date->year)
                ->whereMonth('join_time', $date->month)
                ->count();
            
            $data[] = [
                'month' => $date->format('M Y'),
                'count' => $count
            ];
        }
        
        return $data;
    }
}
