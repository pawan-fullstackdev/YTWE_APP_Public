@php($plan = $subscription->plan)
@php($user = $subscription->user)

<p>Hi Admin,</p>

<p>A subscription has just been purchased in the {{ config('app.name') }} portal:</p>

<ul>
    <li><strong>User:</strong> {{ $user?->name }} ({{ $user?->email }})</li>
    <li><strong>Plan:</strong> {{ $plan?->name }}</li>
    <li><strong>Status:</strong> {{ ucfirst($subscription->status) }}</li>
    <li><strong>Activated at:</strong> {{ optional($subscription->activated_at)->timezone(config('app.timezone'))->format('d M Y, h:i A') ?? 'N/A' }}</li>
</ul>

<p>You can review this subscription from the admin Subscriptions section.</p>

<p>— {{ config('app.name') }} System</p>
