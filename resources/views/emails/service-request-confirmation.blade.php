<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Request Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #FF4C1C 0%, #CC3D16 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .header .icon {
            font-size: 64px;
            margin-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }
        .message {
            background: #f8f9fa;
            border-left: 4px solid #FF4C1C;
            padding: 20px;
            margin: 25px 0;
            border-radius: 4px;
        }
        .message p {
            margin: 0;
            line-height: 1.8;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #FF4C1C;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f0f0f0;
        }
        .detail-box {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 20px;
            margin: 15px 0;
        }
        .detail-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            width: 140px;
            color: #666;
        }
        .detail-value {
            flex: 1;
            color: #333;
        }
        .badge {
            display: inline-block;
            padding: 5px 14px;
            background: #FF4C1C;
            color: white;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
        }
        .next-steps {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 6px;
            padding: 20px;
            margin: 25px 0;
        }
        .next-steps h3 {
            margin: 0 0 15px 0;
            color: #0066cc;
            font-size: 16px;
        }
        .next-steps ul {
            margin: 0;
            padding-left: 20px;
        }
        .next-steps li {
            margin: 8px 0;
            color: #333;
        }
        .contact-info {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 6px;
            padding: 20px;
            margin: 25px 0;
            text-align: center;
        }
        .contact-info h3 {
            margin: 0 0 15px 0;
            color: #856404;
            font-size: 16px;
        }
        .contact-info p {
            margin: 8px 0;
            color: #333;
        }
        .contact-info a {
            color: #FF4C1C;
            text-decoration: none;
            font-weight: 600;
        }
        .footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
        .footer p {
            margin: 8px 0;
        }
        .footer a {
            color: #FF4C1C;
            text-decoration: none;
        }
        .social-links {
            margin: 20px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 8px;
            color: #6c757d;
            font-size: 20px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">✅</div>
            <h1>Request Received!</h1>
            <p>Thank you for choosing Russell Tire</p>
        </div>

        <div class="content">
            <div class="greeting">
                <strong>Hello {{ $serviceRequest->name }},</strong>
            </div>

            <div class="message">
                <p>
                    We've received your service request and our team will review it shortly.
                    We appreciate your business and look forward to serving you!
                </p>
            </div>

            <!-- Request Details -->
            <div class="section">
                <div class="section-title">Your Service Request Details</div>

                <div class="detail-box">
                    <div class="detail-row">
                        <div class="detail-label">Request Number:</div>
                        <div class="detail-value"><strong>#{{ str_pad($serviceRequest->id, 5, '0', STR_PAD_LEFT) }}</strong></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Service Type:</div>
                        <div class="detail-value">
                            <span class="badge">{{ $serviceRequest->service_type }}</span>
                        </div>
                    </div>
                    @if($serviceRequest->preferred_date)
                    <div class="detail-row">
                        <div class="detail-label">Preferred Date:</div>
                        <div class="detail-value">{{ $serviceRequest->preferred_date->format('l, F j, Y') }}</div>
                    </div>
                    @endif
                    @if($serviceRequest->vehicle_year || $serviceRequest->vehicle_make || $serviceRequest->vehicle_model)
                    <div class="detail-row">
                        <div class="detail-label">Vehicle:</div>
                        <div class="detail-value">
                            <strong>{{ $serviceRequest->vehicle_year }} {{ $serviceRequest->vehicle_make }} {{ $serviceRequest->vehicle_model }}</strong>
                        </div>
                    </div>
                    @endif
                    <div class="detail-row">
                        <div class="detail-label">Submitted:</div>
                        <div class="detail-value">{{ $serviceRequest->created_at->format('M j, Y \a\t g:i A') }}</div>
                    </div>
                </div>

                @if($serviceRequest->message)
                <div style="margin-top: 20px;">
                    <strong>Your Message:</strong>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin-top: 10px;">
                        {{ $serviceRequest->message }}
                    </div>
                </div>
                @endif
            </div>

            <!-- Next Steps -->
            <div class="next-steps">
                <h3>📋 What Happens Next?</h3>
                <ul>
                    <li>Our service team will review your request within <strong>1 business day</strong></li>
                    <li>We'll contact you at <strong>{{ $serviceRequest->phone }}</strong> to confirm your appointment</li>
                    <li>If you selected a preferred date, we'll do our best to accommodate it</li>
                    <li>You'll receive appointment details and any preparation instructions</li>
                </ul>
            </div>

            <!-- Contact Information -->
            <div class="contact-info">
                <h3>Need to Make Changes?</h3>
                <p>If you need to modify or cancel your request, please contact us:</p>
                <p>
                    📞 <a href="tel:901-357-2348">901-357-2348</a><br>
                    ✉️ <a href="mailto:{{ env('MAIL_FROM_ADDRESS', 'service@russelltire.com') }}">{{ env('MAIL_FROM_ADDRESS', 'service@russelltire.com') }}</a>
                </p>
                <p style="margin-top: 15px; font-size: 13px; color: #666;">
                    Reference your request number: <strong>#{{ str_pad($serviceRequest->id, 5, '0', STR_PAD_LEFT) }}</strong>
                </p>
            </div>

            <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 2px solid #f0f0f0;">
                <p style="color: #666; font-size: 14px; margin: 0;">
                    Thank you for trusting Russell Tire with your vehicle service needs!
                </p>
            </div>
        </div>

        <div class="footer">
            <p><strong style="color: #FF4C1C; font-size: 16px;">RUSSELL TIRE</strong></p>
            <p>Professional Auto Repair & Tire Services</p>

            <div style="margin: 20px 0; padding: 15px 0; border-top: 1px solid #dee2e6; border-bottom: 1px solid #dee2e6;">
                <p style="margin: 5px 0;">📍 Memphis, TN</p>
                <p style="margin: 5px 0;">📞 <a href="tel:901-357-2348">901-357-2348</a></p>
                <p style="margin: 5px 0;">🌐 <a href="{{ env('APP_URL') }}">{{ str_replace(['http://', 'https://'], '', env('APP_URL')) }}</a></p>
            </div>

            <p style="font-size: 12px; color: #999; margin-top: 20px;">
                This is an automated confirmation email. Please do not reply directly to this message.<br>
                For assistance, contact us using the information above.
            </p>

            <p style="font-size: 11px; color: #aaa; margin-top: 20px;">
                © {{ date('Y') }} Russell Tire. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
