<?php

namespace App\Console\Commands;

use App\Models\ZoomMeeting;
use App\Models\User;
use App\Models\SubscriptionRedemption;
use App\Services\ZoomService;
use App\Services\SubscriptionUsageService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SyncZoomMeetings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zoom:sync-meetings 
                            {--type=scheduled : Type of meetings to sync}
                            {--page-size=300 : Number of meetings per page}
                            {--force : Force sync all meetings}
                            {--comprehensive : Run comprehensive sync (meetings + attendance + recordings)}
                            {--days=2 : Number of days to look back for attendance/recordings sync}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync scheduled meetings from Zoom to local database with optional comprehensive sync';

    protected ZoomService $zoomService;
    protected SubscriptionUsageService $usageService;

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(ZoomService $zoomService, SubscriptionUsageService $usageService): int
    {
        $this->zoomService = $zoomService;
        $this->usageService = $usageService;
        
        $isComprehensive = $this->option('comprehensive');
        $force = $this->option('force');

        // FIX 3: Distributed cache lock to prevent concurrent sync runs.
        // Without this, two cron triggers firing close together both pass the
        // updateOrCreate() check before either finishes, causing duplicate rows.
        $lock = Cache::lock('zoom:sync-meetings', 300); // 5-minute lock
        if (!$lock->get()) {
            $this->warn('⚠️  Another zoom:sync-meetings process is already running. Skipping this run to prevent duplicates.');
            Log::warning('zoom:sync-meetings skipped - concurrent lock active');
            return Command::SUCCESS;
        }

        $this->info('Starting Zoom meeting sync...');
        Log::info('zoom:sync-meetings started', ['comprehensive' => $isComprehensive, 'force' => $force]);

        try {
            // Step 1: Sync meetings from Zoom
            $syncResult = $this->syncMeetings($force);
            
            if ($isComprehensive) {
                // Step 2: Sync attendance for past meetings
                $attendanceResult = $this->syncAttendanceForPastMeetings();
                
                // Step 3: Sync recordings
                $recordingsResult = $this->syncRecordings();
                
                $this->info("✅ Comprehensive sync complete!");
                $this->info("   Meetings: {$syncResult['synced']} synced, {$syncResult['skipped']} skipped");
                $this->info("   Attendance: {$attendanceResult['synced']} meetings processed, {$attendanceResult['participants']} participants");
                $this->info("   Recordings: {$recordingsResult['synced']} meetings processed");
                
                Log::info('zoom:sync-meetings comprehensive completed', [
                    'meetings' => $syncResult,
                    'attendance' => $attendanceResult,
                    'recordings' => $recordingsResult,
                ]);
            } else {
                $this->info("✅ Meeting sync complete! {$syncResult['synced']} synced, {$syncResult['skipped']} skipped");
                Log::info('zoom:sync-meetings completed', ['result' => $syncResult]);
            }

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('Sync failed: ' . $e->getMessage());
            Log::error('zoom:sync-meetings failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return Command::FAILURE;
        } finally {
            // Always release the lock, even on failure
            $lock->release();
        }
    }

    /**
     * Sync meetings from Zoom API
     */
    protected function syncMeetings(bool $force): array
    {
        $response = $this->zoomService->listMeetings('scheduled', null, (int) $this->option('page-size'));
        $meetings = $response['meetings'] ?? [];

        $this->info('Found ' . count($meetings) . ' scheduled meetings on Zoom.');

        $synced = 0;
        $skipped = 0;

        foreach ($meetings as $zoomData) {
            $meetingId = (string) $zoomData['id'];
            $existing = ZoomMeeting::where('meeting_id', $meetingId)->first();
            
            // Smart skip: Check if meeting needs sync
            if (!$force && $existing && $existing->last_synced_at) {
                // Skip if synced within last hour and hasn't changed
                $zoomUpdatedAt = isset($zoomData['updated_at']) ? Carbon::parse($zoomData['updated_at']) : null;
                
                if ($zoomUpdatedAt && $existing->last_synced_at >= $zoomUpdatedAt) {
                    $skipped++;
                    continue;
                }
            }

            // Determine sync status based on meeting time
            $startTime = isset($zoomData['start_time']) ? Carbon::parse($zoomData['start_time']) : null;
            $isPast = $startTime && $startTime->lt(now());
            $syncStatus = $isPast ? 'pending_attendance' : 'pending';

            ZoomMeeting::updateOrCreate(
                ['meeting_id' => $meetingId],
                [
                    'topic' => $zoomData['topic'] ?? 'Untitled',
                    'start_time' => $startTime,
                    'duration' => $zoomData['duration'] ?? 60,
                    'timezone' => $zoomData['timezone'] ?? config('app.timezone'),
                    'join_url' => $zoomData['join_url'] ?? null,
                    'uuid' => $zoomData['uuid'] ?? null,
                    'password' => $zoomData['password'] ?? null,
                    'sync_status' => $existing ? $existing->sync_status : $syncStatus,
                    'last_synced_at' => now(),
                ]
            );
            $synced++;
        }

        return ['synced' => $synced, 'skipped' => $skipped, 'total' => count($meetings)];
    }

    /**
     * Sync attendance for past meetings that haven't been synced yet
     */
    protected function syncAttendanceForPastMeetings(): array
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        // Get past meetings that need attendance sync
        $query = ZoomMeeting::where('start_time', '>=', $cutoff)
            ->where('start_time', '<', now());

        // Check if we should filter by status (only if NOT forced)
        if (!$force) {
            $query->where(function ($q) {
                $q->where('sync_status', 'pending_attendance')
                  ->orWhere('sync_status', 'pending')
                  ->orWhereNull('sync_status');
            });
        }
        
        $meetings = $query->get();

        $this->info("Processing attendance for {$meetings->count()} past meetings...");

        $syncedCount = 0;
        $totalParticipants = 0;

        foreach ($meetings as $meeting) {
            try {
                $result = $this->syncAttendanceForMeeting($meeting);
                $totalParticipants += $result['participants'];
                $syncedCount++;

                // Mark as synced
                $meeting->sync_status = 'synced';
                $meeting->last_synced_at = now();
                $meeting->save();

            } catch (\Exception $e) {
                Log::error('Failed to sync attendance for meeting', [
                    'meeting_id' => $meeting->id,
                    'error' => $e->getMessage(),
                ]);
                // Continue with other meetings
            }
        }

        return ['synced' => $syncedCount, 'participants' => $totalParticipants];
    }

    /**
     * Sync attendance for a specific meeting
     */
    protected function syncAttendanceForMeeting(ZoomMeeting $meeting): array
    {
        $candidateIdentifier = $meeting->uuid ?? $meeting->meeting_uuid ?? $meeting->meeting_id;

        if (!$candidateIdentifier) {
            return ['participants' => 0];
        }

        $participants = $this->zoomService->getMeetingParticipants(
            $candidateIdentifier,
            $meeting->meeting_id,
            $meeting->start_time
        );

        if (empty($participants)) {
            return ['participants' => 0];
        }

        $processedKeys = [];
        $participantCount = 0;

        foreach ($participants as $participant) {
            $rawEmail = $participant['user_email'] ?? $participant['email'] ?? null;
            $email = $rawEmail ? strtolower(trim($rawEmail)) : null;
            $name = trim($participant['name'] ?? '') ?: null;
            $participantId = $participant['id'] ?? $participant['participant_user_id'] ?? null;
            $registrantId = $participant['registrant_id'] ?? null;
            $joinTimeRaw = $participant['join_time'] ?? null;

            // Generate unique key
            $uniqueKey = $participantId ?? $registrantId ?? $email ?? md5(($name ?? 'guest') . '|' . $joinTimeRaw);

            if (isset($processedKeys[$uniqueKey])) {
                continue;
            }
            $processedKeys[$uniqueKey] = true;
            $participantCount++;

            // Find matching user
            $user = null;
            if ($email) {
                $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
            }

            // Check if attendance already exists
            $existingAttendance = \App\Models\MeetingAttendance::where('zoom_meeting_id', $meeting->id)
                ->where(function ($q) use ($user, $email, $participantId) {
                    if ($user) {
                        $q->where('user_id', $user->id);
                    } elseif ($email) {
                        $q->where('zoom_email', $email);
                    } elseif ($participantId) {
                        $q->where('zoom_participant_id', $participantId);
                    }
                })
                ->first();

            $isNew = !$existingAttendance;

            // Create or update attendance
            $attendance = $existingAttendance ?? new \App\Models\MeetingAttendance([
                'zoom_meeting_id' => $meeting->id,
            ]);

            $attendance->user_id = $user?->id;
            $attendance->zoom_email = $email;
            $attendance->zoom_name = $name;
            $attendance->zoom_participant_id = $participantId;
            $attendance->join_time = $joinTimeRaw ? Carbon::parse($joinTimeRaw)->setTimezone('Asia/Kolkata') : null;
            $attendance->leave_time = isset($participant['leave_time']) ? Carbon::parse($participant['leave_time'])->setTimezone('Asia/Kolkata') : null;
            $attendance->duration = max(0, (int) ($participant['duration'] ?? 0));
            $attendance->status = 'joined';
            $attendance->save();

            // Deduct session only for new attendance records linked to users
            if ($isNew && $user) {
                if ($user->isAdmin()) {
                    Log::info('Skipping session deduction - Admin user', [
                        'user_id' => $user->id,
                        'name' => $user->name,
                        'meeting_id' => $meeting->id,
                    ]);
                } else {
                    try {
                        // FIX 2: Cross-meeting deduction guard.
                        // Prevents double-deduction when the same real Zoom meeting exists
                        // as two DB rows (e.g. from a concurrent sync race condition).
                        // We check by the actual Zoom meeting_id, not our internal DB id.
                        $alreadyDeducted = SubscriptionRedemption::where('user_id', $user->id)
                            ->where('source', 'zoom_attendance')
                            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(meta, '$.zoom_meeting_meeting_id')) = ?", [$meeting->meeting_id])
                            ->exists();

                        if ($alreadyDeducted) {
                            Log::warning('Skipping session deduction - user already deducted for this Zoom meeting', [
                                'user_id'        => $user->id,
                                'user_name'      => $user->name,
                                'zoom_meeting_id' => $meeting->meeting_id,
                                'db_meeting_id'  => $meeting->id,
                            ]);
                            continue;
                        }

                        // Get subscription BEFORE deduction
                        $subscription = $user->activeSubscription;
                        
                        // Skip if no active subscription
                        if (!$subscription) {
                            Log::info('Skipping session deduction - no active subscription', [
                                'user_id' => $user->id,
                                'meeting_id' => $meeting->id,
                            ]);
                        } else {
                        $planName = $subscription->plan?->name ?? 'No Active Plan';
                        $sessionsBefore = $subscription->remaining_sessions ?? 0;
                        
                        $this->usageService->consumeSessions($user, 1, [
                            'source' => 'zoom_attendance',
                            'zoom_meeting_id' => $meeting->id,
                            'zoom_meeting_meeting_id' => $meeting->meeting_id,
                            'meeting_attendance_id' => $attendance->id,
                        ]);
                        
                        // Get remaining sessions AFTER deduction
                        $subscription->refresh();
                        $sessionsAfter = $subscription->remaining_sessions ?? 0;
                        
                        // Record deduction details for final reporting
                        $sessionDeductions[] = [
                            'student' => $user->name,
                            'plan' => $planName,
                            'before' => $sessionsBefore,
                            'after' => $sessionsAfter,
                            'status' => ($sessionsAfter < $sessionsBefore) ? 'Success' : 'Same balance'
                        ];
                    }
                    } catch (\Exception $e) {
                        Log::error('Failed to deduct session', [
                            'user_id' => $user->id,
                            'meeting_id' => $meeting->id,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            } elseif ($isNew && !$user && $email) {
                Log::info('Skipping session deduction - Guest user (email not found in portal)', [
                    'email' => $email,
                    'meeting_id' => $meeting->id,
                ]);
            }
        }

        // Update participant count
        $meeting->updateParticipantCount();

        return ['participants' => $participantCount];
    }

    /**
     * Sync recordings for recent meetings
     */
    protected function syncRecordings(): array
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        $meetings = ZoomMeeting::whereNotNull('start_time')
            ->where('start_time', '>=', $cutoff)
            ->where('start_time', '<', now())
            ->get();

        $this->info("Syncing recordings for {$meetings->count()} recent meetings...");

        $synced = 0;

        foreach ($meetings as $meeting) {
            try {
                $this->zoomService->syncCloudRecordingsForMeeting($meeting);
                $synced++;
            } catch (\Exception $e) {
                Log::error('Failed to sync recordings for meeting', [
                    'meeting_id' => $meeting->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return ['synced' => $synced];
    }
}
