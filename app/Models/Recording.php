<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recording extends Model
{
    use HasFactory;

    protected $fillable = [
        'zoom_meeting_id',
        'zoom_meeting_uuid',
        'zoom_recording_id',
        'topic',
        'play_url',
        'status',
        'recorded_at',
        'expires_at',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function meeting()
    {
        return $this->belongsTo(ZoomMeeting::class, 'zoom_meeting_id');
    }

    /**
     * Accessor to convert recorded_at to Asia/Kolkata timezone when retrieved
     */
    public function getRecordedAtAttribute($value)
    {
        if (!$value) {
            return null;
        }
        return \Carbon\Carbon::parse($value, 'UTC')->setTimezone('Asia/Kolkata');
    }

    /**
     * Mutator to ensure recorded_at is stored in UTC
     */
    public function setRecordedAtAttribute($value)
    {
        if (!$value) {
            $this->attributes['recorded_at'] = null;
            return;
        }
        $this->attributes['recorded_at'] = \Carbon\Carbon::parse($value)->setTimezone('UTC')->format('Y-m-d H:i:s');
    }

    /**
     * Accessor to convert expires_at to Asia/Kolkata timezone when retrieved
     */
    public function getExpiresAtAttribute($value)
    {
        if (!$value) {
            return null;
        }
        return \Carbon\Carbon::parse($value, 'UTC')->setTimezone('Asia/Kolkata');
    }

    /**
     * Mutator to ensure expires_at is stored in UTC
     */
    public function setExpiresAtAttribute($value)
    {
        if (!$value) {
            $this->attributes['expires_at'] = null;
            return;
        }
        $this->attributes['expires_at'] = \Carbon\Carbon::parse($value)->setTimezone('UTC')->format('Y-m-d H:i:s');
    }

    public function accesses()
    {
        return $this->hasMany(RecordingAccess::class);
    }
}
