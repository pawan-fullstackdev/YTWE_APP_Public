<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MeetingAttendance;
use App\Models\Plan;
use App\Models\PlanRequest;
use App\Models\Subscription;
use App\Models\User;
use App\Models\ZoomMeeting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard with all live stats.
     */
    public function index()
    {
        // All datetime comparisons use UTC since DB stores UTC
        $nowUtc   = Carbon::now('UTC');
        $todayUtc = Carbon::now('UTC')->startOfDay();

        // ── Key Metrics ──────────────────────────────────────────────────────
        $totalUsers = User::count();

        // Active subscriptions – uses scopeActive() which handles NULL valid_until
        $activeSubscriptions = Subscription::active()->count();

        // Total plans (what admin creates)
        $totalPlans = Plan::count();

        // Monthly Revenue – sum plan prices for subscriptions created this month
        $monthStart     = $nowUtc->copy()->startOfMonth();
        $monthEnd       = $nowUtc->copy()->endOfMonth();
        $monthlyRevenue = Subscription::join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->whereBetween('subscriptions.created_at', [$monthStart, $monthEnd])
            ->sum('plans.price');

        $pendingRequests = PlanRequest::where('status', 'pending')->count();

        // ── Zoom Meetings ────────────────────────────────────────────────────
        $totalMeetings    = ZoomMeeting::count();
        $upcomingMeetings = ZoomMeeting::where('start_time', '>', $nowUtc)->count();
        $todayMeetings    = ZoomMeeting::whereBetween('start_time', [
            $todayUtc,
            $todayUtc->copy()->endOfDay(),
        ])->count();

        // ── Today's Activity ─────────────────────────────────────────────────
        $todayStart      = $nowUtc->copy()->startOfDay();
        $todayEnd        = $nowUtc->copy()->endOfDay();
        $todayAttendance = MeetingAttendance::where('status', 'joined')
            ->whereBetween('join_time', [$todayStart, $todayEnd])
            ->count();

        // ── Expiring Subscriptions (next 7 days) ─────────────────────────────
        $expiringSoon = Subscription::where('status', 'active')
            ->whereNotNull('valid_until')
            ->where('valid_until', '>', $nowUtc)
            ->where('valid_until', '<=', $nowUtc->copy()->addDays(7))
            ->count();

        $unusedSessions = Subscription::where('status', 'active')
            ->whereNotNull('valid_until')
            ->where('valid_until', '<=', $nowUtc->copy()->addDays(7))
            ->where('remaining_sessions', '>', 0)
            ->count();

        // ── Attendance Stats ──────────────────────────────────────────────────
        $totalAttendance     = MeetingAttendance::where('status', 'joined')->count();
        $thisMonthAttendance = MeetingAttendance::where('status', 'joined')
            ->whereBetween('join_time', [$monthStart, $monthEnd])
            ->count();

        // ── Chart Data ────────────────────────────────────────────────────────
        $last7Days  = $this->buildAttendanceChart($nowUtc, 7);
        $last30Days = $this->buildAttendanceChart($nowUtc, 30);
        $last90Days = $this->buildAttendanceChart($nowUtc, 90);

        // ── Recent Meetings with Attendance ───────────────────────────────────
        $recentMeetingsWithAttendance = ZoomMeeting::withCount([
            'attendances as attended_count' => fn ($q) => $q->where('status', 'joined'),
        ])
            ->where('start_time', '<', $nowUtc)
            ->orderBy('start_time', 'desc')
            ->take(5)
            ->get();

        // ── Upcoming Meetings list ────────────────────────────────────────────
        $upcomingZoomMeetings = ZoomMeeting::where('start_time', '>', $nowUtc)
            ->orderBy('start_time')
            ->take(4)
            ->get();

        // ── Pending Plan Requests ─────────────────────────────────────────────
        $planRequests = PlanRequest::with(['user', 'plan'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // ── Recent Subscriptions ──────────────────────────────────────────────
        $recentSubscriptions = Subscription::with(['user', 'plan'])
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'totalUsers',
            'activeSubscriptions',
            'totalPlans',
            'monthlyRevenue',
            'pendingRequests',
            'totalMeetings',
            'upcomingMeetings',
            'todayMeetings',
            'todayAttendance',
            'expiringSoon',
            'unusedSessions',
            'totalAttendance',
            'thisMonthAttendance',
            'last7Days',
            'last30Days',
            'last90Days',
            'recentMeetingsWithAttendance',
            'upcomingZoomMeetings',
            'planRequests',
            'recentSubscriptions'
        ));
    }

    /**
     * AJAX endpoint – returns all dashboard stats as JSON for auto-refresh.
     * ADMIN ONLY - Returns system-wide statistics
     */
    public function stats(Request $request)
    {
        // Verify admin access
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.',
            ], 403);
        }

        $nowUtc      = Carbon::now('UTC');
        $monthStart  = $nowUtc->copy()->startOfMonth();
        $monthEnd    = $nowUtc->copy()->endOfMonth();
        $todayStart  = $nowUtc->copy()->startOfDay();
        $todayEnd    = $nowUtc->copy()->endOfDay();

        return response()->json([
            'success' => true,
            'data' => [
                'totalUsers'          => User::count(),
                'activeSubscriptions' => Subscription::active()->count(),
                'totalPlans'          => Plan::count(),
                'monthlyRevenue'      => Subscription::join('plans', 'subscriptions.plan_id', '=', 'plans.id')
                    ->whereBetween('subscriptions.created_at', [$monthStart, $monthEnd])
                    ->sum('plans.price'),
                'totalMeetings'       => ZoomMeeting::count(),
                'upcomingMeetings'    => ZoomMeeting::where('start_time', '>', $nowUtc)->count(),
                'todayMeetings'       => ZoomMeeting::whereBetween('start_time', [$todayStart, $todayEnd])->count(),
                'todayAttendance'     => MeetingAttendance::where('status', 'joined')
                    ->whereBetween('join_time', [$todayStart, $todayEnd])
                    ->count(),
                'pendingRequests'     => PlanRequest::where('status', 'pending')->count(),
                'expiringSoon'        => Subscription::where('status', 'active')
                    ->whereNotNull('valid_until')
                    ->where('valid_until', '>', $nowUtc)
                    ->where('valid_until', '<=', $nowUtc->copy()->addDays(7))
                    ->count(),
            ],
        ]);
    }

    /**
     * Build attendance chart data for the last N days.
     */
    private function buildAttendanceChart(Carbon $nowUtc, int $days): \Illuminate\Support\Collection
    {
        $data = collect();
        for ($i = $days - 1; $i >= 0; $i--) {
            $dayStart = $nowUtc->copy()->subDays($i)->startOfDay();
            $dayEnd   = $nowUtc->copy()->subDays($i)->endOfDay();
            $count    = MeetingAttendance::where('status', 'joined')
                ->whereBetween('join_time', [$dayStart, $dayEnd])
                ->count();
            $data->push(['date' => $dayStart->format('M d'), 'count' => $count]);
        }
        return $data;
    }
}
