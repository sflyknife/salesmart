<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Email' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #393C3F; /* Main text color */
            background-color: #F9F9F9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }

        .ascend {
            color: #399317;
        }

        .link:link {
            color: #399317;
        }

        .link:visited {
            color: #2E7C0C;
        }

        .bg-ascend {
            background-color: #43AC1E;
        }

        .header h1 {
            color: #399317;
        }

        .content {
            padding: 20px 0;
        }

        .content p {
            font-size: 16px;
            line-height: 1.5;
        }

        .button {
            display: inline-block;
            background-color: #43AC1E; /* Button background */
            color: #ffffff; /* Button text */
            padding: 12px 24px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 16px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #999;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sale Smart</h1>
        </div>

        <div class="content">
            <p>Dear {{ $recipient ?? 'Valued Customer' }},</p>

            <!-- Main content section -->
            @yield('main')

        </div>
        <div style="color: #999; margin-top: 20px; line-height: 1.8;">
            <br>
            Kind regards, <br>
            Sale Smart Team
        </div>

        <div class="footer">
            <p>Thank you for choosing Sale Smart. If you need assistance, feel free to contact us:</p>
            <p>Email: abc@example.com</p>
            <p>Phone: 09 123 321 111</p>
        </div>
    </div>
</body>
</html>