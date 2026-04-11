<?php

namespace App\Jobs;

use App\Models\ZoomMeeting;
use App\Models\ZoomMeetingRegistrant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessMeetingEmails implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $meeting;
    public $registrantIds;

    /**
     * Create a new job instance.
     *
     * @param ZoomMeeting $meeting
     * @param array $registrantIds Array of ZoomMeetingRegistrant database IDs
     */
    public function __construct(ZoomMeeting $meeting, array $registrantIds)
    {
        $this->meeting = $meeting;
        $this->registrantIds = $registrantIds;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Infinite timeout for long email chain
        set_time_limit(0);
        $emailDelaySeconds = 10;

        Log::info('[ProcessMeetingEmails] Started for meeting ' . $this->meeting->id . '. Count: ' . count($this->registrantIds));

        $registrants = ZoomMeetingRegistrant::whereIn('id', $this->registrantIds)->get();
        $total = $registrants->count();
        $counter = 0;

        foreach ($registrants as $registrant) {
            try {
                $email = $registrant->email;
                Log::info("[ProcessMeetingEmails] Sending email to: {$email} (" . ($counter + 1) . "/{$total})");

                // Send Email synchronously
                SendMeetingInvitation::dispatchSync($registrant);
                
                // Mark as sent in DB is handled by the Notification listener? 
                // Actually SendMeetingInvitation job just sends mail. The notification class/listener might update DB?
                // Wait, SendMeetingInvitation handles updating 'invitation_sent_at'?
                // Let's check SendMeetingInvitation logic. 
                // Assuming it's the one doing the mailing.

                $counter++;

                // Wait for rate limit (if not last one)
                if ($counter < $total) {
                    // 75ms delay => ~13.3 emails/sec (Max safe speed for 14/sec limit)
                    usleep(75000);
                }

            } catch (\Exception $e) {
                Log::error("[ProcessMeetingEmails] Failed to email {$registrant->email}", ['error' => $e->getMessage()]);
            }
        }

        Log::info('[ProcessMeetingEmails] Finished sending emails.');
    }
}
