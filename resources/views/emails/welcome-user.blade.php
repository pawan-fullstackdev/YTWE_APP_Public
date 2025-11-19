<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Yoga Time</title>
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
            padding: 40px 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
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
        .credentials-box {
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .credential-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .credential-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #6b7280;
        }
        .value {
            color: #111827;
            font-family: monospace;
            background: #ffffff;
            padding: 5px 10px;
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
        .warning-box {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .footer {
            background: #f9fafb;
            padding: 30px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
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
            <h1>🙏 Welcome to Yoga Time!</h1>
            <p>With Prachi - Your Journey to Wellness Begins</p>
        </div>
        
        <div class="content">
            <p>Dear {{ $user->name }},</p>
            
            <div class="welcome-box">
                <strong>🎉 Welcome aboard!</strong>
                <p style="margin: 10px 0 0 0;">We're thrilled to have you join our yoga community. Your account has been created successfully!</p>
            </div>

            <h3 style="color: #DC2626; margin-top: 30px;">📧 Verify Your Email First</h3>
            <div class="warning-box">
                <strong>⚠️ Important:</strong> You must verify your email address before you can update your profile, upload photos, or access all features.
            </div>

            <div style="text-align: center;">
                <a href="{{ $verificationUrl }}" class="verify-button">
                    ✓ Verify Email Address
                </a>
            </div>

            <p style="text-align: center; color: #6b7280; font-size: 12px;">
                This verification link expires in 48 hours
            </p>

            <h3 style="color: #DC2626; margin-top: 40px;">🔐 Your Login Credentials</h3>
            <div class="credentials-box">
                <div class="credential-row">
                    <span class="label">Email:</span>
                    <span class="value">{{ $user->email }}</span>
                </div>
                <div class="credential-row">
                    <span class="label">Password:</span>
                    <span class="value">{{ $password }}</span>
                </div>
            </div>

            <div class="info-box">
                <strong>🔒 Security Tip:</strong> Please change your password after your first login for better security.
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
                    <span>Access your meeting schedule anytime</span>
                </div>
            </div>

            <h3 style="color: #DC2626; margin-top: 40px;">🚀 Getting Started</h3>
            <ol style="line-height: 2;">
                <li><strong>Click the verification button above</strong> to verify your email</li>
                <li><strong>Login</strong> to your account using the credentials provided</li>
                <li><strong>Update your profile</strong> and upload a photo (after verification)</li>
                <li><strong>Browse available plans</strong> and choose one that suits you</li>
                <li><strong>Join your first session</strong> and start your wellness journey!</li>
            </ol>

            <div style="text-align: center; margin: 40px 0;">
                <a href="{{ config('app.url') }}/login" style="display: inline-block; padding: 12px 30px; background: #f3f4f6; color: #111827; text-decoration: none; border-radius: 6px; font-weight: 500;">
                    Go to Login Page →
                </a>
            </div>

            <p style="color: #6b7280; font-size: 14px; margin-top: 30px;">
                If you have any questions or need assistance, feel free to contact us. We're here to help!
            </p>

            <p style="margin-top: 30px;">
                Namaste 🙏<br>
                <strong>Team Yoga Time with Prachi</strong>
            </p>
        </div>
        
        <div class="footer">
            <p><strong>Yoga Time with Prachi</strong></p>
            <p>This is an automated email. Please do not reply to this message.</p>
            <p style="margin-top: 15px;">
                If you didn't create this account, please ignore this email or contact us immediately.
            </p>
        </div>
    </div>
</body>
</html>
