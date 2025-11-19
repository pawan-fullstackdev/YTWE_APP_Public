<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ZoomMeeting;
use App\Models\ZoomMeetingRegistrant;
use App\Notifications\MeetingReminderNotification;
use App\Notifications\RecurringMeetingDailyNotification;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendMeetingReminders extends Command
{
    protected $signature = 'meetings:send-reminders {--hours=24}';
    protected $description = 'Send reminder emails for meetings starting in specified hours';

    public function handle()
    {
        $hours = (int) $this->option('hours');
        $targetTime = now()->addHours($hours);
        $startRange = $targetTime->copy()->subMinutes(30);
        $endRange = $targetTime->copy()->addMinutes(30);

        $this->info("🔔 Sending reminders for meetings starting around {$targetTime->format('Y-m-d H:i')}");

        // Get meetings in the target time range
        $meetings = ZoomMeeting::whereBetween('start_time', [$startRange, $endRange])
            ->where('status', 'scheduled')
            ->with('registrants.user')
            ->get();

        if ($meetings->isEmpty()) {
            $this->warn('⚠️ No meetings found in the specified time range.');
            return Command::SUCCESS;
        }

        $totalSent = 0;

        foreach ($meetings as $meeting) {
            $this->info("📧 Processing meeting: {$meeting->topic}");
            $sentCount = 0;

            foreach ($meeting->registrants as $registrant) {
                // Skip if no user linked
                if (!$registrant->user) {
                    continue;
                }

                // Skip if reminder already sent recently
                if ($registrant->reminderSent() && $registrant->reminder_sent_at->isToday()) {
                    continue;
                }

                try {
                    // Use different notification for recurring meetings
                    if ($meeting->isRecurring() && $hours <= 2) {
                        $registrant->user->notify(new RecurringMeetingDailyNotification(
                            $meeting,
                            $registrant->personalized_join_url
                        ));
                    } else {
                        $registrant->user->notify(new MeetingReminderNotification(
                            $meeting,
                            $registrant->personalized_join_url,
                            $hours
                        ));
                    }

                    $registrant->markReminderSent();
                    $sentCount++;
                    $totalSent++;
                } catch (\Exception $e) {
                    Log::error('Failed to send reminder', [
                        'meeting_id' => $meeting->id,
                        'user_id' => $registrant->user_id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            $this->info("✅ Sent {$sentCount} reminders for meeting: {$meeting->topic}");
        }

        $this->info("🎯 Total reminders sent: {$totalSent}");
        Log::info("Meeting reminders sent", ['total' => $totalSent, 'hours' => $hours]);

        return Command::SUCCESS;
    }
}
