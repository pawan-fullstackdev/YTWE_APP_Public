<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .otp { font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #333; margin: 20px 0; text-align: center; background: #f0f0f0; padding: 15px; border-radius: 4px; }
        .footer { margin-top: 30px; font-size: 12px; color: #666; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login Verification</h2>
        <p>Hello,</p>
        <p>Please use the following One-Time Password (OTP) to verify your login attempt:</p>
        
        <div class="otp">{{ $otp }}</div>
        
        <p>This code is valid for 10 minutes. Do not share this code with anyone.</p>
        
        <p>If you did not attempt to login, please contact support immediately.</p>
        
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </div>
</body>
</html>
