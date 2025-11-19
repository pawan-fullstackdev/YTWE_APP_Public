<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sessions',
        'validity_days',
        'price',
        'recommended_for',
    ];

    /**
     * Relationship with subscriptions.
     */
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
