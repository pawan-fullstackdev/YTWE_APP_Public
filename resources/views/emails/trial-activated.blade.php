<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trial Activated</title>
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
        .header img {
            height: 60px;
            width: auto;
            margin-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .content {
            padding: 40px 30px;
        }
        .highlight-box {
            background: #fef2f2;
            border-left: 4px solid #DC2626;
            padding: 20px;
            margin: 25px 0;
            border-radius: 4px;
        }
        .plan-details {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #6b7280;
            font-weight: bold;
        }
        .detail-value {
            color: #111827;
            font-weight: bold;
        }
        .action-button {
            display: inline-block;
            padding: 16px 40px;
            background: #DC2626;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 8px;
            margin: 30px 0;
            font-weight: bold;
            font-size: 16px;
            text-align: center;
        }
        .action-button:hover {
            background: #B91C1C;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('storage/YTWE-Logo.png') }}" alt="{{ config('app.name') }} Logo">
            <h1>Trial Activated</h1>
            <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 14px;">Your Wellness Journey Begins Here</p>
        </div>
        
        <div class="content">
            <p>Namaste {{ $userName }},</p>
            
            <div class="highlight-box">
                <strong>Welcome to {{ config('app.name') }}</strong>
                <p style="margin: 10px 0 0 0;">Your trial plan has been successfully activated. We are honored to guide you on your path to better health, flexibility, and inner peace.</p>
            </div>

            <p>Prepare yourself for a transformative experience. Whether you are seeking physical strength or mental clarity, our sessions are designed to support your goals.</p>

            <h3 style="color: #DC2626; margin-top: 30px;">📋 Your Plan Details</h3>
            
            <div class="plan-details">
                <div class="detail-row">
                    <span class="detail-label">Plan Name</span>
                    <span class="detail-value">{{ $planName }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Duration</span>
                    <span class="detail-value">{{ $planDuration }} Days</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Sessions Included</span>
                    <span class="detail-value">{{ $plan->sessions }} Sessions</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Validity</span>
                    <span class="detail-value">{{ $plan->validity_days }} Days</span>
                </div>
            </div>

            <div style="text-align: center;">
                <a href="{{ route('user.dashboard') }}" class="action-button">
                    Begin Your Practice
                </a>
            </div>

            <p>We encourage you to log in to your dashboard and book your first session at your earliest convenience.</p>

            <p style="margin-top: 30px;">
                With Gratitude, 🙏<br>
                <strong>Team {{ config('app.name') }}</strong>
            </p>
        </div>
        
        <div class="footer">
            <p style="margin: 0 0 10px 0; color: #111827; font-weight: bold;">{{ config('app.name') }}</p>
            <p style="margin: 0 0 15px 0;">Transform your body, mind, and spirit</p>
            
            <p style="margin: 15px 0;">
                <a href="{{ config('app.url') }}" style="color: #DC2626; text-decoration: none; margin: 0 10px;">Home</a>
                <a href="{{ config('app.url') }}/login" style="color: #DC2626; text-decoration: none; margin: 0 10px;">Login</a>
            </p>

            <p style="margin: 20px 0 10px 0; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                &copy; {{ date('Y') }} All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
