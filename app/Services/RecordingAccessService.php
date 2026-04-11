<?php

namespace App\Services;

use App\Models\User;
use App\Models\Recording;
use App\Models\RecordingAccess;
use App\Models\Subscription;
use App\Models\ZoomMeeting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RecordingAccessService
{
    protected SubscriptionUsageService $subscriptionUsageService;

    public function __construct(SubscriptionUsageService $subscriptionUsageService)
    {
        $this->subscriptionUsageService = $subscriptionUsageService;
    }
    /**
     * Check if user can access a recording
     */
    public function canUserAccessRecording(User $user, Recording $recording): bool
    {
        // Admins can always access recordings
        if ($user->isAdmin()) {
            return true;
        }

        // Check if recording is available (within 48 hours)
        if (!$this->isRecordingAvailable($recording)) {
            return false;
        }

        // Check if user has active subscription with sessions
        $activeSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where('remaining_sessions', '>', 0)
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            })
            ->first();

        return $activeSubscription !== null;
    }

    /**
     * Check if user already has active access to recording
     */
    public function hasActiveAccess(User $user, Recording $recording): bool
    {
        return RecordingAccess::where('user_id', $user->id)
            ->where('recording_id', $recording->id)
            ->where('access_expires_at', '>', now())
            ->exists();
    }

    /**
     * Get user's active access for a recording
     */
    public function getActiveAccess(User $user, Recording $recording): ?RecordingAccess
    {
        return RecordingAccess::where('user_id', $user->id)
            ->where('recording_id', $recording->id)
            ->where('access_expires_at', '>', now())
            ->first();
    }

    /**
     * Grant access to a recording and deduct session
     */
    public function grantAccess(User $user, Recording $recording): RecordingAccess
    {
        return DB::transaction(function () use ($user, $recording) {
            $subscription = null;
            
            // Admins don't need subscriptions
            if (!$user->isAdmin()) {
                // Get active subscription for regular users
                $subscription = $user->subscriptions()
                    ->where('status', 'active')
                    ->where('remaining_sessions', '>', 0)
                    ->where(function ($query) {
                        $query->whereNull('valid_until')
                            ->orWhere('valid_until', '>=', now());
                    })
                    ->lockForUpdate()
                    ->first();

                if (!$subscription) {
                    Log::error('No active subscription found for recording access', [
                        'user_id' => $user->id,
                        'recording_id' => $recording->id,
                    ]);
                    throw new \Exception('No active subscription with available sessions found.');
                }

                // Deduct session using SubscriptionUsageService
                try {
                    $this->subscriptionUsageService->consumeSessions($user, 1, [
                        'source' => 'recording_access',
                        'recording_id' => $recording->id,
                        'zoom_meeting_id' => $recording->zoom_meeting_id,
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to deduct session for recording access', [
                        'user_id' => $user->id,
                        'recording_id' => $recording->id,
                        'error' => $e->getMessage(),
                    ]);
                    throw new \Exception('Failed to deduct session: ' . $e->getMessage());
                }
            }

            // Create access record
            $access = RecordingAccess::create([
                'user_id' => $user->id,
                'recording_id' => $recording->id,
                'subscription_id' => $subscription ? $subscription->id : null,
                'zoom_meeting_id' => $recording->zoom_meeting_id,
                'status' => 'active',
                'access_started_at' => now(),
                'access_expires_at' => now()->addHours(24),
                'session_deducted_at' => $user->isAdmin() ? null : now(),
            ]);

            Log::info('Recording access granted successfully', [
                'user_id' => $user->id,
                'recording_id' => $recording->id,
                'subscription_id' => $subscription ? $subscription->id : 'admin',
                'expires_at' => $access->access_expires_at,
                'is_admin' => $user->isAdmin(),
            ]);

            return $access;
        });
    }

    /**
     * Check if recording is available (within 24 hours for users)
     */
    public function isRecordingAvailable(Recording $recording): bool
    {
        if (!$recording->recorded_at) {
            return false;
        }

        $hoursSinceRecording = now()->diffInHours($recording->recorded_at);
        return $hoursSinceRecording <= 48;
    }

    /**
     * Get available recordings for user (last 24 hours with access status)
     */
    public function getAvailableRecordingsForUser(User $user)
    {
        $cutoffTime = now()->subHours(48);

        $recordings = Recording::where('status', 'available')
            ->where('recorded_at', '>=', $cutoffTime)
            ->with(['meeting', 'accesses' => function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('access_expires_at', '>', now());
            }])
            ->orderBy('recorded_at', 'desc')
            ->get();

        // Add access status to each recording
        $recordings->each(function ($recording) use ($user) {
            $activeAccess = $recording->accesses->first();
            $recording->user_has_access = $activeAccess !== null;
            $recording->access_expires_at = $activeAccess ? $activeAccess->access_expires_at : null;
            $recording->remaining_hours = $activeAccess ? $activeAccess->remainingHours() : 0;
        });

        return $recordings;
    }

    /**
     * Get access expiry time
     */
    public function getAccessExpiryTime(RecordingAccess $access): Carbon
    {
        return $access->access_expires_at;
    }
}

