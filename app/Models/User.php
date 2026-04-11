<?php

namespace App\Models;

use App\Models\ZoomMeeting;
use App\Models\ClassSchedule;
use App\Models\ClassModel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Notifications\ResetPassword;
use App\Notifications\VerifyEmailNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_photo_path',
        'phone',
        'date_of_birth',
        'city',
        'bio',
        'website',
        'location',
        'current_streak',
        'max_streak',
        'last_class_attended_at',
    ];

    /**
     * Attributes hidden from serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_class_attended_at' => 'date',
    ];

    /**
     * Default values for attributes.
     */
    protected $attributes = [
        'role' => 'user',
        'bio' => null,
        'website' => null,
        'location' => null,
        'phone' => null,
        'date_of_birth' => null,
        'city' => null,
        'active' => true,
        'current_streak' => 0,
        'max_streak' => 0,
    ];

    /**
     * Automatically hash passwords if not already hashed.
     */
    public function setPasswordAttribute($value)
    {
        if (!empty($value) && !preg_match('/^\$2[ayb]\$.{56}$/', $value)) {
            $value = bcrypt($value);
        }
        $this->attributes['password'] = $value;
    }

    /**
     * Update the user's streak based on new attendance.
     */
    public function updateStreak()
    {
        $today = now()->startOfDay();
        
        // If already attended today, do nothing
        if ($this->last_class_attended_at && $this->last_class_attended_at->isSameDay($today)) {
            return;
        }

        // If attended yesterday, increment streak
        if ($this->last_class_attended_at && $this->last_class_attended_at->isYesterday()) {
            $this->current_streak++;
        } else {
            // Missed a day or first class -> Reset to 1 (because they attended today)
            $this->current_streak = 1;
        }

        // Update Max Streak
        if ($this->current_streak > $this->max_streak) {
            $this->max_streak = $this->current_streak;
        }

        $this->last_class_attended_at = $today;
        $this->save();
    }

    /**
     * Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user requires a subscription to access features.
     * Admins do not require subscriptions.
     */
    public function requiresSubscription(): bool
    {
        return !$this->isAdmin();
    }

    /**
     * Check if user is active.
     */
    public function isActive(): bool
    {
        return $this->active === true;
    }

    /**
     * The Zoom meetings this user is attending.
     */
    public function zoomMeetings()
    {
        return $this->belongsToMany(ZoomMeeting::class, 'meeting_attendances', 'user_id', 'zoom_meeting_id')
            ->withPivot(['join_time', 'leave_time', 'duration', 'status', 'notes'])
            ->withTimestamps()
            ->using(MeetingAttendance::class);
    }

    /**
     * Meeting attendance records for this user.
     */
    public function meetingAttendances()
    {
        return $this->hasMany(MeetingAttendance::class);
    }

    /**
     * Class schedules this user is enrolled in.
     */
    public function classSchedules()
    {
        return $this->belongsToMany(ClassSchedule::class, 'class_schedule_user')
            ->withTimestamps();
    }

    /**
     * Classes this user is teaching (if instructor).
     */
    public function teachingClasses()
    {
        return $this->hasMany(ClassModel::class, 'instructor_id');
    }

    /**
     * The user's current active subscription.
     */
    public function subscription()
    {
        return $this->hasOne(\App\Models\Subscription::class)->latestOfMany();
    }

    public function recordingAccesses()
    {
        return $this->hasMany(\App\Models\RecordingAccess::class);
    }

    /**
     * All subscriptions (for history or renewals).
     */
    public function subscriptions()
    {
        return $this->hasMany(\App\Models\Subscription::class);
    }

    /**
     * Get the active subscription for deduction.
     */
    public function getActiveSubscriptionAttribute()
    {
        return $this->subscriptions()
            ->where('status', 'active')
            ->where('remaining_sessions', '>', 0)
            ->where(function ($q) {
                $q->whereNull('valid_until')
                  ->orWhereDate('valid_until', '>=', now());
            })
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();
    }
    /**
     * Send the password reset notification (custom template).
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }

    /**
     * Send the email verification notification (custom template).
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailNotification);
    }
}
