<p>Hi Admin,</p>

<p>A new user has just registered on the {{ config('app.name') }} portal:</p>

<ul>
    <li><strong>Name:</strong> {{ $user->name }}</li>
    <li><strong>Email:</strong> {{ $user->email }}</li>
    <li><strong>Phone:</strong> {{ $user->phone }}</li>
    <li><strong>Registered at:</strong> {{ now()->timezone(config('app.timezone'))->format('d M Y, h:i A') }}</li>
</ul>

<p>You can view this user from the admin Users section.</p>

<p>— {{ config('app.name') }} System</p>
