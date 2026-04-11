<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminUserRegisteredMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user)
    {
        // Ensure relations are available if needed later
        $this->user->refresh();
    }

    public function build(): self
    {
        return $this->subject('New User Registered - ' . config('app.name'))
            ->view('emails.admin.user-registered');
    }
}
