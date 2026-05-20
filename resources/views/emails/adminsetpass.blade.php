<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Please confirm your account</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
      color: #333;
      background-color: #fff;
    }

    .container {
      margin: 0 auto;
      width: 100%;
      max-width: 600px;
      padding: 0 0px;
      padding-bottom: 10px;
      border-radius: 5px;
      line-height: 1.8;
    }

    .header {
      border-bottom: 1px solid #eee;
    }

    .header a {
      font-size: 1.4em;
      color: #000;
      text-decoration: none;
      font-weight: 600;
    }

    .content {
      min-width: 700px;
      overflow: auto;
      line-height: 2;
    }

    .otp {
      background: linear-gradient(to right, #00bc69 0, #00bc88 50%, #00bca8 100%);
      margin: 0 auto;
      width: max-content;
      padding: 0 10px;
      color: #fff;
      border-radius: 4px;
    }
    .otp a{
      color: #fff;
    }
    
    .unsubscribe {
      background: linear-gradient(to right, #bc4b00 0, #b98b56 50%, #df481a 100%);
      margin: 0 auto;
      width: max-content;
      padding: 0 10px;
      color: #fff;
      border-radius: 4px;
    }

    .footer {
      color: #aaa;
      font-size: 0.8em;
      line-height: 1;
      font-weight: 300;
    }

    .email-info {
      color: #666666;
      font-weight: 400;
      font-size: 13px;
      line-height: 18px;
      padding-bottom: 6px;
    }

    .email-info a {
      text-decoration: none;
      color: #00bc69;
    }
  </style>
</head>

<body>
  <!--Subject: Login Verification Required for Your [App Name] Account-->
  <div class="container">
    <div class="header">
      <a>Please confirm your account</a>
    </div>
    <br />
    <strong>Dear {{ $mailData['name'] }},</strong>
    <p>
      We have sent a registration request to register our panel. For security purposes, please verify your email by providing the following link.
      <br />
      <b>Your verification link is:</b>
    </p>
    <h2 class="otp">
        <a href="{{ url('/admin/active-account/'.$mailData['verification_code']) }}" >Active Now</a>
    </h2>
    <p style="font-size: 0.9em">
      {{-- <strong>One-Time Password (OTP) is valid for 3 minutes.</strong> --}}
      <br />
      <br />
      If you did not initiate this login request, please disregard this
      message. Please ensure the confidentiality of your link and do not share
      it with anyone.<br />
      <strong>This link will be valid for 2 hours.</strong>
      <br />
      <br />
      This message was sent to {{ $mailData['email'] }}. If you don't want to receive these emails from Dhaka Fibet Net Ltd. in the future, please    <strong><a href="{{ url('/unsubscribe/active-account/'.$mailData['verification_code']) }}" >Unsubscribe</a></strong>
      <strong>Thank you.</strong>
      <br />
      <br />
      Best regards,
      <br />
      <strong>Dhaka Fiber Net Ltd.</strong>
    </p>

    <hr style="border: none; border-top: 0.5px solid #131111" />
    <div class="footer">
      <p>This email can't receive replies.</p>
    </div>
  </div>
  <div style="text-align: center">
    {{-- <div class="email-info">
      <span>
        This email was sent to
        <a href="mailto:ve">{Email Adress}</a>
      </span>
    </div> --}}
    <div class="email-info">
      <a href="/">Dhaka Fiber Net Ltd</a> | 89/2, West Panthapath, <br>
      Haque Chamber,
      Suit # 10-B & C -  Dhaka-1215, Bangladesh
    </div>
    <div class="email-info">
      &copy; <?php echo date("Y"); ?> Dhaka Fiber Net Ltd. All rights
      reserved.
    </div>
  </div>
</body>

</html>