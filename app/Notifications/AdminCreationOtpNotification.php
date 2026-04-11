<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminCreationOtpNotification extends Notification
{

    protected string $code;
    protected string $adminName;
    protected string $adminEmail;
    protected string $createdBy;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $code, string $adminName, string $adminEmail, string $createdBy)
    {
        $this->code = $code;
        $this->adminName = $adminName;
        $this->adminEmail = $adminEmail;
        $this->createdBy = $createdBy;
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
            ->subject('🔐 Admin Creation OTP - ' . config('app.name'))
            ->greeting('Security Verification Required')
            ->line('A new admin account is being created:')
            ->line(new \Illuminate\Support\HtmlString(
                '<div style="background:#f3f4f6;padding:15px;border-radius:8px;margin:15px 0;">
                    <strong>Name:</strong> ' . $this->adminName . '<br>
                    <strong>Email:</strong> ' . $this->adminEmail . '<br>
                    <strong>Created By:</strong> ' . $this->createdBy . '
                </div>'
            ))
            ->line('Verification code:')
            ->line(new \Illuminate\Support\HtmlString(
                '<div style="text-align:center;margin:20px 0;">
                    <span style="display:inline-block;background:#dc2626;color:#fff;font-size:28px;font-weight:bold;letter-spacing:8px;padding:15px 30px;border-radius:8px;">' . $this->code . '</span>
                </div>'
            ))
            ->line('This code expires in 10 minutes.')
            ->line('If you did not authorize this, please contact support immediately.')
            ->salutation('— ' . config('app.name') . ' Security');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'code' => $this->code,
            'admin_name' => $this->adminName,
            'admin_email' => $this->adminEmail,
        ];
    }
}
