<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZoomMeetingRegistrant extends Model
{
    use HasFactory;

    protected $fillable = [
        'zoom_meeting_id',
        'user_id',
        'meeting_id',
        'email',
        'first_name',
        'registrant_id',
        'join_url',
        'personalized_join_url',
        'status',
        'is_manual',
        'is_auto',
        'is_recurring_exempt',
        'invitation_sent_at',
        'reminder_sent_at',
    ];

    protected $casts = [
        'is_manual' => 'boolean',
        'is_auto' => 'boolean',
        'is_recurring_exempt' => 'boolean',
        'invitation_sent_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
    ];

    /**
     * Get the meeting this registrant belongs to
     */
    public function meeting()
    {
        return $this->belongsTo(ZoomMeeting::class, 'zoom_meeting_id');
    }

    /**
     * Get the user (if linked)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if invitation has been sent
     */
    public function invitationSent(): bool
    {
        return !is_null($this->invitation_sent_at);
    }

    /**
     * Check if reminder has been sent
     */
    public function reminderSent(): bool
    {
        return !is_null($this->reminder_sent_at);
    }

    /**
     * Mark invitation as sent
     */
    public function markInvitationSent()
    {
        $this->update(['invitation_sent_at' => now()]);
    }

    /**
     * Mark reminder as sent
     */
    public function markReminderSent()
    {
        $this->update(['reminder_sent_at' => now()]);
    }

    /**
     * Scope for registered status
     */
    public function scopeRegistered($query)
    {
        return $query->where('status', 'registered');
    }

    /**
     * Scope for auto-registered users
     */
    public function scopeAuto($query)
    {
        return $query->where('is_auto', true);
    }

    /**
     * Scope for manually added users
     */
    public function scopeManual($query)
    {
        return $query->where('is_manual', true);
    }
}

