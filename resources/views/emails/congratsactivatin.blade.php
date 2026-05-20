<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Activation Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
        }
        .header {
            text-align: center;
            padding: 20px 0;
        }
        .logo {
            max-width: 150px;
            height: auto;
        }
        .content {
            padding: 20px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #79A832;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666666;
            font-size: 12px;
        }
        @media screen and (max-width: 600px) {
            .container {
                width: 95%;
                margin: 10px auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="https://dfninternet.com/assets/images/logo/566323%20(1).png" alt="Dhaka Fiber Net" class="logo">
            <h1>Congratulations!</h1>
        </div>
        
        <div class="content">
            <p>Dear <b>{{ $mailData['name'] }}</b> ,</p>
            
            <p>We're thrilled to inform you that your account has been successfully activated!</p>
            
            <p>Welcome to <b>Dhaka Fiber Net Ltd.</b> ! Now that your account is active, you can:</p>
            <ul>
                <li>Access exclusive features and content</li>
                <li>Connect with our community</li>
            </ul>
            
            <p style="text-align: center;">
                <a href="{{ route('admin.login') }}" class="button">Plaease Login</a>
            </p>
            
            <p>If you have any questions or need assistance, feel free to contact our support team at <a href="mailto:support@dfnbd.net">support@dfnbd.net</a>.</p>
            
            <p>Best regards,<br>
            The {{ env('APP_NAME') }} Team</p>
        </div>
        
        <div class="footer">
            <p>© <?php echo date("Y"); ?> {{ env('APP_NAME') }}. All rights reserved.</p>
            <p>89/2, West Panthapath, Haque Chamber,Suit # 10-B & C, Dhaka-1215</p>
            <p>
                <a href="{{ url('/unsubscribe') }}">Unsubscribe</a> | 
                <a href="{{ url('/page/privacy-policy') }}">Privacy Policy</a> | 
                <a href="{{ url('/page/terms-conditions') }}">Terms of Service</a>
            </p>
        </div>
    </div>
</body>
</html>