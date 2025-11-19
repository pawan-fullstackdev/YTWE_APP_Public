<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'instructor_id',
        'start_time',
        'end_time',
        'recurring',
        'day_of_week',
    ];

    protected $dates = [
        'start_time',
        'end_time',
    ];

    public function class()
    {
        return $this->belongsTo(\App\Models\ClassModel::class, 'class_id');
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function zoomMeeting()
    {
        return $this->hasOne(ZoomMeeting::class, 'class_schedule_id');
    }
    
    /**
     * The users that are enrolled in this class schedule.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'class_schedule_user')
            ->withTimestamps();
    }
}
