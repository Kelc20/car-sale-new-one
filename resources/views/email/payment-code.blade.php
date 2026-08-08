<!DOCTYPE html>
<html>
<head>
    <title>Payment Code</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; background-color: #f9f9f9; }
        .code { 
            background-color: #333; 
            color: white; 
            padding: 15px; 
            font-size: 24px; 
            font-weight: bold; 
            text-align: center; 
            margin: 20px 0;
            letter-spacing: 2px;
        }
        .button {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to {{ $appName }}!</h1>
        </div>
        
        <div class="content">
            <h2>Hello {{ $userName }},</h2>
            
            <p>Thank you for registering with us! Here is your payment code to complete your registration:</p>
            
            <div class="code">
                {{ $paymentCode }}
            </div>
            
            
            
            <p><strong>Instructions:</strong></p>
            <ol>
                <li>Copy your Payment Code for the payment process</li>
                <li>Enter your payment code when prompted in the payment section of our website</li>
                <li>Complete the payment process</li>
                <li>Your payment will be activated immediately</li>
            </ol>
            
            <p>If you have any questions, please contact our support team.</p>
            
            <p>Best regards,<br>
            The {{ $appName }} Team</p>
            
            <hr>
            <p style="font-size: 12px; color: #666;">
                This is an automated message. Please do not reply to this email.
            </p>
        </div>
    </div>
</body>
</html>