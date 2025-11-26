<!DOCTYPE html>
<html>
<head>
    <title>Activity Log Access OTP</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .otp-box { background-color: #f4f4f4; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; margin: 20px 0; border-radius: 5px; }
        .footer { margin-top: 30px; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Activity Log Access OTP</h2>
        
        <p>Hello Admin,</p>
        
        <p>Your One-Time Password (OTP) to access the Activity Logs is:</p>
        
        <div class="otp-box">
            {{ $otp }}
        </div>
        
        <p>This OTP is valid for 10 minutes. Do not share this code with anyone.</p>
        
        <p>If you did not request this OTP, please ignore this email.</p>
        
        <div class="footer">
            Thanks,<br>
            {{ config('app.name') }}
        </div>
    </div>
</body>
</html>
