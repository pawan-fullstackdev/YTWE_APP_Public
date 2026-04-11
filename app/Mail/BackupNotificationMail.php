<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BackupNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $type;
    public $filename;
    public $size;
    public $date;
    public $downloadUrl;

    /**
     * Create a new message instance.
     */
    public function __construct($type, $filename, $size, $date, $downloadUrl)
    {
        $this->type = $type;
        $this->filename = $filename;
        $this->size = $size;
        $this->date = $date;
        $this->downloadUrl = $downloadUrl;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject("{$this->type} Backup Successful - " . env('APP_NAME'))
                    ->view('emails.backup-notification');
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

