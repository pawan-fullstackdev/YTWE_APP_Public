<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Recording;
use App\Models\RecordingAccess;
use App\Models\ZoomMeeting;
use App\Services\SubscriptionUsageService;
use App\Services\RecordingAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RecordingController extends Controller
{
    protected SubscriptionUsageService $subscriptionUsageService;
    protected RecordingAccessService $recordingAccessService;

    public function __construct(
        SubscriptionUsageService $subscriptionUsageService,
        RecordingAccessService $recordingAccessService
    ) {
        $this->subscriptionUsageService = $subscriptionUsageService;
        $this->recordingAccessService = $recordingAccessService;
    }

    /**
     * Request access to a recording (new method for dashboard recordings)
     */
    public function requestAccess(Request $request, ZoomMeeting $meeting, Recording $recording)
    {
        $user = Auth::user();

        // Verify recording belongs to meeting
        if ($recording->zoom_meeting_id !== $meeting->id) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid recording for this meeting.'
            ], 400);
        }

        // Check if recording is available (within 48 hours)
        if (!$this->recordingAccessService->isRecordingAvailable($recording)) {
            return response()->json([
                'success' => false,
                'message' => 'This recording is no longer available. Recordings are only accessible for 48 hours.'
            ], 400);
        }

        // Check if user already has active access
        if ($this->recordingAccessService->hasActiveAccess($user, $recording)) {
            return response()->json([
                'success' => false,
                'message' => 'You already have active access to this recording.'
            ], 400);
        }

        // Check if user can access (has active subscription with sessions)
        if (!$this->recordingAccessService->canUserAccessRecording($user, $recording)) {
            return response()->json([
                'success' => false,
                'message' => 'You don\'t have any active sessions. Please purchase a plan to access recordings.',
                'redirect' => route('user.plans.index')
            ], 403);
        }

        try {
            // Grant access and deduct session
            $access = $this->recordingAccessService->grantAccess($user, $recording);

            return response()->json([
                'success' => true,
                'message' => 'Access granted! You can watch this recording for the next 24 hours.',
                'access' => [
                    'expires_at' => $access->access_expires_at->toIso8601String(),
                    'remaining_hours' => $access->remainingHours(),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Recording access request failed', [
                'user_id' => $user->id,
                'recording_id' => $recording->id,
                'meeting_id' => $meeting->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Failed to grant access. Please try again or contact support.'
            ], 500);
        }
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
