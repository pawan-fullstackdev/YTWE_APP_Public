<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ZoomMeeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeetingController extends Controller
{
    /**
     * Display user's meetings
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $filter = $request->get('filter', 'upcoming');

        // Base query: meetings where the user is a registrant, with user-specific registrant + attendance + recordings
        $query = ZoomMeeting::whereHas('registrants', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with([
            'registrants' => function($q) use ($user) {
                $q->where('user_id', $user->id);
            },
            'attendances' => function($q) use ($user) {
                $q->where('user_id', $user->id);
            },
            'recordings',
        ]);
        
        // Use UTC for database comparison (start_time is stored in UTC)
        $nowUtc = now()->setTimezone('UTC');
        
        if ($filter === 'upcoming') {
            $query->where('start_time', '>', $nowUtc)
                  ->orderBy('start_time', 'asc');
        } elseif ($filter === 'past') {
            $query->where('start_time', '<', $nowUtc)
                  ->orderBy('start_time', 'desc');
        } else {
            $query->orderBy('start_time', 'desc');
        }
        
        $meetings = $query->paginate(10);

        // Mark meetings that were missed in the last 24 hours (ended, user has no attendance)
        $meetings->getCollection()->transform(function (ZoomMeeting $meeting) use ($user) {
            $endTime = $meeting->start_time->copy()->addMinutes($meeting->duration);
            $hasAttendance = $meeting->attendances->where('user_id', $user->id)->isNotEmpty();

            $meeting->is_missed_last_24h = !$hasAttendance
                && $endTime->isPast()
                && now()->diffInHours($endTime) <= 24;

            return $meeting;
        });
        
        // Statistics - use UTC for database comparison
        $stats = [
            'total' => ZoomMeeting::whereHas('registrants', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count(),
            'upcoming' => ZoomMeeting::whereHas('registrants', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('start_time', '>', $nowUtc)->count(),
            'past' => ZoomMeeting::whereHas('registrants', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('start_time', '<', $nowUtc)->count(),
        ];
        
        return view('user.meetings.index', compact('meetings', 'stats', 'filter'));
    }
    
    /**
     * Show meeting details
     */
    public function show(ZoomMeeting $meeting)
    {
        $user = Auth::user();
        
        // Check if user is registered for this meeting
        $isRegistered = $meeting->registrants()
            ->where('user_id', $user->id)
            ->exists();
        
        if (!$isRegistered) {
            return redirect()->route('user.meetings.index')
                ->with('error', 'You are not registered for this meeting.');
        }
        
        $registrant = $meeting->registrants()
            ->where('user_id', $user->id)
            ->first();
        
        $attendance = $meeting->attendances()
            ->where('user_id', $user->id)
            ->first();
        
        return view('user.meetings.show', compact('meeting', 'registrant', 'attendance'));
    }
}
