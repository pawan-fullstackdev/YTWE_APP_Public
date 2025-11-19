<?php

namespace App\Http\Middleware;

use App\Models\Subscription;
use App\Services\SubscriptionLifecycleService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureActiveSubscriptionState
{
    public function __construct(private SubscriptionLifecycleService $lifecycleService)
    {
    }

    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user) {
            Subscription::query()
                ->where('user_id', $user->id)
                ->where('status', Subscription::STATUS_ACTIVE)
                ->where(function ($query) {
                    $query->where(function ($expiryQuery) {
                        $expiryQuery->whereNotNull('valid_until')
                            ->where('valid_until', '<', now());
                    })->orWhere(function ($sessionsQuery) {
                        $sessionsQuery->where('remaining_sessions', '<=', 0)
                            ->whereNull('valid_until');
                    });
                })
                ->orderBy('id')
                ->chunkById(25, function ($subscriptions) {
                    foreach ($subscriptions as $subscription) {
                        $this->lifecycleService->closeAsExpired($subscription);
                    }
                });

            $this->lifecycleService->activateNext($user);
        }

        return $next($request);
    }
}
