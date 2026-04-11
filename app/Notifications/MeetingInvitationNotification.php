<?php

namespace App\Notifications;

use App\Models\ZoomMeeting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class MeetingInvitationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $meeting;
    protected $joinUrl;
    protected $recipientName;

    public function __construct(ZoomMeeting $meeting, $joinUrl = null, ?string $recipientName = null)
    {
        $this->meeting = $meeting;
        $this->joinUrl = $joinUrl ?? $meeting->join_url;
        $this->recipientName = $recipientName;
    }

    public function via($notifiable)
    {
        return ['mail', 'database', 'broadcast'];
    }

    public function toMail($notifiable)
    {
        $meetingDate = $this->meeting->start_time->format('l, F j, Y');
        $meetingTime = $this->meeting->start_time->format('h:i A');
        $duration = $this->meeting->duration;
        $recipientName = $this->recipientName ?? data_get($notifiable, 'name', 'Guest');

        return (new MailMessage)
            ->subject("You're Invited: {$this->meeting->topic}")
            ->greeting("Hi {$recipientName},")
            ->line('You are invited to join our upcoming yoga session:')
            ->line('<strong>Session Name:</strong> ' . e($this->meeting->topic))
            ->line('<strong>Date:</strong> ' . e($meetingDate))
            ->line('<strong>Time:</strong> ' . e($meetingTime) . ' (IST)')
            ->line('<strong>Duration:</strong> ' . e($duration) . ' minutes')
            ->line('<strong>Instructor:</strong> Prachi Dhillon')
            ->when($this->meeting->description, function ($mail) {
                return $mail->line('<strong>About the session:</strong> ' . e($this->meeting->description));
            })
            ->line(' ')
            ->action('Join Zoom Meeting', $this->joinUrl)
            ->line("If the button doesn't work, copy and paste this link in your browser:")
            ->line($this->joinUrl)
            ->when($this->meeting->password, function ($mail) {
                return $mail->line("Meeting Password: {$this->meeting->password}");
            })
            ->line(' ')
            ->line('<strong>Tips before you join:</strong>')
            ->line('Please sign in with the same email that received this invite.')
            ->line('Join 5 minutes early to settle in and test your audio/video.')
            ->line('Keep your mat, water bottle, and a smile handy!')
            ->line(' ')
            ->line("See you on the mat!")
            ->salutation("Namaste, " . config('app.name') . " Team");
    }

    public function toBroadcast($notifiable)
    {
        $meetingDate = $this->meeting->start_time->format('M j, Y');
        $meetingTime = $this->meeting->start_time->format('h:i A');
        
        return new BroadcastMessage([
            'title' => 'Meeting Invitation',
            'body' => "You're invited to {$this->meeting->topic} on {$meetingDate} at {$meetingTime}",
            'type' => 'meeting_invitation',
            'meeting_id' => $this->meeting->id,
            'meeting_topic' => $this->meeting->topic,
            'start_time' => $this->meeting->start_time->toDateTimeString(),
        ]);
    }

    public function toDatabase($notifiable): array
    {
        $meetingDate = $this->meeting->start_time->format('M j, Y');
        $meetingTime = $this->meeting->start_time->format('h:i A');
        
        return [
            'type' => 'meeting_invitation',
            'title' => 'Meeting Invitation',
            'body' => "You're invited to {$this->meeting->topic} on {$meetingDate} at {$meetingTime}",
            'meeting_id' => $this->meeting->id,
            'meeting_topic' => $this->meeting->topic,
            'start_time' => $this->meeting->start_time->toDateTimeString(),
            'join_url' => $this->joinUrl,
        ];
    }
}

