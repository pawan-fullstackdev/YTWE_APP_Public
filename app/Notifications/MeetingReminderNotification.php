<?php

namespace App\Notifications;

use App\Models\ZoomMeeting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MeetingReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $meeting;
    protected $joinUrl;
    protected $hoursUntil;

    public function __construct(ZoomMeeting $meeting, $joinUrl = null, $hoursUntil = 24)
    {
        $this->meeting = $meeting;
        $this->joinUrl = $joinUrl ?? $meeting->join_url;
        $this->hoursUntil = $hoursUntil;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $meetingTime = $this->meeting->start_time->format('h:i A');
        $meetingDate = $this->meeting->start_time->format('l, F j, Y');
        
        $timeText = $this->hoursUntil >= 24 
            ? 'tomorrow' 
            : "in {$this->hoursUntil} hour" . ($this->hoursUntil > 1 ? 's' : '');

        return (new MailMessage)
            ->subject("Reminder: Yoga Session {$timeText} - {$this->meeting->topic}")
            ->greeting("Hello {$notifiable->name}! 🧘‍♀️")
            ->line("This is a friendly reminder about your upcoming yoga session {$timeText}:")
            ->line("**{$this->meeting->topic}**")
            ->line("📅 **Date:** {$meetingDate}")
            ->line("⏰ **Time:** {$meetingTime} (IST)")
            ->line("⏱️ **Duration:** {$this->meeting->duration} minutes")
            ->line("---")
            ->line("**Quick Checklist:**")
            ->line("✓ Find a quiet, comfortable space")
            ->line("✓ Have your yoga mat ready")
            ->line("✓ Wear comfortable clothing")
            ->line("✓ Keep water nearby")
            ->line("✓ Join 5 minutes early to settle in")
            ->line("---")
            ->action('Join Zoom Meeting Now', $this->joinUrl)
            ->when($this->meeting->password, function ($mail) {
                return $mail->line("🔐 **Meeting Password:** {$this->meeting->password}");
            })
            ->line("See you on the mat! 🌸")
            ->salutation("Namaste,\nYoga Time Team");
    }
}
