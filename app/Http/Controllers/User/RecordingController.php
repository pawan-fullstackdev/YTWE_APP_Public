<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Recording;
use App\Models\RecordingAccess;
use App\Models\ZoomMeeting;
use App\Services\SubscriptionUsageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecordingController extends Controller
{
    protected SubscriptionUsageService $subscriptionUsageService;

    public function __construct(SubscriptionUsageService $subscriptionUsageService)
    {
        $this->subscriptionUsageService = $subscriptionUsageService;
    }

    public function request(Request $request, ZoomMeeting $meeting, Recording $recording)
    {
        $user = Auth::user();

        if ($recording->zoom_meeting_id !== $meeting->id) {
            return back()->with('error', 'Invalid recording for this meeting.');
        }

        $endTime = $meeting->start_time->copy()->addMinutes($meeting->duration);

        if (! $endTime->isPast() || now()->diffInHours($endTime) > 24) {
            return back()->with('error', 'Recording requests are only allowed within 24 hours after the meeting ends.');
        }

        $subscription = $user->subscription()
            ->where('status', 'active')
            ->where('remaining_sessions', '>', 0)
            ->where('valid_until', '>=', now())
            ->first();

        if (! $subscription) {
            return back()->with('error', 'You have no remaining sessions. Please renew or purchase a subscription.');
        }

        $existingAccess = RecordingAccess::where('recording_id', $recording->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingAccess) {
            return back()->with('error', 'You have already requested access to this recording.');
        }

        $this->subscriptionUsageService->consumeSessions($user, 1, [
            'source' => 'recording_access',
            'zoom_meeting_id' => $meeting->id,
            'zoom_meeting_meeting_id' => $meeting->meeting_id,
            'recording_id' => $recording->id,
        ]);

        RecordingAccess::create([
            'recording_id'        => $recording->id,
            'user_id'             => $user->id,
            'status'              => 'active',
            'access_started_at'   => now(),
            'access_expires_at'   => now()->addDay(),
            'session_deducted_at' => now(),
        ]);

        return back()->with('success', 'Recording access activated for 24 hours.');
    }

    public function watch(ZoomMeeting $meeting, Recording $recording)
    {
        $user = Auth::user();

        if ($recording->zoom_meeting_id !== $meeting->id) {
            return redirect()->route('user.meetings.index')->with('error', 'Invalid recording.');
        }

        $access = RecordingAccess::where('recording_id', $recording->id)
            ->where('user_id', $user->id)
            ->first();

        if (! $access || $access->status !== 'active' || now()->gte($access->access_expires_at)) {
            return redirect()->route('user.meetings.index')
                ->with('error', 'Your access to this recording has expired or is not available.');
        }

        if (! $recording->play_url) {
            return redirect()->route('user.meetings.index')->with('error', 'Recording playback URL not available.');
        }

        return view('user.recordings.watch', [
            'meeting'   => $meeting,
            'recording' => $recording,
            'access'    => $access,
        ]);
    }

    /**
     * Allow first-time users to view a single latest recording with a 24-hour window without consuming sessions.
     */
    public function trial()
    {
        $user = Auth::user();

        // If user already has any subscription history, send them to normal dashboard
        if ($user->subscriptions()->exists()) {
            return redirect()->route('user.dashboard');
        }

        $recording = Recording::where('status', 'available')
            ->orderByDesc('recorded_at')
            ->first();

        if (! $recording) {
            return redirect()->route('user.dashboard')->with('error', 'No trial recording is available at the moment.');
        }

        $meeting = $recording->meeting;
        if (! $meeting) {
            return redirect()->route('user.dashboard')->with('error', 'Trial recording is not linked to a valid meeting.');
        }

        $access = RecordingAccess::where('recording_id', $recording->id)
            ->where('user_id', $user->id)
            ->first();

        if (! $access || ! $access->access_expires_at || now()->gte($access->access_expires_at)) {
            // (Re)issue a 24-hour access window for this trial recording
            $access = RecordingAccess::updateOrCreate(
                [
                    'recording_id' => $recording->id,
                    'user_id'      => $user->id,
                ],
                [
                    'status'              => 'active',
                    'access_started_at'   => now(),
                    'access_expires_at'   => now()->addDay(),
                    'session_deducted_at' => null,
                ]
            );
        }

        // Reuse existing watch route logic / UI
        return redirect()->route('user.recordings.watch', [$meeting, $recording]);
    }
}
