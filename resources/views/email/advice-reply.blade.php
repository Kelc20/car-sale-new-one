<!DOCTYPE html>
<html>
<head>
    <title>Advice Response</title>
</head>
<body>
    <h2>Response to Your Advice Request</h2>
    
    <p>Hello {{ $userName }},</p>
    
    <p>Thank you for contacting us. Here is our professional advice regarding your question:</p>
    
    <div style="background: #f5f5f5; padding: 15px; border-left: 4px solid #007bff; margin: 20px 0;">
        <strong>Your Question:</strong><br>
        {{ $userQuestion }}
    </div>
    
    <div style="background: #f0f8ff; padding: 15px; border-left: 4px solid #28a745; margin: 20px 0;">
        <strong>Our Advice:</strong><br>
        {!! nl2br(e($adminReply)) !!}
    </div>
    
    <p>If you need further assistance, please don't hesitate to contact us.</p>
    
    <p>Best regards,<br>
    Your Company Team</p>
</body>
</html>