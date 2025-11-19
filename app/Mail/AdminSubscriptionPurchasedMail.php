<?php

namespace App\Mail;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminSubscriptionPurchasedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Subscription $subscription)
    {
        $this->subscription->loadMissing(['plan', 'user']);
    }

    public function build(): self
    {
        return $this->subject('Subscription Purchased - ' . optional($this->subscription->plan)->name)
            ->view('emails.admin.subscription-purchased');
    }
}
