<?php

namespace App\Jobs;

use App\Models\ZoomMeeting;
use App\Models\ZoomMeetingRegistrant;
use App\Models\User;
use App\Services\ZoomService;
use App\Services\SecureJoinTokenService;
use App\Notifications\MeetingInvitationNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessMeetingEmails;

class InviteUsersToMeeting implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $meeting;
    public $userIds;
    public $manualEmails;
    
    // Retry settings
    public $tries = 1; // Do not retry if it times out after 15 mins, avoid double sending
    public $timeout = 3600; // 1 hour max execution

    /**
     * Create a new job instance.
     */
    public function __construct(ZoomMeeting $meeting, array $userIds = [], string $manualEmails = '')
    {
        $this->meeting = $meeting;
        $this->userIds = $userIds;
        $this->manualEmails = $manualEmails;
    }

    /**
     * Execute the job.
     */
    public function handle(ZoomService $zoomService, SecureJoinTokenService $secureJoinTokenService): void
    {
        Log::error("DEBUG CHECKPOINT: InviteUsersToMeeting Job Started processing on Server for Meeting " . $this->meeting->id);
        // -------------------------------------------------------------
        // CONFIGURATION
        // -------------------------------------------------------------
        // Prevent timeout for long-running batch emails (e.g. 60 users * 15s = 15 mins)
        set_time_limit(0);
        
        $emailDelaySeconds = 15; // Hostinger safe limit

        Log::info('[InviteUsersJob] Starting for meeting: ' . $this->meeting->id);
        
        if (!$this->meeting) {
            Log::error('[InviteUsersJob] Meeting not found.');
            return;
        }

        // Collection to hold ALL registrants (both Users and Manual Emails) for Phase 2
        $allRegistrants = collect();
        $invitedCount = 0; // Total successful registrations

        // -------------------------------------------------------------
        // PHASE 1: REGISTRATION (Fast - No Delay)
        // -------------------------------------------------------------
        Log::info('[InviteUsersJob] PHASE 1: Starting Zoom Registration (No Email Sending yet)');

        // Part A: Registered Users
        if (!empty($this->userIds)) {
            Log::info('[InviteUsersJob] Admin selected specific users.');
            $validSubscribers = User::whereIn('id', $this->userIds)->get();
        } elseif (!empty($this->manualEmails)) {
            Log::info('[InviteUsersJob] Manual emails only.');
            $validSubscribers = collect([]); 
        } else {
            Log::info('[InviteUsersJob] Auto-inviting ALL valid subscribers.');
            $validSubscribers = ZoomMeeting::getValidSubscribers();
        }

        Log::info('[InviteUsersJob] Found ' . $validSubscribers->count() . ' database users to process');

        foreach ($validSubscribers as $user) {
            try {
                $registrant = $this->registerUser($zoomService, $user, $secureJoinTokenService);
                if ($registrant) {
                     $allRegistrants->push($registrant);
                     $invitedCount++;
                }
            } catch (\Exception $e) {
                Log::error('[InviteUsersJob] Failed to register user: ' . $user->email, ['error' => $e->getMessage()]);
            }
        }

        // Part B: Manual Emails
        if (!empty($this->manualEmails)) {
            Log::info('[InviteUsersJob] Processing manual emails');
            $manualRegistrants = $this->processManualEmailsPhase1($zoomService, $secureJoinTokenService);
            foreach ($manualRegistrants as $reg) {
                $allRegistrants->push($reg);
                $invitedCount++;
            }
        }

        // Update meeting participant count immediately
        $this->meeting->participants_count = $invitedCount;
        $this->meeting->save();
        
        Log::info('[InviteUsersJob] PHASE 1 COMPLETE. Registered ' . $invitedCount . ' participants. Starting Email Phase.');

        Log::info('[InviteUsersJob] PHASE 1 COMPLETE. Registered ' . $invitedCount . ' participants. Starting Email Phase.');

        // -------------------------------------------------------------
        // PHASE 2: Background Email Sending (Async Step 5)
        // -------------------------------------------------------------
        // We dispatch a separate job to handle email sending AFTER the HTTP response is sent.
        // This ensures the user gets a "Success" message (Step 4) immediately after registration (Step 3).
        
        $idsToProcess = $allRegistrants->pluck('id')->filter()->values()->all();

        if (!empty($idsToProcess)) {
            Log::info("[InviteUsersJob] Dispatching background email job for " . count($idsToProcess) . " registrants.");
            
            // dispatch(...)->afterResponse() runs the job after the HTTP response works even with 'sync' driver.
            ProcessMeetingEmails::dispatch($this->meeting, $idsToProcess)->afterResponse();
        } else {
            Log::info("[InviteUsersJob] No valid registrants to email.");
        }
        
        Log::info('[InviteUsersJob] Job Handled. Background emails scheduled.');
    }

    /**
     * Helper to register a single User
     */
    protected function registerUser(ZoomService $zoomService, User $user, SecureJoinTokenService $secureJoinTokenService): ?ZoomMeetingRegistrant
    {
        Log::info('[InviteUsersJob] Registering user: ' . $user->email);

        $nameParts = explode(' ', $user->name ?? 'User', 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? $nameParts[0];

        $registrantId = null;
        $joinUrl = $this->meeting->join_url;

        // Call Zoom API
        try {
            $registrantResponse = $zoomService->addRegistrant($this->meeting->meeting_id, [
                'email' => $user->email,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'auto_approve' => true,
            ]);

            $registrantId = $registrantResponse['registrant_id'] ?? null;
            $joinUrl = $registrantResponse['join_url'] ?? $joinUrl;

            // EXPLICIT APPROVAL: Always attempt approval by email, even if ID is missing
            $zoomService->approveRegistrant($this->meeting->meeting_id, $user->email, $registrantId);

        } catch (\Exception $e) {
            Log::warning('[InviteUsersJob] Zoom addRegistrant warn for ' . $user->email . ': ' . $e->getMessage());
        }

        // Save to DB
        $registrant = ZoomMeetingRegistrant::updateOrCreate(
            [
                'zoom_meeting_id' => $this->meeting->id,
                'user_id' => $user->id,
            ],
            [
                'meeting_id' => $this->meeting->meeting_id,
                'email' => $user->email,
                'first_name' => $user->name,
                'registrant_id' => $registrantId,
                'join_url' => $joinUrl,
                'personalized_join_url' => $registrantId ? $joinUrl : null,
                'status' => 'registered',
                'is_auto' => true,
                'is_manual' => false,
            ]
        );
        
        // Generate secure token (optional, but preserved from original code)
        $secureJoinTokenService->generateSecureJoinUrl($user, $registrant);

        return $registrant;
    }

    /**
     * Process manual/guest email invitations (Phase 1)
     * Returns array of ZoomMeetingRegistrant
     */
    protected function processManualEmailsPhase1(ZoomService $zoomService, SecureJoinTokenService $secureJoinTokenService): array
    {
        $createdRegistrants = [];
        
        $emails = array_filter(array_map('trim', explode(',', $this->manualEmails)));
        if (empty($emails)) {
            return [];
        }
        
        foreach ($emails as $email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue; // Skip invalid
            }
            
            try {
                // Check if Portal User
                $portalUser = User::where('email', $email)->first();
                $isPortalUser = $portalUser ? true : false;
                
                // Determine name
                if ($isPortalUser) {
                    $firstName = explode(' ', $portalUser->name)[0];
                    $lastName = explode(' ', $portalUser->name)[1] ?? 'User';
                } else {
                    $firstName = explode('@', $email)[0];
                    $lastName = 'Guest';
                }

                // Register with Zoom
                $registrantId = null;
                $joinUrl = $this->meeting->join_url;
                
                try {
                    $registrantResponse = $zoomService->addRegistrant($this->meeting->meeting_id, [
                        'email' => $email,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'auto_approve' => true,
                    ]);
                    $registrantId = $registrantResponse['registrant_id'] ?? null;
                    $joinUrl = $registrantResponse['join_url'] ?? $joinUrl;

                    // EXPLICIT APPROVAL: Always attempt approval by email
                    $zoomService->approveRegistrant($this->meeting->meeting_id, $email, $registrantId);

                } catch (\Exception $e) {
                     Log::warning('[InviteUsersJob] Zoom addRegistrant manual warn: ' . $e->getMessage());
                }
                
                // DB Save
                $registrant = ZoomMeetingRegistrant::updateOrCreate(
                    [
                        'zoom_meeting_id' => $this->meeting->id,
                        'email' => $email,
                    ],
                    [
                        'user_id' => $portalUser ? $portalUser->id : null,
                        'meeting_id' => $this->meeting->meeting_id,
                        'first_name' => $firstName,
                        'registrant_id' => $registrantId,
                        'join_url' => $joinUrl,
                        'personalized_join_url' => $registrantId ? $joinUrl : null,
                        'status' => 'registered',
                        'is_auto' => false,
                        'is_manual' => true,
                    ]
                );
                
                $createdRegistrants[] = $registrant;
                
            } catch (\Exception $e) {
                Log::error('[InviteUsersJob] Failed manual invite: ' . $email, ['error' => $e->getMessage()]);
            }
        }
        
        return $createdRegistrants;
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('[InviteUsersJob] Job failed for meeting: ' . $this->meeting->id, [
            'error' => $exception->getMessage(),
        ]);
    }
}
