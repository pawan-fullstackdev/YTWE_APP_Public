<?php

namespace App\Mail;

use App\Models\TrialIntake;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TrialRequestNotification extends Mailable
{
    use Queueable, SerializesModels;

    public TrialIntake $trialIntake;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(TrialIntake $trialIntake)
    {
        $this->trialIntake = $trialIntake;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'New Trial Request - ' . $this->trialIntake->name,
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'emails.trial-request',
            with: [
                'intake' => $this->trialIntake,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
