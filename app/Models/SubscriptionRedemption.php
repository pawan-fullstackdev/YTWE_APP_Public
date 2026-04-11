<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionRedemption extends Model
{
    use HasFactory;

    protected $fillable = [
        'subscription_id',
        'user_id',
        'sessions_used',
        'remaining_after',
        'redeemed_at',
        'source',
        'meta',
    ];

    protected $casts = [
        'redeemed_at' => 'datetime',
        'meta' => 'array',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
