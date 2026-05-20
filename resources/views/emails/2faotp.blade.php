<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication (2FA) Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 500px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
        }
        .logo {
            margin-bottom: 20px;
        }
        .logo img {
            width: 50px;
        }
        .title {
            font-size: 22px;
            font-weight: bold;
            color: #333;
        }
        .message {
            font-size: 16px;
            color: #555;
            margin: 15px 0;
        }
        .otp-box {
            font-size: 28px;
            font-weight: bold;
            background: #f3f3f3;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            display: inline-block;
            letter-spacing: 4px;
        }
        .cta-button {
            display: inline-block;
            background: #007bff;
            color: #ffffff;
            font-size: 16px;
            padding: 12px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
        }
        .cta-button:hover {
            background: #0056b3;
        }
        .note {
            font-size: 14px;
            color: #777;
            margin-top: 10px;
        }
        .footer {
            font-size: 12px;
            color: #999;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        .social-icons {
            margin-top: 15px;
        }
        .social-icons a {
            display: inline-block;
            margin: 0 8px;
            text-decoration: none;
        }
        .social-icons img {
            width: 24px;
            height: 24px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="{{ asset('assets/images/logo/566323%20(1).png') }}" alt="Dhaka Fiber Net Ltd.">
        </div>
        <div class="title">Two-Factor Authentication (2FA) Code</div>
        <p class="message">You are trying to log in with 2FA. Please use the code below to verify your identity:</p>
        <div class="otp-box">{{ $mailData['otp'] }}</div>
        <p class="note">This code is valid for 10 minutes. If you did not request this, please ignore this email or reset your password.</p>
        <div class="footer">
            <p>Need help? Contact support at <a href="mailto:support@dfninternet.com">support@dfninternet.com</a></p>
            <p>© <?php echo date("Y"); ?> Dhaka Fiber Net Ltd.. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
