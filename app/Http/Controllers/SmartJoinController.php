<?php

namespace App\Http\Controllers;

use App\Models\ZoomMeeting;
use App\Models\ZoomMeetingRegistrant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SmartJoinController extends Controller
{
    /**
     * Universal join link - finds user's registration for upcoming meeting
     * Share this link on WhatsApp: https://app.yogatimewithprachi.com/class/join
     */
    /**
     * Universal join link - finds user's registration for upcoming meeting
     * Share this link on WhatsApp: https://app.yogatimewithprachi.com/class/join
     */
    public function joinNextClass(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            // Redirect to login with return URL
            return redirect()->route('login', ['redirect' => route('class.join')]);
        }

        // Find upcoming meetings where user is registered
        // IMPORTANT: Database stores start_time in UTC
        $nowUtc = Carbon::now('UTC');
        
        Log::info('Smart Join: Looking for meetings', [
            'user_id' => $user->id,
            'email' => $user->email,
            'now_utc' => $nowUtc->toDateTimeString(),
        ]);

        // Check by user_id OR email (case-insensitive)
        $registrants = ZoomMeetingRegistrant::where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhereRaw('LOWER(email) = ?', [strtolower($user->email)]);
            })
            ->where('status', 'registered')
            ->whereHas('meeting', function ($query) use ($nowUtc) {
                // Look for meetings starting in the future OR started recently (ongoing)
                // We assume a class won't last more than 3 hours, so look back 3 hours
                $query->where('start_time', '>=', $nowUtc->copy()->subHours(3))
                      ->where('status', '!=', 'ended');
            })
            ->with('meeting')
            ->get()
            ->sortBy(function($reg) {
                return $reg->meeting->start_time;
            });

        // 1. Check for immediate Auto-Redirect
        // Criteria: The NEAREST meeting starts within 30 mins OR is already started (ongoing)
        $nextRegistrant = $registrants->first();

        if ($nextRegistrant) {
            $meeting = $nextRegistrant->meeting;
            $startTime = Carbon::parse($meeting->start_time); // Ensure Carbon instance (UTC)
            $duration = $meeting->duration ?? 60; // Default to 60 mins if null
            
            // Calculate strict windows
            // Open: 30 mins before start
            $windowOpen = $startTime->copy()->subMinutes(30);
            // Close: Start + Duration + 15 mins buffer (for late exits)
            $windowClose = $startTime->copy()->addMinutes($duration + 15);
            
            // Logic: Is Now inside the [Open, Close] interval?
            $isJoinWindowOpen = $nowUtc->between($windowOpen, $windowClose);

            if ($isJoinWindowOpen) {
                $joinUrl = $nextRegistrant->personalized_join_url 
                    ?? $nextRegistrant->join_url 
                    ?? $meeting->join_url;

                if ($joinUrl) {
                     Log::info('Smart Join: User redirected to meeting (Auto)', [
                        'user_id' => $user->id,
                        'meeting_id' => $meeting->id,
                        'topic' => $meeting->topic,
                        'reason' => 'Within active class window'
                    ]);
                    return redirect()->away($joinUrl);
                }
            }
        }

        // 2. If no immediate redirect, Show List of Upcoming Meetings
        Log::info('Smart Join: No immediate joinable meeting, showing list', [
            'user_id' => $user->id,
            'count' => $registrants->count(),
        ]);

        return $this->noMeetingFound($user, $registrants);
    }

    /**
     * Join a specific meeting by ID
     * URL: https://app.yogatimewithprachi.com/meeting/{id}/join
     */
    public function joinMeeting(Request $request, $meetingId)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login', ['redirect' => route('meeting.smart-join', $meetingId)]);
        }

        // Find user's registration for this specific meeting
        $registrant = ZoomMeetingRegistrant::where('user_id', $user->id)
            ->where('status', 'registered')
            ->where(function ($query) use ($meetingId) {
                $query->where('zoom_meeting_id', $meetingId)
                      ->orWhere('meeting_id', $meetingId);
            })
            ->with('meeting')
            ->first();

        if (!$registrant) {
            // Check if meeting exists
            $meeting = ZoomMeeting::where('id', $meetingId)
                ->orWhere('meeting_id', $meetingId)
                ->first();

            if ($meeting) {
                return $this->notRegistered($user, $meeting);
            }
            
            return $this->noMeetingFound($user);
        }

        $joinUrl = $registrant->personalized_join_url 
            ?? $registrant->join_url 
            ?? $registrant->meeting?->join_url;

        if (!$joinUrl) {
            return $this->noMeetingFound($user);
        }

        Log::info('Smart Join: User joined specific meeting', [
            'user_id' => $user->id,
            'meeting_id' => $meetingId,
        ]);

        return redirect()->away($joinUrl);
    }

    /**
     * No meeting found response (Shows list of upcoming)
     */
    protected function noMeetingFound($user, $upcomingRegistrants = null)
    {
        // If collection was passed, use it. If not (legacy calls), pass empty.
        $meetings = $upcomingRegistrants ?? collect([]);

        return response()->view('errors.no-meeting', [
            'user' => $user,
            'message' => 'No class is currently live. Here are your upcoming sessions.',
            'upcomingRegistrants' => $meetings,
        ], 200); // Always return 200 to ensure View is rendered and not intercepted by server 404 page
    }

    /**
     * User not registered for this meeting
     */
    protected function notRegistered($user, $meeting)
    {
        return response()->view('errors.not-registered', [
            'user' => $user,
            'meeting' => $meeting,
            'message' => 'You are not registered for this class. Please contact support if you believe this is an error.',
        ], 403);
    }
}
