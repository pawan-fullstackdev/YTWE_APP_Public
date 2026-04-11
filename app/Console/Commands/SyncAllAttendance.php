<?php

namespace App\Console\Commands;

use App\Models\ZoomMeeting;
use App\Models\MeetingAttendance;
use App\Models\User;
use App\Services\ZoomService;
use App\Services\SubscriptionUsageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SyncAllAttendance extends Command
{
    protected $signature = 'zoom:sync-all-attendance 
                            {--days=7 : Number of days to look back}';
    
    protected $description = 'Sync attendance for all completed meetings automatically';

    public function __construct(
        private ZoomService $zoomService,
        private SubscriptionUsageService $subscriptionUsageService
    ) {
        parent::__construct();
    }

    public function handle()
    {
        $days = (int) $this->option('days');
        
        $this->info("🔄 Syncing attendance for completed meetings (last {$days} days)...");

        $completedMeetings = ZoomMeeting::with(['registrants.user'])
            ->where('start_time', '<', now())
            ->where('start_time', '>', now()->subDays($days))
            ->orderBy('start_time', 'desc')
            ->get();

        $this->info("Found {$completedMeetings->count()} completed meetings");

        $syncedMeetings = 0;
        $syncedParticipants = 0;
        $sessionsDeducted = 0;

        $convertTime = static function (?string $value) {
            if (empty($value)) return null;
            try {
                return Carbon::parse($value)->setTimezone('Asia/Kolkata');
            } catch (\Exception $e) {
                return null;
            }
        };

        foreach ($completedMeetings as $meeting) {
            try {
                // Use proper identifiers like the working syncAttendance method
                $candidateIdentifier = $meeting->uuid
                    ?? $meeting->meeting_uuid
                    ?? $meeting->meeting_id;

                $participants = $this->zoomService->getMeetingParticipants(
                    $candidateIdentifier,
                    $meeting->meeting_id,
                    $meeting->start_time
                );
                
                if (empty($participants)) {
                    continue;
                }

                $meetingSynced = false;
                $processedKeys = [];

                foreach ($participants as $participant) {
                    $rawEmail = $participant['user_email'] ?? $participant['email'] ?? null;
                    $email = $rawEmail ? strtolower(trim($rawEmail)) : null;
                    $name = trim($participant['name'] ?? '') ?: null;
                    $registrantId = $participant['registrant_id'] ?? null;
                    $participantId = $participant['id'] ?? $participant['participant_user_id'] ?? null;
                    $zoomUserId = $participant['user_id'] ?? null;
                    $joinTimeRaw = $participant['join_time'] ?? null;

                    // Generate unique key to prevent duplicates
                    $uniqueKey = $participantId ?? $registrantId ?? $email;
                    if (!$uniqueKey && $joinTimeRaw) {
                        $uniqueKey = md5(($name ?? 'guest') . '|' . $joinTimeRaw);
                    }
                    if (!$uniqueKey) {
                        $uniqueKey = md5(json_encode([
                            $name ?? 'guest',
                            $joinTimeRaw,
                            $participant['leave_time'] ?? null,
                            $participant['duration'] ?? null,
                        ]));
                    }
                    
                    if (isset($processedKeys[$uniqueKey])) {
                        continue;
                    }
                    $processedKeys[$uniqueKey] = true;

                    // Generate participant ID for guests
                    if (!$participantId) {
                        $participantId = 'guest-' . $uniqueKey;
                    }

                    // Find user by email first
                    $user = $email ? User::whereRaw('LOWER(email) = ?', [$email])->first() : null;

                    // Try to find user via registrant if no direct match
                    if (!$user && $registrantId) {
                        $registrant = $meeting->registrants->firstWhere('registrant_id', $registrantId);
                        if ($registrant && $registrant->user) {
                            $user = $registrant->user;
                            $email = $email ?: strtolower(trim($registrant->email ?? '')) ?: null;
                            $name = $name ?: ($registrant->first_name ?? $registrant->email ?? null);
                        }
                    }

                    // Build attendance lookup query with multiple criteria
                    $attendanceQuery = MeetingAttendance::where('zoom_meeting_id', $meeting->id);
                    $hasLookupCriteria = false;

                    if ($user) {
                        $attendanceQuery->where('user_id', $user->id);
                        $hasLookupCriteria = true;
                    } elseif ($email) {
                        $attendanceQuery->where('zoom_email', $email);
                        $hasLookupCriteria = true;
                    } elseif ($participantId) {
                        $attendanceQuery->where('zoom_participant_id', $participantId);
                        $hasLookupCriteria = true;
                    } elseif ($zoomUserId) {
                        $attendanceQuery->where('zoom_user_id', $zoomUserId);
                        $hasLookupCriteria = true;
                    } elseif ($registrantId) {
                        $attendanceQuery->where('zoom_registrant_id', $registrantId);
                        $hasLookupCriteria = true;
                    }

                    // Fallback: check by join_time + name
                    $joinTime = $convertTime($joinTimeRaw);
                    if (!$hasLookupCriteria && $joinTime) {
                        $attendanceQuery->where('join_time', $joinTime->format('Y-m-d H:i:s'));
                        if ($name) {
                            $attendanceQuery->where(function ($q) use ($name) {
                                $q->where('zoom_name', $name)
                                    ->orWhereHas('user', function ($userQuery) use ($name) {
                                        $userQuery->where('name', $name);
                                    });
                            });
                        }
                        $hasLookupCriteria = true;
                    }

                    $attendance = $hasLookupCriteria ? $attendanceQuery->first() : null;

                    if ($attendance) {
                        continue; // Already synced
                    }

                    // Create new attendance
                    $attendance = MeetingAttendance::create([
                        'zoom_meeting_id' => $meeting->id,
                        'user_id' => $user?->id,
                        'zoom_email' => $email,
                        'zoom_name' => $name,
                        'zoom_participant_id' => $participantId,
                        'zoom_user_id' => $zoomUserId,
                        'zoom_registrant_id' => $registrantId,
                        'join_time' => $joinTime,
                        'leave_time' => $convertTime($participant['leave_time'] ?? null),
                        'duration' => max(0, (int) ($participant['duration'] ?? 0)),
                        'status' => 'joined',
                    ]);

                    $syncedParticipants++;
                    $meetingSynced = true;

                    // Deduct session for portal users
                    if ($user) {
                        try {
                            $subscription = $this->subscriptionUsageService->consumeSessions($user, 1, [
                                'source' => 'zoom_attendance',
                                'zoom_meeting_id' => $meeting->id,
                                'meeting_attendance_id' => $attendance->id,
                            ]);

                            if ($subscription) {
                                $attendance->update([
                                    'subscription_id' => $subscription->id,
                                    'session_deducted_at' => now(),
                                ]);
                                $sessionsDeducted++;
                            }
                        } catch (\Exception $e) {
                            Log::warning("Session deduction failed for user {$user->id}", [
                                'error' => $e->getMessage()
                            ]);
                        }
                    }
                }

                if ($meetingSynced) {
                    $syncedMeetings++;
                    $meeting->refresh()->updateParticipantCount();
                }

            } catch (\Exception $e) {
                $this->warn("Failed to sync meeting {$meeting->id}: {$e->getMessage()}");
                continue;
            }
        }

        $this->info("✅ Sync complete!");
        $this->info("📊 Meetings: {$syncedMeetings}");
        $this->info("👥 Participants: {$syncedParticipants}");
        $this->info("💳 Sessions deducted: {$sessionsDeducted}");

        Log::info('Attendance sync completed', [
            'meetings' => $syncedMeetings,
            'participants' => $syncedParticipants,
            'sessions_deducted' => $sessionsDeducted,
        ]);

        return 0;
    }
}
