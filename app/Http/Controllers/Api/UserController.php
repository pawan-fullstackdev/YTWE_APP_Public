<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Get all users (Admin only)
     */
    public function index(Request $request)
    {
        try {
            // Check if user is admin
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.',
                ], 403);
            }

            // Get all users with their subscriptions
            $users = User::with(['subscription.plan'])
                ->select('id', 'name', 'email', 'phone', 'city', 'role', 'active', 'created_at', 'updated_at')
                ->orderBy('created_at', 'desc')
                ->get();

            // Calculate stats
            $stats = [
                'total_users' => $users->count(),
                'active_users' => $users->where('active', true)->count(),
                'instructors' => $users->where('role', 'instructor')->count(),
                'admins' => $users->where('role', 'admin')->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $users,
                'stats' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch users: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get single user details
     */
    public function show(Request $request, $id)
    {
        try {
            // Check if user is admin or viewing their own profile
            if ($request->user()->role !== 'admin' && $request->user()->id != $id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized.',
                ], 403);
            }

            $user = User::with(['subscription.plan'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $user,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }
    }

    /**
     * Create new user (Admin only)
     */
    public function store(Request $request)
    {
        try {
            // Check if user is admin
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.',
                ], 403);
            }

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
                'phone' => 'nullable|string|max:20',
                'city' => 'nullable|string|max:100',
                'role' => 'required|in:user,instructor,admin',
                'active' => 'boolean',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'city' => $request->city,
                'role' => $request->role,
                'active' => $request->active ?? true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'User created successfully.',
                'data' => $user,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create user: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update user (Admin only)
     */
    public function update(Request $request, $id)
    {
        try {
            // Check if user is admin
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.',
                ], 403);
            }

            $user = User::findOrFail($id);

            $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
                'password' => 'sometimes|nullable|string|min:8',
                'phone' => 'nullable|string|max:20',
                'city' => 'nullable|string|max:100',
                'role' => 'sometimes|required|in:user,instructor,admin',
                'active' => 'boolean',
            ]);

            $data = $request->only(['name', 'email', 'phone', 'city', 'role', 'active']);
            
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            return response()->json([
                'success' => true,
                'message' => 'User updated successfully.',
                'data' => $user,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete user (Admin only)
     */
    public function destroy(Request $request, $id)
    {
        try {
            // Check if user is admin
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.',
                ], 403);
            }

            // Prevent deleting self
            if ($request->user()->id == $id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot delete your own account.',
                ], 400);
            }

            $user = User::findOrFail($id);
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get user dashboard data (for regular users)
     */
    public function dashboard(Request $request)
    {
        try {
            $user = $request->user();
            
            // Get active subscription
            $activeSubscription = $user->subscriptions()
                ->where('status', 'active')
                ->where(function ($query) {
                    $query->whereNull('valid_until')
                        ->orWhere('valid_until', '>=', now());
                })
                ->where('remaining_sessions', '>', 0)
                ->with('plan')
                ->orderByDesc('activated_at')
                ->orderByDesc('created_at')
                ->first();

            // Get upcoming meetings (next 5)
            $upcomingMeetings = \App\Models\ZoomMeeting::whereRaw("DATE_ADD(start_time, INTERVAL duration MINUTE) > ?", [now()->timezone('UTC')])
                ->whereHas('registrants', function($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->orderBy('start_time', 'asc')
                ->take(5)
                ->get()
                ->map(function($meeting) {
                    return [
                        'id' => $meeting->id,
                        'topic' => $meeting->topic,
                        'start_time' => $meeting->start_time->timezone('Asia/Kolkata')->toIso8601String(),
                        'duration' => $meeting->duration,
                        'join_url' => $meeting->join_url,
                        'password' => $meeting->password,
                        'status' => $meeting->status,
                    ];
                });

            // Calculate statistics
            $totalAttended = \App\Models\MeetingAttendance::where('user_id', $user->id)
                ->where('status', 'joined')
                ->count();

            $totalHours = round(\App\Models\MeetingAttendance::where('user_id', $user->id)
                ->where('status', 'joined')
                ->sum('duration') / 60, 1);

            $thisMonthAttended = \App\Models\MeetingAttendance::where('user_id', $user->id)
                ->where('status', 'joined')
                ->whereMonth('join_time', now()->month)
                ->count();

            // Calculate attendance rate
            $totalInvited = \App\Models\ZoomMeeting::whereHas('registrants', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->where('start_time', '<', now())->count();
            
            $attendanceRate = $totalInvited > 0 ? round(($totalAttended / $totalInvited) * 100) : 0;

            // Calculate current streak
            $currentStreak = $this->calculateCurrentStreak($user->id);

            $stats = [
                'total_attended' => $totalAttended,
                'total_hours' => $totalHours,
                'this_month_attended' => $thisMonthAttended,
                'attendance_rate' => $attendanceRate,
                'current_streak' => $currentStreak,
                'sessions_left' => $activeSubscription ? $activeSubscription->remaining_sessions : 0,
                'valid_until' => $activeSubscription && $activeSubscription->valid_until 
                    ? $activeSubscription->valid_until->timezone('Asia/Kolkata')->toIso8601String() 
                    : null,
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone,
                        'role' => $user->role,
                    ],
                    'subscription' => $activeSubscription ? [
                        'id' => $activeSubscription->id,
                        'plan_name' => $activeSubscription->plan->name,
                        'remaining_sessions' => $activeSubscription->remaining_sessions,
                        'total_sessions' => $activeSubscription->plan->sessions,
                        'valid_until' => $activeSubscription->valid_until 
                            ? $activeSubscription->valid_until->timezone('Asia/Kolkata')->toIso8601String() 
                            : null,
                        'status' => $activeSubscription->status,
                    ] : null,
                    'upcoming_meetings' => $upcomingMeetings,
                    'stats' => $stats,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch dashboard data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Calculate current attendance streak (consecutive days)
     */
    private function calculateCurrentStreak($userId)
    {
        $attendances = \App\Models\MeetingAttendance::where('user_id', $userId)
            ->where('status', 'joined')
            ->where('join_time', '>=', now()->subDays(30))
            ->orderBy('join_time', 'desc')
            ->get()
            ->groupBy(function($date) {
                return \Carbon\Carbon::parse($date->join_time)->format('Y-m-d');
            });

        if ($attendances->isEmpty()) {
            return 0;
        }

        $streak = 0;
        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');
        
        if (!$attendances->has($today) && !$attendances->has($yesterday)) {
            return 0;
        }

        $currentDate = $attendances->has($today) ? now() : now()->subDay();

        while ($attendances->has($currentDate->format('Y-m-d'))) {
            $streak++;
            $currentDate->subDay();
        }

        return $streak;
    }

    /**
     * Toggle user active status (Admin only)
     */
    public function toggleActive(Request $request, $id)
    {
        try {
            // Check if user is admin
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.',
                ], 403);
            }

            $user = User::findOrFail($id);
            $user->active = !$user->active;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'User status updated successfully.',
                'data' => $user,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user status: ' . $e->getMessage(),
            ], 500);
        }
    }
}
