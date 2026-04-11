<?php

namespace App\Services;

use App\Models\User;
use App\Models\ZoomMeeting;
use App\Models\MeetingAttendance;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AttendanceService
{
    protected SubscriptionUsageService $subscriptionUsageService;

    public function __construct(SubscriptionUsageService $subscriptionUsageService)
    {
        $this->subscriptionUsageService = $subscriptionUsageService;
    }

    /**
     * Record attendance and deduct session
     * 
     * @param User $user
     * @param ZoomMeeting $meeting
     * @param array $attendanceData
     * @return MeetingAttendance
     * @throws \Exception
     */
    public function recordAttendance(User $user, ZoomMeeting $meeting, array $attendanceData): MeetingAttendance
    {
        return DB::transaction(function () use ($user, $meeting, $attendanceData) {
            // Check if attendance already exists (prevent duplicate deductions)
            $existingAttendance = MeetingAttendance::where('user_id', $user->id)
                ->where('zoom_meeting_id', $meeting->id)
                ->first();

            if ($existingAttendance) {
                Log::info('Attendance already recorded, skipping session deduction', [
                    'user_id' => $user->id,
                    'meeting_id' => $meeting->id,
                    'existing_attendance_id' => $existingAttendance->id,
                ]);
                
                // Return existing attendance without deducting again
                return $existingAttendance;
            }

            // Get active subscription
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
                Log::warning('No active subscription found for attendance', [
                    'user_id' => $user->id,
                    'meeting_id' => $meeting->id,
                ]);
                throw new \Exception('No active subscription with available sessions found.');
            }

            // Deduct session using SubscriptionUsageService
            try {
                $this->subscriptionUsageService->consumeSessions($user, 1, [
                    'source' => 'meeting_attendance',
                    'zoom_meeting_id' => $meeting->id,
                    'meeting_topic' => $meeting->topic ?? 'Unknown',
                    'meeting_start_time' => $meeting->start_time?->toDateTimeString(),
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to deduct session for attendance', [
                    'user_id' => $user->id,
                    'meeting_id' => $meeting->id,
                    'error' => $e->getMessage(),
                ]);
                throw new \Exception('Failed to deduct session: ' . $e->getMessage());
            }

            // Create attendance record
            $attendance = MeetingAttendance::create([
                'user_id' => $user->id,
                'zoom_meeting_id' => $meeting->id,
                'subscription_id' => $subscription->id,
                'status' => $attendanceData['status'] ?? 'joined',
                'join_time' => $attendanceData['join_time'] ?? now(),
                'leave_time' => $attendanceData['leave_time'] ?? null,
                'duration' => $attendanceData['duration'] ?? 0,
                'session_deducted_at' => now(),
            ]);

            Log::info('Attendance recorded with session deduction', [
                'user_id' => $user->id,
                'meeting_id' => $meeting->id,
                'subscription_id' => $subscription->id,
                'attendance_id' => $attendance->id,
                'remaining_sessions' => $subscription->fresh()->remaining_sessions,
            ]);

            return $attendance;
        });
    }

    /**
     * Record attendance without session deduction (for trial users or special cases)
     * 
     * @param User $user
     * @param ZoomMeeting $meeting
     * @param array $attendanceData
     * @return MeetingAttendance
     */
    public function recordAttendanceWithoutDeduction(User $user, ZoomMeeting $meeting, array $attendanceData): MeetingAttendance
    {
        return DB::transaction(function () use ($user, $meeting, $attendanceData) {
            $existingAttendance = MeetingAttendance::where('user_id', $user->id)
                ->where('zoom_meeting_id', $meeting->id)
                ->first();

            if ($existingAttendance) {
                return $existingAttendance;
            }

            $attendance = MeetingAttendance::create([
                'user_id' => $user->id,
                'zoom_meeting_id' => $meeting->id,
                'subscription_id' => null,
                'status' => $attendanceData['status'] ?? 'joined',
                'join_time' => $attendanceData['join_time'] ?? now(),
                'leave_time' => $attendanceData['leave_time'] ?? null,
                'duration' => $attendanceData['duration'] ?? 0,
                'session_deducted_at' => null, // No deduction
            ]);

            Log::info('Attendance recorded without session deduction', [
                'user_id' => $user->id,
                'meeting_id' => $meeting->id,
                'attendance_id' => $attendance->id,
            ]);

            return $attendance;
        });
    }

    /**
     * Check if user can attend meeting (has active subscription with sessions)
     * 
     * @param User $user
     * @param ZoomMeeting $meeting
     * @return bool
     */
    public function canUserAttend(User $user, ZoomMeeting $meeting): bool
    {
        // Check if already attended
        if ($this->hasAttended($user, $meeting)) {
            return false;
        }

        // Check if has active subscription with sessions
        $activeSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where('remaining_sessions', '>', 0)
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            })
            ->exists();

        return $activeSubscription;
    }

    /**
     * Check if user has already attended meeting
     * 
     * @param User $user
     * @param ZoomMeeting $meeting
     * @return bool
     */
    public function hasAttended(User $user, ZoomMeeting $meeting): bool
    {
        return MeetingAttendance::where('user_id', $user->id)
            ->where('zoom_meeting_id', $meeting->id)
            ->exists();
    }

    /**
     * Get user's attendance for a specific meeting
     * 
     * @param User $user
     * @param ZoomMeeting $meeting
     * @return MeetingAttendance|null
     */
    public function getUserAttendance(User $user, ZoomMeeting $meeting): ?MeetingAttendance
    {
        return MeetingAttendance::where('user_id', $user->id)
            ->where('zoom_meeting_id', $meeting->id)
            ->first();
    }
}
