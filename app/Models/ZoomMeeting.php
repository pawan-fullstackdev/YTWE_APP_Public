<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class ZoomMeeting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'class_schedule_id',
        'meeting_id',
        'topic',
        'description',
        'start_time',
        'duration',
        'join_url',
        'start_url',
        'password',
        'status',
        'settings',
        'created_by',
        'participants_count',
        'meeting_type',
        'recurrence_pattern',
        'parent_meeting_id',
        'occurrence_id',
        'meeting_uuid',
        'uuid',
        'authentication_required',
        'authentication_domains',
        'waiting_room_enabled',
        'sync_status',
        'last_synced_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'recurrence_pattern' => 'array',
        'authentication_required' => 'boolean',
        'authentication_domains' => 'array',
        'waiting_room_enabled' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    /**
     * Accessor to convert start_time to Asia/Kolkata timezone when retrieved
     */
    public function getStartTimeAttribute($value)
    {
        if (!$value) {
            return null;
        }
        
        // Parse the value and convert to Asia/Kolkata timezone
        return \Carbon\Carbon::parse($value, 'UTC')->setTimezone('Asia/Kolkata');
    }

    /**
     * Mutator to ensure start_time is stored in UTC
     */
    public function setStartTimeAttribute($value)
    {
        if (!$value) {
            $this->attributes['start_time'] = null;
            return;
        }
        
        // Convert to UTC before storing
        $this->attributes['start_time'] = \Carbon\Carbon::parse($value)->setTimezone('UTC')->format('Y-m-d H:i:s');
    }

    /** 
     * ??? Zoom Meeting Participant Count Update
     * This ensures every time attendance is synced, 
     * the participants_count field reflects the actual number of attendees.
     */
    public function updateParticipantCount()
    {
        $count = $this->attendances()->count();
        $this->participants_count = $count;
        $this->saveQuietly();
    }

    /**
     * Relationships
     */
    public function attendances()
    { 
      return $this->hasMany(\App\Models\MeetingAttendance::class, 'zoom_meeting_id');
    }

    public function participants()
    {
    return $this->belongsToMany(
        \App\Models\User::class,
        'meeting_attendances',
        'zoom_meeting_id',
        'user_id'
    )->withPivot('join_time', 'leave_time', 'duration', 'status', 'notes')
     ->withTimestamps();
}


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get registrants for this meeting
     */
    public function registrants()
    {
        return $this->hasMany(\App\Models\ZoomMeetingRegistrant::class, 'zoom_meeting_id');
    }

    /**
     * Get invitations for this meeting
     */
    public function invitations()
    {
        return $this->hasMany(MeetingInvitation::class, 'zoom_meeting_id');
    }

    public function recordings()
    {
        return $this->hasMany(Recording::class, 'zoom_meeting_id');
    }

    public function recordingAccesses()
    {
        return $this->hasManyThrough(RecordingAccess::class, Recording::class, 'zoom_meeting_id', 'recording_id');
    }

    /**
     * Get parent meeting (for recurring instances)
     */
    public function parentMeeting()
    {
        return $this->belongsTo(ZoomMeeting::class, 'parent_meeting_id');
    }

    /**
     * Get child occurrences (for recurring meetings)
     */
    public function occurrences()
    {
        return $this->hasMany(ZoomMeeting::class, 'parent_meeting_id');
    }

    /**
     * Scopes
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>', now())
                     ->where('status', 'scheduled')
                     ->orderBy('start_time', 'asc');
    }

    public function scopePast($query)
    {
        return $query->where('start_time', '<=', now())
                     ->orderBy('start_time', 'desc');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('start_time', Carbon::today())
                     ->orderBy('start_time', 'asc');
    }

    /**
     * Scope for recurring meetings
     */
    public function scopeRecurring($query)
    {
        return $query->where('meeting_type', 'recurring');
    }

    /**
     * Scope for one-time meetings
     */
    public function scopeOneTime($query)
    {
        return $query->where('meeting_type', 'one-time');
    }

    /**
     * Accessors
     */
    public function getAttendanceRateAttribute()
    {
        $total = $this->attendances->count();
        if ($total === 0) return 0;
        
        $attended = $this->attendances->where('status', 'joined')->count();
        return round(($attended / $total) * 100, 2);
    }

    public function getIsUpcomingAttribute()
    {
        return $this->start_time > now();
    }

    public function getIsPastAttribute()
    {
        return $this->start_time < now();
    }

    public function getFormattedStartTimeAttribute()
    {
        return $this->start_time->format('d M Y, h:i A');
    }

    /**
     * Check if meeting is recurring
     */
    public function isRecurring(): bool
    {
        return $this->meeting_type === 'recurring';
    }

    /**
     * Get invited users count
     */
    public function getInvitedUsersCountAttribute()
    {
        return $this->registrants()->count();
    }

    /**
     * Get attendance count
     */
    public function getAttendanceCountAttribute()
    {
        return $this->attendances()->count();
    }

    /**
     * Get valid subscribers for auto-invite
     */
    public static function getValidSubscribers()
    {
        return User::whereHas('subscription', function ($query) {
            $query->where('remaining_sessions', '>', 0)
                  ->where('valid_until', '>=', now())
                  ->where('status', 'active');
        })->with('subscription.plan')
          ->orderBy('name', 'asc')
          ->get();
    }
}

