<p>Hi Admin,</p>

<p>A new Zoom meeting has been created:</p>

<ul>
    <li><strong>Topic:</strong> {{ $meeting->topic }}</li>
    <li><strong>Meeting ID:</strong> {{ $meeting->meeting_id }}</li>
    <li><strong>Start Time:</strong> {{ optional($meeting->start_time)->timezone(config('app.timezone'))->format('d M Y, h:i A') }}</li>
    <li><strong>Duration:</strong> {{ $meeting->duration }} minutes</li>
</ul>

<p>You can manage this meeting from the admin Zoom Meetings section.</p>

<p>— {{ config('app.name') }} System</p>
