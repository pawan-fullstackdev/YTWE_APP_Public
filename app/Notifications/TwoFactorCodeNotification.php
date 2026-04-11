<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorCodeNotification extends Notification
{

    protected string $code;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $code)
    {
        $this->code = $code;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🔐 Admin Login Code: ' . $this->code . ' - ' . config('app.name'))
            ->greeting('Hello ' . ($notifiable->name ?? 'Admin') . ',')
            ->line('Your admin verification code is:')
            ->line(new \Illuminate\Support\HtmlString(
                '<div style="text-align:center;margin:20px 0;">
                    <span style="display:inline-block;background:#dc2626;color:#fff;font-size:28px;font-weight:bold;letter-spacing:8px;padding:15px 30px;border-radius:8px;">' . $this->code . '</span>
                </div>'
            ))
            ->line('This code expires in 10 minutes.')
            ->line('If you did not request this, please ignore this email.')
            ->salutation('— ' . config('app.name'));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'code' => $this->code,
        ];
    }
}
