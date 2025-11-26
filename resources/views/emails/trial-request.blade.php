<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Trial Request</title>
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
        .section-title {
            color: #DC2626;
            font-size: 18px;
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 15px;
            border-bottom: 2px solid #f3f4f6;
            padding-bottom: 5px;
        }
        .field-row {
            margin-bottom: 10px;
            display: flex;
        }
        .field-label {
            font-weight: bold;
            width: 140px;
            color: #555;
            flex-shrink: 0;
        }
        .field-value {
            color: #111;
        }
        .action-button {
            display: inline-block;
            padding: 14px 30px;
            background: #DC2626;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 8px;
            margin: 30px 0;
            font-weight: bold;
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
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-free { background: #dcfce7; color: #166534; }
        .badge-paid { background: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('storage/YTWP-Logo.webp') }}" alt="Yoga Time With Prachi Logo">
            <h1>New Trial Request Received</h1>
            <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 14px;">A new student is interested in joining!</p>
        </div>
        
        <div class="content">
            <p>Hello Admin,</p>
            <p>A new trial request has been submitted. Here are the complete details:</p>

            <div class="section-title">👤 Personal Information</div>
            <div class="field-row">
                <span class="field-label">Name:</span>
                <span class="field-value">{{ $intake->name }}</span>
            </div>
            <div class="field-row">
                <span class="field-label">Email:</span>
                <span class="field-value"><a href="mailto:{{ $intake->email }}" style="color: #DC2626; text-decoration: none;">{{ $intake->email }}</a></span>
            </div>
            <div class="field-row">
                <span class="field-label">Phone:</span>
                <span class="field-value">{{ $intake->phone ?: 'N/A' }}</span>
            </div>
            <div class="field-row">
                <span class="field-label">City:</span>
                <span class="field-value">{{ $intake->city ?: 'N/A' }}</span>
            </div>

            <div class="section-title">🧘 Trial Details</div>
            <div class="field-row">
                <span class="field-label">Trial Type:</span>
                <span class="field-value">
                    <span class="badge {{ $intake->type === 'free' ? 'badge-free' : 'badge-paid' }}">
                        {{ ucfirst($intake->type) }} Trial
                    </span>
                </span>
            </div>
            <div class="field-row">
                <span class="field-label">Profession:</span>
                <span class="field-value">{{ $intake->meta['profession'] ?? 'N/A' }}</span>
            </div>
            <div class="field-row">
                <span class="field-label">Yoga Level:</span>
                <span class="field-value">{{ $intake->meta['yoga_level'] ?? 'N/A' }}</span>
            </div>

            <div class="section-title">❤️ Health & Goals</div>
            <div class="field-row">
                <span class="field-label">Medical Conditions:</span>
                <span class="field-value">{{ $intake->medical_conditions ?: 'None' }}</span>
            </div>
            <div class="field-row">
                <span class="field-label">Primary Goal:</span>
                <span class="field-value">{{ $intake->meta['reason'] ?? 'N/A' }}</span>
            </div>
            @if(!empty($intake->meta['reason_other']))
            <div class="field-row">
                <span class="field-label">Goal Details:</span>
                <span class="field-value">{{ $intake->meta['reason_other'] }}</span>
            </div>
            @endif

            <div class="section-title">📋 Additional Info</div>
            <div class="field-row">
                <span class="field-label">Nutrition Interest:</span>
                <span class="field-value">{{ $intake->meta['nutrition_interest'] ?? 'N/A' }}</span>
            </div>
            <div class="field-row">
                <span class="field-label">Referral Source:</span>
                <span class="field-value">{{ $intake->meta['referral_source'] ?? 'N/A' }}</span>
            </div>
            <div class="field-row">
                <span class="field-label">Industry Assoc:</span>
                <span class="field-value">{{ $intake->meta['fitness_association'] ?? 'N/A' }}</span>
            </div>

            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/admin/trial-intakes" class="action-button">
                    View All Trial Requests
                </a>
            </div>
            
            <p style="text-align: center; font-size: 12px; color: #888;">
                Submitted on: {{ $intake->created_at->format('d M Y, h:i A') }}
            </p>
        </div>
        
        <div class="footer">
            <p style="margin: 0 0 10px 0; color: #111827; font-weight: bold;">Yoga Time With Prachi Admin System</p>
            <p style="margin: 0;">&copy; {{ date('Y') }} All rights reserved.</p>
        </div>
    </div>
</body>
</html>
