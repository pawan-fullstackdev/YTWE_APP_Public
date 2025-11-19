<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subscription_order_id',
        'razorpay_payment_id',
        'razorpay_order_id',
        'razorpay_signature',
        'status',
        'captured_at',
        'amount',
        'currency',
        'payment_method',
        'error_code',
        'error_description',
        'payload',
    ];

    protected $casts = [
        'captured_at' => 'datetime',
        'amount' => 'integer',
        'payload' => 'array',
    ];

    public const STATUS_CREATED = 'created';
    public const STATUS_AUTHORIZED = 'authorized';
    public const STATUS_CAPTURED = 'captured';
    public const STATUS_FAILED = 'failed';

    public function order()
    {
        return $this->belongsTo(SubscriptionOrder::class, 'subscription_order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForAdminOverview($query)
    {
        return $query->whereHas('user', fn ($builder) => $builder->where('role', '!=', 'admin'));
    }
}
