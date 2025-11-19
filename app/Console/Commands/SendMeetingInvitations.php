<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ZoomMeeting;
use App\Models\ZoomMeetingRegistrant;
use App\Notifications\MeetingInvitationNotification;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendMeetingInvitations extends Command
{
    protected $signature = 'meetings:send-invitations {--hours=48}';
    protected $description = 'Send invitation emails for upcoming meetings within specified hours';

    public function handle()
    {
        $hours = (int) $this->option('hours');
        $startTime = now();
        $endTime = now()->addHours($hours);

        $this->info("🔄 Sending invitations for meetings between {$startTime->format('Y-m-d H:i')} and {$endTime->format('Y-m-d H:i')}");

        // Get upcoming meetings
        $meetings = ZoomMeeting::whereBetween('start_time', [$startTime, $endTime])
            ->where('status', 'scheduled')
            ->with('registrants.user')
            ->get();

        if ($meetings->isEmpty()) {
            $this->warn('⚠️ No upcoming meetings found in the specified time range.');
            return Command::SUCCESS;
        }

        $totalSent = 0;

        foreach ($meetings as $meeting) {
            $this->info("📧 Processing meeting: {$meeting->topic}");
            $sentCount = 0;

            foreach ($meeting->registrants as $registrant) {
                // Skip if already sent
                if ($registrant->invitationSent()) {
                    continue;
                }

                // Skip if no user linked (manual emails handled separately)
                if (!$registrant->user) {
                    continue;
                }

                try {
                    $registrant->user->notify(new MeetingInvitationNotification(
                        $meeting,
                        $registrant->personalized_join_url
                    ));

                    $registrant->markInvitationSent();
                    $sentCount++;
                    $totalSent++;
                } catch (\Exception $e) {
                    Log::error('Failed to send invitation', [
                        'meeting_id' => $meeting->id,
                        'user_id' => $registrant->user_id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            $this->info("✅ Sent {$sentCount} invitations for meeting: {$meeting->topic}");
        }

        $this->info("🎯 Total invitations sent: {$totalSent}");
        Log::info("Meeting invitations sent", ['total' => $totalSent]);

        return Command::SUCCESS;
    }
}
