<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class MeetingAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'zoom_meeting_id',
        'user_id',
        'subscription_id',
        'zoom_email',
        'zoom_name',
        'zoom_participant_id',
        'zoom_user_id',
        'zoom_registrant_id',
        'join_time',
        'leave_time',
        'duration',
        'status',
        'session_deducted_at',
        'notes',
    ];

    protected $casts = [
        'join_time' => 'datetime',
        'leave_time' => 'datetime',
        'session_deducted_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function meeting()
    {
        return $this->belongsTo(ZoomMeeting::class, 'zoom_meeting_id');
    }

    public function zoomMeeting()
    {
        return $this->belongsTo(ZoomMeeting::class, 'zoom_meeting_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scopes
     */
    public function scopeJoined($query)
    {
        return $query->where('status', 'joined');
    }

    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    public function scopeInvited($query)
    {
        return $query->where('status', 'invited');
    }

    /**
     * Accessors & Mutators
     */
    public function getFormattedDurationAttribute()
    {
        if (!$this->duration) return 'N/A';
        
        $hours = floor($this->duration / 60);
        $minutes = $this->duration % 60;
        
        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }
        return "{$minutes}m";
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'joined' => '<span class="badge bg-success">Joined</span>',
            'absent' => '<span class="badge bg-danger">Absent</span>',
            'left' => '<span class="badge bg-info">Left Early</span>',
            default => '<span class="badge bg-warning">Invited</span>',
        };
    }

    public function getDurationInMinutesAttribute()
    {
        if ($this->join_time && $this->leave_time) {
            return $this->join_time->diffInMinutes($this->leave_time);
        }
        return 0;
    }

    public function getAttendanceStatusAttribute()
    {
        if ($this->status === 'joined' && $this->duration > 0) {
            $duration = $this->duration;
            if ($duration >= 45) return 'Fully Attended';
            if ($duration >= 20) return 'Partially Attended';
            return 'Barely Attended';
        }
        return ucfirst($this->status);
    }

    /**
     * Name to display when user relation is missing.
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->user) {
            return $this->user->name ?? 'Unknown';
        }

        return $this->zoom_name
            ?? ($this->zoom_email ? ucwords(str_replace('.', ' ', strstr($this->zoom_email, '@', true) ?: 'Guest')) : 'Guest Participant');
    }

    /**
     * Email to display when user relation is missing.
     */
    public function getDisplayEmailAttribute(): ?string
    {
        if ($this->user) {
            return $this->user->email;
        }

        return $this->zoom_email;
    }
}
