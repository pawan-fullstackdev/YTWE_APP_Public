<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RecordingAccess extends Model
{
    use HasFactory;

    protected $fillable = [
        'recording_id',
        'user_id',
        'subscription_id',
        'zoom_meeting_id',
        'status',
        'access_started_at',
        'access_expires_at',
        'session_deducted_at',
    ];

    protected $casts = [
        'access_started_at' => 'datetime',
        'access_expires_at' => 'datetime',
        'session_deducted_at' => 'datetime',
    ];

    public function recording()
    {
        return $this->belongsTo(Recording::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function meeting()
    {
        return $this->belongsTo(ZoomMeeting::class, 'zoom_meeting_id');
    }

    /**
     * Check if access is still valid (not expired)
     */
    public function isValid(): bool
    {
        return $this->access_expires_at && $this->access_expires_at->isFuture();
    }

    /**
     * Get remaining access time in hours
     */
    public function remainingHours(): int
    {
        if (!$this->isValid()) {
            return 0;
        }

        return (int) now()->diffInHours($this->access_expires_at, false);
    }

    /**
     * Scope for active accesses
     */
    public function scopeActive($query)
    {
        return $query->where('access_expires_at', '>', now());
    }
}
