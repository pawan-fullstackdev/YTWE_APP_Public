<?php

namespace App\Console\Commands;

use App\Models\ZoomMeeting;
use App\Models\ZoomMeetingRegistrant;
use App\Models\User;
use App\Services\ZoomService;
use App\Notifications\MeetingInvitationNotification;
use Illuminate\Console\Command;

class SendMeetingInvitations extends Command
{
    protected $signature = 'meeting:send-invitations {meeting_id} {--add-missing} {--send-emails}';
    protected $description = 'Add missing users and send invitation emails for a meeting';

    public function handle(ZoomService $zoomService)
    {
        $meetingId = $this->argument('meeting_id');
        $meeting = ZoomMeeting::find($meetingId);

        if (!$meeting) {
            $this->error("Meeting not found!");
            return 1;
        }

        $this->info("Processing meeting: {$meeting->id} (Zoom ID: {$meeting->meeting_id})");

        if ($this->option('add-missing')) {
            $this->addMissingUsers($meeting, $zoomService);
        }

        if ($this->option('send-emails')) {
            $this->sendEmails($meeting);
        }

        $this->info("Done!");
        return 0;
    }

    private function addMissingUsers($meeting, $zoomService)
    {
        $allSubs = ZoomMeeting::getValidSubscribers()->pluck('email')->toArray();
        $registered = ZoomMeetingRegistrant::where('meeting_id', $meeting->id)->pluck('email')->toArray();
        $missing = array_diff($allSubs, $registered);

        $this->info("Found " . count($missing) . " missing users");

        foreach ($missing as $email) {
            $user = User::where('email', $email)->first();
            if (!$user) {
                $this->warn("User not found: {$email}");
                continue;
            }

            try {
                $reg = $zoomService->addRegistrant($meeting->meeting_id, [
                    'email' => $user->email,
                    'first_name' => $user->first_name ?? explode(' ', $user->name ?? 'User')[0],
                    'last_name' => $user->last_name ?? ''
                ]);

                if ($reg) {
                    ZoomMeetingRegistrant::create([
                        'meeting_id' => $meeting->id,
                        'zoom_meeting_id' => $meeting->id,
                        'email' => $user->email,
                        'user_id' => $user->id,
                        'first_name' => $user->first_name ?? explode(' ', $user->name ?? 'User')[0],
                        'last_name' => $user->last_name ?? '',
                        'registrant_id' => $reg['registrant_id'] ?? null,
                        'join_url' => $reg['join_url'] ?? $meeting->join_url,
                        'status' => 'registered',
                        'is_auto' => true,
                        'is_manual' => false,
                    ]);
                    $this->info("✓ Added: {$user->email}");
                } else {
                    $this->warn("✗ Failed to register: {$email}");
                }
            } catch (\Exception $e) {
                $this->error("✗ Error adding {$email}: " . $e->getMessage());
            }
            usleep(100000); // Rate limiting
        }
    }

    private function sendEmails($meeting)
    {
        $registrants = ZoomMeetingRegistrant::where('meeting_id', $meeting->id)
            ->whereNull('invitation_sent_at')
            ->get();

        $this->info("Sending emails to " . $registrants->count() . " registrants");

        $sent = 0;
        foreach ($registrants as $registrant) {
            $user = User::where('email', $registrant->email)->first();
            if (!$user) {
                $this->warn("User not found for: {$registrant->email}");
                continue;
            }

            try {
                $user->notify(new MeetingInvitationNotification(
                    $meeting,
                    $registrant->join_url,
                    $registrant->first_name
                ));
                $registrant->invitation_sent_at = now();
                $registrant->save();
                $sent++;
                $this->info("✓ Sent to: {$user->email}");
            } catch (\Exception $e) {
                $this->error("✗ Failed: {$registrant->email} - " . $e->getMessage());
            }
            usleep(100000); // Rate limiting
        }

        $this->info("Total emails sent: {$sent}");
    }
}
