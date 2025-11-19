<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecordingAccess extends Model
{
    use HasFactory;

    protected $fillable = [
        'recording_id',
        'user_id',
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
}
