@component('vendor.notifications.email')
    @slot('title', 'Reset Your Password')

    <p style="margin-bottom: 20px; line-height: 1.6;">
        Hello! You are receiving this email because we received a password reset request for your account.
    </p>

    <div style="text-align: center; margin: 30px 0;">
        <a href="{{ $actionUrl }}" class="button" style="display: inline-block; padding: 12px 24px; background-color: #e53e3e; color: white; text-decoration: none; border-radius: 4px; font-weight: 600;">
            {{ $actionText }}
        </a>
    </div>

    <p style="margin: 20px 0; line-height: 1.6;">
        If you did not request a password reset, no further action is required.
    </p>

    @if(isset($expiresIn))
    <p style="margin: 20px 0; line-height: 1.6;">
        This password reset link will expire in {{ $expiresIn }} minutes.
    </p>
    @endif

    @slot('subcopy')
        <p style="margin: 0; font-size: 14px; color: #718096;">
            If you're having trouble clicking the "{{ $actionText }}" button, copy and paste the URL below into your web browser:
        </p>
        <p style="margin: 10px 0 0 0; font-size: 14px; color: #e53e3e; word-break: break-all;">
            {{ $displayableActionUrl ?? $actionUrl }}
        </p>
    @endslot
@endcomponent
