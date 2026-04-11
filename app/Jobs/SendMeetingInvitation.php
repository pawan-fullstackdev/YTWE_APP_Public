<?php

namespace App\Jobs;

use App\Models\ZoomMeetingRegistrant;
use App\Models\User;
use App\Notifications\MeetingInvitationNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class SendMeetingInvitation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $registrant;
    
    // Retry settings
    public $tries = 3;
    public $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(ZoomMeetingRegistrant $registrant)
    {
        $this->registrant = $registrant;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $registrant = $this->registrant;
        
        // Ensure relationships are loaded or available
        $meeting = $registrant->zoomMeeting;
        
        // Fallback if relationship is missing (sometimes eager load fails in queued jobs)
        if (!$meeting) {
             $meeting = \App\Models\ZoomMeeting::find($registrant->zoom_meeting_id);
        }

        if (!$meeting) {
            Log::error("[SendMeetingInvitation] Meeting not found for registrant: {$registrant->id}");
            return;
        }

        $email = $registrant->email;
        $joinUrl = $registrant->personalized_join_url ?? $registrant->join_url;

        Log::info("[SendMeetingInvitation] Processing email for: {$email}");

        try {
            if ($registrant->user) {
                // Registered User
                $registrant->user->notify(new MeetingInvitationNotification($meeting, $joinUrl));
            } else {
                // Guest / Manual Email
                Notification::route('mail', $email)
                    ->notify(new MeetingInvitationNotification($meeting, $joinUrl, 'Guest'));
            }

            $registrant->markInvitationSent();
            Log::info("[SendMeetingInvitation] Email sent successfully to: {$email}");

        } catch (\Exception $e) {
            Log::error("[SendMeetingInvitation] Failed to send email to: {$email}", [
                'error' => $e->getMessage()
            ]);
            throw $e; // Retry job
        }
    }
}
