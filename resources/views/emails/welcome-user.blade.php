<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to {{ config('app.name') }}</title>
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
        .welcome-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .verify-button {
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
        .verify-button:hover {
            background: #B91C1C;
        }
        .info-box {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
        .features {
            margin: 20px 0;
        }
        .feature-item {
            padding: 10px 0;
            display: flex;
            align-items: center;
        }
        .feature-icon {
            width: 30px;
            height: 30px;
            background: #dcfce7;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: #16a34a;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('storage/YTWE-Logo.png') }}" alt="YTWE Logo">
            <h1>Welcome to {{ config('app.name') }}</h1>
            <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 14px;">Your Journey to Wellness Begins</p>
        </div>
        
        <div class="content">
            <p>Dear {{ $user->name }},</p>
            
            <div class="welcome-box">
                <strong>🎉 Welcome aboard!</strong>
                <p style="margin: 10px 0 0 0;">We're thrilled to have you join our yoga community. Your account has been created successfully!</p>
            </div>

            <h3 style="color: #DC2626; margin-top: 30px;">✅ Verify Your Email</h3>
            <p>To get started and access all features, please verify your email address by clicking the button below:</p>

            <div style="text-align: center;">
                <a href="{{ $verificationUrl }}" class="verify-button">
                    Verify Email Address
                </a>
            </div>

            <p style="text-align: center; color: #6b7280; font-size: 12px;">
                This link expires in 60 minutes for security reasons
            </p>

            <div class="info-box">
                <strong>📧 Your Login Email:</strong> {{ $user->email }}
            </div>

            <h3 style="color: #DC2626; margin-top: 40px;">✨ What You Can Do</h3>
            <div class="features">
                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Join live yoga sessions via Zoom</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Track your attendance and progress</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Manage your subscription plans</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Get personalized guidance from Prachi</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Access meeting recordings anytime</span>
                </div>
            </div>

            <h3 style="color: #DC2626; margin-top: 40px;">🚀 Getting Started</h3>
            <ol style="line-height: 2;">
                <li><strong>Click the button above</strong> to verify your email</li>
                <li><strong>Login</strong> to your account using your email and password</li>
                <li><strong>Complete your profile</strong> and upload a photo</li>
                <li><strong>Browse available plans</strong> and choose one that suits you</li>
                <li><strong>Join your first session</strong> and start your wellness journey!</li>
            </ol>

            <p style="color: #6b7280; font-size: 14px; margin-top: 30px;">
                If you have any questions or need assistance, feel free to contact us. We're here to help!
            </p>

            <p style="margin-top: 30px;">
                Namaste 🙏<br>
                <strong>Team {{ config('app.name') }}</strong>
            </p>
        </div>
        
        <div class="footer">
            <p style="margin: 0 0 10px 0; color: #111827; font-weight: bold;">{{ config('app.name') }}</p>
            <p style="margin: 0 0 15px 0;">Transform your body, mind, and spirit through the ancient practice of yoga</p>
            
            <p style="margin: 15px 0;">
                <a href="{{ config('app.url') }}" style="color: #DC2626; text-decoration: none; margin: 0 10px;">Home</a>
                <a href="{{ config('app.url') }}/login" style="color: #DC2626; text-decoration: none; margin: 0 10px;">Login</a>
                <a href="mailto:{{ config('mail.from.address') }}" style="color: #DC2626; text-decoration: none; margin: 0 10px;">Contact Us</a>
            </p>

            <p style="margin: 20px 0 10px 0; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
            <p style="margin: 10px 0 0 0; font-size: 11px;">
                This is an automated email. Please do not reply to this message.<br>
                If you didn't create this account, please ignore this email or contact us immediately.
            </p>
        </div>
    </div>
</body>
</html>
