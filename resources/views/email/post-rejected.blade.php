<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Rejected</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f8;
        }
        .email-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            position: relative;
        }
        .header-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
        }
        .header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 10px 0 0;
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 30px;
            background: #ffffff;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #555;
        }
        .greeting strong {
            color: #333;
        }
        .alert-badge {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 12px 20px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 25px;
            font-weight: 600;
            font-size: 14px;
        }
        .alert-badge i {
            margin-right: 8px;
            font-size: 16px;
        }
        .post-details {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin: 25px 0;
            border-left: 5px solid #dc3545;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .post-details h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #dc3545;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .post-details h3 i {
            font-size: 24px;
        }
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            border-bottom: 1px dashed #e0e0e0;
            padding-bottom: 8px;
        }
        .detail-label {
            width: 120px;
            font-weight: 600;
            color: #666;
        }
        .detail-value {
            flex: 1;
            color: #333;
            font-weight: 500;
        }
        .detail-value i {
            margin-right: 5px;
            color: #dc3545;
        }
        .reason-box {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 20px;
            border-radius: 15px;
            margin: 25px 0;
            box-shadow: 0 2px 10px rgba(255,193,7,0.1);
        }
        .reason-box h4 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #856404;
        }
        .reason-box h4 i {
            font-size: 22px;
        }
        .reason-box p {
            margin: 0;
            font-size: 16px;
            line-height: 1.6;
            padding-left: 32px;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0 20px;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 35px;
            text-decoration: none;
            border-radius: 50px;
            margin-top: 20px;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
            transition: all 0.3s ease;
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102,126,234,0.5);
        }
        .button i {
            margin-right: 8px;
        }
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 25px 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .info-box i {
            font-size: 24px;
            color: #2196F3;
        }
        .info-box p {
            margin: 0;
            color: #0c5460;
        }
        .footer {
            text-align: center;
            padding: 25px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
        }
        .social-links {
            margin-bottom: 15px;
        }
        .social-link {
            display: inline-block;
            width: 36px;
            height: 36px;
            background: #e0e0e0;
            color: #666;
            border-radius: 50%;
            line-height: 36px;
            text-align: center;
            margin: 0 5px;
            text-decoration: none;
            font-size: 18px;
            transition: all 0.3s ease;
        }
        .social-link:hover {
            background: #667eea;
            color: white;
        }
        .footer-text {
            color: #999;
            font-size: 13px;
            margin: 5px 0;
        }
        .footer-text i {
            margin-right: 5px;
            color: #dc3545;
        }
        .vehicle-icon {
            display: inline-block;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <span class="header-icon">❌</span>
            <h2>Vehicle Post Rejected</h2>
            <p>Your listing has been reviewed and rejected</p>
        </div>
        
        <div class="content">
            <div class="greeting">
                <strong>Dear {{ $post->user->name ?? 'User' }},</strong> 👋
            </div>
            
            <div class="alert-badge">
                <span>⚠️</span> Action Required: Your post needs attention
            </div>
            
            <p>We regret to inform you that your vehicle post has been <strong style="color: #dc3545;">rejected</strong> by our admin team. Please review the details below:</p>
            
            <div class="post-details">
                <h3>
                    <span>🚗</span> Post Details
                </h3>
                
                <div class="detail-row">
                    <span class="detail-label">📋 Title:</span>
                    <span class="detail-value">{{ $post->title ?? $post->make . ' ' . $post->model }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">🏭 Make:</span>
                    <span class="detail-value">{{ $post->make }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">🔧 Model:</span>
                    <span class="detail-value">{{ $post->model }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">📅 Year:</span>
                    <span class="detail-value">{{ $post->year }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">💰 Price:</span>
                    <span class="detail-value">Rs {{ number_format($post->price) }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">📌 Type:</span>
                    <span class="detail-value">
                        @if($post->type == 'sell')
                            🏷️ For Sale
                        @elseif($post->type == 'buy')
                            🔍 Wanted to Buy
                        @elseif($post->type == 'rent')
                            🔑 For Rent
                        @else
                            {{ ucfirst($post->type) }}
                        @endif
                    </span>
                </div>
            </div>
            
            @if($reason)
            <div class="reason-box">
                <h4>
                    <span>❗</span> Rejection Reason
                </h4>
                <p>"{{ $reason }}"</p>
            </div>
            @else
            <div class="reason-box">
                <h4>
                    <span>❗</span> Rejection Reason
                </h4>
                <p>Your post did not meet our listing guidelines. Please review our terms and conditions and submit a new post.</p>
            </div>
            @endif
            
            <div class="info-box">
                <span>💡</span>
                <p><strong>Tip:</strong> You can edit your post and resubmit it for review after making the necessary changes.</p>
            </div>
            
            
            <p style="text-align: center; margin-top: 20px; color: #666;">
                Need help? Contact our support team <span style="color: #667eea;">💬</span>
            </p>
            
            <p style="margin-top: 25px;">Best regards,<br>
            <strong>Vehicle Sell Website Admin Team</strong> 🚙</p>
        </div>
        
        <div class="footer">
            
            <div class="footer-text">
                <span>©</span> {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>