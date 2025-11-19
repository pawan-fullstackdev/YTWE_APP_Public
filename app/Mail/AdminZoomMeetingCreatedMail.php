<?php

namespace App\Mail;

use App\Models\ZoomMeeting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminZoomMeetingCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ZoomMeeting $meeting)
    {
    }

    public function build(): self
    {
        return $this->subject('New Zoom Meeting Created - ' . $this->meeting->topic)
            ->view('emails.admin.zoom-meeting-created');
    }
}
