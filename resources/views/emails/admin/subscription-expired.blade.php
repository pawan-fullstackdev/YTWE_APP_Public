@php($plan = $subscription->plan)
@php($user = $subscription->user)

<p>Hi Admin,</p>

<p>A subscription has just expired:</p>

<ul>
    <li><strong>User:</strong> {{ $user?->name }} ({{ $user?->email }})</li>
    <li><strong>Plan:</strong> {{ $plan?->name }}</li>
    <li><strong>Expired on:</strong> {{ optional($subscription->valid_until)->timezone(config('app.timezone'))->format('d M Y, h:i A') ?? 'N/A' }}</li>
    <li><strong>Remaining Sessions:</strong> {{ $subscription->remaining_sessions }}</li>
</ul>

<p>You can follow up with the user or offer a renewal from the admin Subscriptions section.</p>

<p>— {{ config('app.name') }} System</p>
