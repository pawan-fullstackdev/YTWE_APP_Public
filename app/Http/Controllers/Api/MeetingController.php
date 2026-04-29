<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ZoomMeeting;
use App\Models\MeetingAttendance;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    /**
     * Get all meetings (Admin)
     */
    public function index(Request $request)
    {
        $query = ZoomMeeting::with('creator');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($builder) use ($search) {
                $builder->where('topic', 'like', "%{$search}%")
                    ->orWhere('meeting_id', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'upcoming') {
                $query->upcoming();
            } elseif ($status === 'past') {
                $query->past();
            }
        }

        $meetings = $query->orderBy('start_time', 'desc')->paginate(50);

        // Calculate stats
        $totalMeetings = ZoomMeeting::count();
        $upcomingMeetings = ZoomMeeting::upcoming()->count();
        $completedMeetings = ZoomMeeting::past()->count();
        $totalParticipants = ZoomMeeting::sum('participants_count') ?? 0;

        return response()->json([
            'success' => true,
            'data' => $meetings->items(),
            'stats' => [
                'total_meetings' => $totalMeetings,
                'upcoming_meetings' => $upcomingMeetings,
                'completed_meetings' => $completedMeetings,
                'total_participants' => $totalParticipants,
            ],
            'pagination' => [
                'current_page' => $meetings->currentPage(),
                'last_page' => $meetings->lastPage(),
                'per_page' => $meetings->perPage(),
                'total' => $meetings->total(),
            ],
        ]);
    }

    /**
     * Create a new meeting (Admin)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'topic' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'duration' => 'required|string',
            'type' => 'required|in:one-time,recurring',
            'require_registration' => 'boolean',
            'auto_invite_subscribers' => 'boolean',
            'guest_emails' => 'nullable|string',
        ]);

        // Parse duration
        $durationMinutes = $this->parseDuration($validated['duration']);

        // Create meeting (this would integrate with Zoom API in production)
        $meeting = ZoomMeeting::create([
            'meeting_id' => 'MTG' . time() . rand(1000, 9999),
            'topic' => $validated['topic'],
            'description' => $validated['description'] ?? null,
            'start_time' => $validated['start_time'],
            'duration' => $durationMinutes,
            'timezone' => 'Asia/Kolkata',
            'password' => rand(100000, 999999),
            'join_url' => 'https://zoom.us/j/' . rand(1000000000, 9999999999),
            'start_url' => 'https://zoom.us/s/' . rand(1000000000, 9999999999),
            'created_by' => $request->user()->id,
            'type' => $validated['type'] === 'recurring' ? 'recurring' : 'scheduled',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Meeting created successfully',
            'data' => $meeting,
        ], 201);
    }

    /**
     * Parse duration string to minutes
     */
    private function parseDuration($duration)
    {
        $duration = strtolower($duration);
        
        if (strpos($duration, 'hour') !== false || strpos($duration, 'hr') !== false) {
            preg_match('/(\d+)/', $duration, $matches);
            $hours = isset($matches[1]) ? (int)$matches[1] : 1;
            
            // Check for additional minutes
            if (strpos($duration, '30') !== false) {
                return ($hours * 60) + 30;
            }
            return $hours * 60;
        }
        
        // Default to minutes
        preg_match('/(\d+)/', $duration, $matches);
        return isset($matches[1]) ? (int)$matches[1] : 45;
    }

    /**
     * Get upcoming meetings
     */
    public function upcoming(Request $request)
    {
        $meetings = ZoomMeeting::upcoming()
            ->with('creator')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $meetings
        ]);
    }

    /**
     * Get past meetings
     */
    public function past(Request $request)
    {
        $meetings = ZoomMeeting::past()
            ->with('creator')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $meetings
        ]);
    }

    /**
     * Get today's meetings
     */
    public function today(Request $request)
    {
        $meetings = ZoomMeeting::today()
            ->with('creator')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $meetings
        ]);
    }

    /**
     * Get meeting details
     */
    public function show($id)
    {
        $meeting = ZoomMeeting::with(['creator', 'registrants', 'recordings'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $meeting
        ]);
    }

    /**
     * Get user's attendance history
     */
    public function attendance(Request $request)
    {
        $attendances = MeetingAttendance::where('user_id', $request->user()->id)
            ->with('zoomMeeting')
            ->orderBy('join_time', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $attendances
        ]);
    }

    /**
     * Get join URL for a meeting
     */
    public function joinUrl(Request $request, $id)
    {
        $meeting = ZoomMeeting::findOrFail($id);
        
        // Check if user has active subscription
        $subscription = $request->user()->activeSubscription;
        
        if (!$subscription || $subscription->remaining_sessions <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'You need an active subscription to join meetings'
            ], 403);
        }

        // Get or create registrant
        $registrant = $meeting->registrants()
            ->where('email', $request->user()->email)
            ->first();

        if (!$registrant) {
            return response()->json([
                'success' => false,
                'message' => 'You are not registered for this meeting'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'join_url' => $registrant->join_url,
                'meeting_id' => $meeting->meeting_id,
                'password' => $meeting->password,
                'start_time' => $meeting->start_time,
                'duration' => $meeting->duration,
            ]
        ]);
    }

    /**
     * Get user's meeting statistics
     */
    public function statistics(Request $request)
    {
        $user = $request->user();
        
        $totalAttended = MeetingAttendance::where('user_id', $user->id)->count();
        $thisMonth = MeetingAttendance::where('user_id', $user->id)
            ->whereMonth('join_time', now()->month)
            ->count();
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_classes_attended' => $totalAttended,
                'classes_this_month' => $thisMonth,
                'current_streak' => $user->current_streak,
                'max_streak' => $user->max_streak,
            ]
        ]);
    }
}
