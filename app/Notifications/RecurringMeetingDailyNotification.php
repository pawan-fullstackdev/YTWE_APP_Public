<?php

namespace App\Notifications;

use App\Models\ZoomMeeting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RecurringMeetingDailyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $meeting;
    protected $joinUrl;

    public function __construct(ZoomMeeting $meeting, $joinUrl = null)
    {
        $this->meeting = $meeting;
        $this->joinUrl = $joinUrl ?? $meeting->join_url;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $meetingTime = $this->meeting->start_time->format('h:i A');
        $todayDate = $this->meeting->start_time->format('l, F j, Y');

        return (new MailMessage)
            ->subject("Today's Yoga Session - {$this->meeting->topic}")
            ->greeting("Good Morning {$notifiable->name}! 🌅")
            ->line("Your yoga session is scheduled for today:")
            ->line("**{$this->meeting->topic}**")
            ->line("📅 **Today:** {$todayDate}")
            ->line("⏰ **Time:** {$meetingTime} (IST)")
            ->line("⏱️ **Duration:** {$this->meeting->duration} minutes")
            ->line("---")
            ->line("This is part of your recurring yoga series. Start your day with mindfulness and movement!")
            ->line("---")
            ->action('Join Today\'s Session', $this->joinUrl)
            ->when($this->meeting->password, function ($mail) {
                return $mail->line("🔐 **Meeting Password:** {$this->meeting->password}");
            })
            ->line("Let's make today amazing! 🌸")
            ->salutation("Namaste,\nYoga Time Team");
    }
}
