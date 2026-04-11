<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Plan Purchase Request</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .info-box {
            background: #f9fafb;
            border-left: 4px solid #DC2626;
            padding: 15px;
            margin: 20px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #6b7280;
        }
        .value {
            color: #111827;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: #DC2626;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
        }
        .button:hover {
            background: #B91C1C;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
        .message-box {
            background: #fef3c7;
            border: 1px solid #fbbf24;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 New Plan Purchase Request</h1>
        </div>
        
        <div class="content">
            <p>Hello Admin,</p>
            
            <p>A new plan purchase request has been submitted. Please review the details below:</p>
            
            <div class="info-box">
                <h3 style="margin-top: 0; color: #DC2626;">User Information</h3>
                <div class="info-row">
                    <span class="label">Name:</span>
                    <span class="value">{{ $planRequest->user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Email:</span>
                    <span class="value">{{ $planRequest->user->email }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Phone:</span>
                    <span class="value">{{ $planRequest->user->phone ?? 'N/A' }}</span>
                </div>
            </div>
            
            <div class="info-box">
                <h3 style="margin-top: 0; color: #DC2626;">Plan Details</h3>
                <div class="info-row">
                    <span class="label">Plan Name:</span>
                    <span class="value">{{ optional($planRequest->plan)->name ?? 'Custom Top-up' }}</span>
                </div>
                @if($planRequest->isValidityExtension())
                    <div class="info-row">
                        <span class="label">Request Type:</span>
                        <span class="value" style="color: #ea580c; font-weight: bold;">Validity Extension</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Requested Days:</span>
                        <span class="value">{{ $planRequest->custom_days }} days</span>
                    </div>
                    @if($planRequest->subscription)
                        <div class="info-row">
                            <span class="label">Current Expiry:</span>
                            <span class="value">{{ optional($planRequest->subscription->valid_until)->format('M d, Y') ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">New Expiry (Est.):</span>
                            <span class="value">{{ optional($planRequest->subscription->valid_until)->addDays($planRequest->custom_days)->format('M d, Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Remaining Sessions:</span>
                            <span class="value">{{ $planRequest->subscription->remaining_sessions }}</span>
                        </div>
                    @endif
                @elseif($planRequest->isCustomTopUp())
                    <div class="info-row">
                        <span class="label">Request Type:</span>
                        <span class="value" style="color: #dc2626; font-weight: bold;">Session Top-Up</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Requested Sessions:</span>
                        <span class="value">{{ $planRequest->custom_sessions }}</span>
                    </div>
                    @if($planRequest->subscription)
                        <div class="info-row">
                            <span class="label">Current Validity Until:</span>
                            <span class="value">{{ optional($planRequest->subscription->valid_until)->format('M d, Y') ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Remaining Sessions:</span>
                            <span class="value">{{ $planRequest->subscription->remaining_sessions }}</span>
                        </div>
                    @endif
                @else
                    <div class="info-row">
                        <span class="label">Price:</span>
                        <span class="value">₹{{ number_format(optional($planRequest->plan)->price ?? 0, 2) }}</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Sessions:</span>
                        <span class="value">{{ optional($planRequest->plan)->sessions }}</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Validity:</span>
                        <span class="value">{{ optional($planRequest->plan)->validity_days }} days</span>
                    </div>
                @endif
            </div>
            
            @if($planRequest->message)
                <div class="message-box">
                    <strong>User Message:</strong>
                    <p style="margin: 10px 0 0 0;">{{ $planRequest->message }}</p>
                </div>
            @endif
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('admin.subscriptions.index') }}" class="button">
                    View in Admin Panel
                </a>
            </div>
            
            <p style="color: #6b7280; font-size: 14px;">
                <strong>Request ID:</strong> #{{ $planRequest->id }}<br>
                <strong>Requested At:</strong> {{ $planRequest->requested_at->format('M d, Y h:i A') }}
            </p>
        </div>
        
        <div class="footer">
            <p>This is an automated email from {{ config('app.name') }}.</p>
            <p>Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>
