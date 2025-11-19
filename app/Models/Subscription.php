<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Subscription extends Model
{
    use HasFactory;

    public const STATUS_UPCOMING  = 'upcoming';
    public const STATUS_ACTIVE    = 'active';
    public const STATUS_EXPIRED   = 'expired';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_UPGRADED  = 'upgraded';

    protected $fillable = [
        'user_id',
        'plan_id',
        'upgraded_from_id',
        'remaining_sessions',
        'sessions_used',
        'valid_until',
        'activates_at',
        'activated_at',
        'ended_at',
        'status',
        'confirmed_sent',
        'expiry_reminder_sent',
        'expired_sent',
        'post_expiry_2_sent',
        'post_expiry_7_sent',
        'last_unused_reminder_sent_at',
    ];

    protected $casts = [
        'valid_until' => 'datetime',
        'activates_at' => 'datetime',
        'activated_at' => 'datetime',
        'ended_at' => 'datetime',
        'last_unused_reminder_sent_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function upgradedFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'upgraded_from_id');
    }

    public function upgrades(): HasMany
    {
        return $this->hasMany(self::class, 'upgraded_from_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(SubscriptionHistory::class);
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(SubscriptionRedemption::class);
    }

    public function getRemainingSessionsAttribute()
    {
        // ✅ Handles both column names safely
        return $this->attributes['remaining_sessions'] ?? $this->attributes['sessions_remaining'] ?? 0;
    }

    /** Scope for active subscriptions */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE)
                     ->where(function ($q) {
                         $q->whereNull('valid_until')->orWhereDate('valid_until', '>=', now());
                     });
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', self::STATUS_UPCOMING);
    }

    public function scopeCurrent($query)
    {
        return $query->whereIn('status', [self::STATUS_ACTIVE, self::STATUS_UPCOMING])
            ->orderByRaw("CASE WHEN status = ? THEN 0 ELSE 1 END", [self::STATUS_ACTIVE])
            ->orderBy('activates_at');
    }

    /** Scope for expired subscriptions */
    public function scopeExpired($query)
    {
        return $query->where('status', self::STATUS_EXPIRED)
                     ->orWhereDate('valid_until', '<', now());
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE
            && $this->remaining_sessions > 0
            && (!$this->valid_until || $this->valid_until->isFuture());
    }

    public function daysRemaining(): int
    {
        if (!$this->valid_until) {
            return 0;
        }

        return now()->startOfDay()->diffInDays($this->valid_until->startOfDay(), false);
    }
}
