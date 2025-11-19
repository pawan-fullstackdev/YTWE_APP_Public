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

    public function accesses()
    {
        return $this->hasMany(RecordingAccess::class);
    }
}
