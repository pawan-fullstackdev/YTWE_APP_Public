<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? ('Message from ' . config('app.name')) }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f6f9fc;
            margin: 0;
            padding: 0;
            color: #2d3748;
        }

        .email-wrapper {
            width: 100%;
            padding: 40px 0;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .email-header {
            background: linear-gradient(135deg, #e53e3e, #c53030);
            color: white;
            padding: 25px 0 15px;
            text-align: center;
        }

        .email-header img {
            width: 140px;
            margin: 0 auto 10px auto;
            display: block;
        }

        .email-header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            text-align: center;
        }

        .email-content {
            padding: 35px;
            text-align: left;
        }

        p {
            font-size: 16px;
            color: #4a5568;
            line-height: 1.6;
            margin: 10px 0;
        }

        .button {
            display: inline-block;
            background-color: #e53e3e;
            color: #fff !important;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            margin: 25px 0;
            text-align: center;
        }

        .button:hover {
            background-color: #c53030;
        }

        .note-box {
            background: #fff5f5;
            border-left: 4px solid #e53e3e;
            padding: 12px 16px;
            color: #c53030;
            font-size: 14px;
            margin-top: 25px;
        }

        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 25px 0;
        }

        .subcopy {
            background-color: #f7fafc;
            border: 1px solid #edf2f7;
            border-radius: 6px;
            padding: 20px;
            font-size: 14px;
            color: #4a5568;
            margin-top: 20px;
            line-height: 1.5;
            word-break: break-word;
        }

        .subcopy a {
            color: #e53e3e;
            text-decoration: none;
        }

        .subcopy a:hover {
            text-decoration: underline;
        }

        .email-footer {
            text-align: center;
            padding: 25px;
            font-size: 14px;
            color: #718096;
            border-top: 1px solid #edf2f7;
            background: #f9fafb;
        }

        .email-footer a {
            color: #e53e3e;
            text-decoration: none;
        }

        .email-footer a:hover {
            text-decoration: underline;
        }

        @media only screen and (max-width: 600px) {
            .email-content {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-container">

            <!-- HEADER -->
            <div class="email-header" style="text-align:center;">
                <a href="{{ config('app.url') }}" style="display:inline-block;">
                    <img src="https://yogatimewithprachi.com/wp-content/uploads/elementor/thumbs/YTWP-Logo-min-rb0jbqh3h209pmkh8jsuiijia0qxf6nhutedg08ti4.png" alt="Yoga Time With Prachi Logo">
                </a>
                <h2 style="text-align:center;">Yoga Time With Prachi</h2>
            </div>

            <!-- CONTENT -->
            <div class="email-content">
                {!! $greeting ?? '<p>Hi there,</p>' !!}

                @if (!empty($introLines))
                    @foreach ($introLines as $line)
                        <p>{!! $line !!}</p>
                    @endforeach
                @endif

                <div style="text-align:center;">
                    <a href="{{ $actionUrl ?? '#' }}" class="button">{{ $actionText ?? 'View Details' }}</a>
                </div>

                @if (!empty($noteLines))
                    <div class="note-box">
                        @foreach ($noteLines as $line)
                            <p style="margin: 0;">{!! $line !!}</p>
                        @endforeach
                    </div>
                @endif

                @if (!empty($outroLines))
                    @foreach ($outroLines as $line)
                        <p>{!! $line !!}</p>
                    @endforeach
                @endif

                <hr class="divider">

                <div class="subcopy">
                    If you're having trouble with the button above, copy and paste the following URL into your web browser:<br><br>
                    <a href="{{ $actionUrl ?? '#' }}">{{ $actionUrl ?? '' }}</a>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="email-footer" style="text-align:center;">
                <p>© {{ date('Y') }} Yoga Time With Prachi. All rights reserved.</p>
                <p>
                    <a href="{{ config('app.url') }}">Visit our website</a> |
                    <a href="mailto:support@yogatimewithprachi.com">Contact Support</a>
                </p>
            </div>

        </div>
    </div>
</body>
</html>
