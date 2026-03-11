<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Reminder</title>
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
        .alert-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
            text-align: center;
        }
        .alert-box .icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .alert-box h2 {
            margin: 10px 0;
            color: #856404;
            font-size: 22px;
        }
        .alert-box .date {
            font-size: 24px;
            font-weight: 700;
            color: #FF4C1C;
            margin: 10px 0;
        }
        .alert-box .time {
            font-size: 20px;
            font-weight: 600;
            color: #333;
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
            background: #6c757d;
            color: white;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
        }
        .info-box {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 6px;
            padding: 20px;
            margin: 25px 0;
        }
        .info-box h3 {
            margin: 0 0 15px 0;
            color: #0066cc;
            font-size: 16px;
        }
        .info-box ul {
            margin: 0;
            padding-left: 20px;
        }
        .info-box li {
            margin: 8px 0;
            color: #333;
        }
        .contact-box {
            background: #fff;
            border: 2px solid #FF4C1C;
            border-radius: 6px;
            padding: 20px;
            margin: 25px 0;
            text-align: center;
        }
        .contact-box h3 {
            margin: 0 0 15px 0;
            color: #FF4C1C;
            font-size: 18px;
        }
        .contact-box p {
            margin: 8px 0;
            color: #333;
            font-size: 16px;
        }
        .contact-box a {
            color: #FF4C1C;
            text-decoration: none;
            font-weight: 600;
        }
        .button {
            display: inline-block;
            padding: 15px 30px;
            background: #FF4C1C;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 10px;
            font-size: 16px;
        }
        .button:hover {
            background: #CC3D16;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">🔔</div>
            <h1>Appointment Reminder</h1>
            <p>Your service appointment is coming up!</p>
        </div>

        <div class="content">
            <div class="greeting">
                <strong>Hello {{ $appointment->customer->full_name }},</strong>
            </div>

            <p style="font-size: 16px; line-height: 1.8;">
                This is a friendly reminder about your upcoming service appointment at Russell Tire.
            </p>

            <!-- Appointment Alert -->
            <div class="alert-box">
                <div class="icon">📅</div>
                <h2>Your Appointment</h2>
                <div class="date">{{ $appointment->appointment_date->format('l, F j, Y') }}</div>
                <div class="time">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</div>
                <div style="margin-top: 15px;">
                    <span class="badge">{{ $appointment->service_type }}</span>
                </div>
            </div>

            <!-- Appointment Details -->
            <div class="section">
                <div class="section-title">Appointment Details</div>

                <div class="detail-box">
                    <div class="detail-row">
                        <div class="detail-label">Service:</div>
                        <div class="detail-value"><strong>{{ $appointment->service_type }}</strong></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Vehicle:</div>
                        <div class="detail-value">
                            {{ $appointment->vehicle->year }} {{ $appointment->vehicle->make }} {{ $appointment->vehicle->model }}
                        </div>
                    </div>
                    @if($appointment->vehicle->license_plate)
                    <div class="detail-row">
                        <div class="detail-label">License Plate:</div>
                        <div class="detail-value">{{ $appointment->vehicle->license_plate }}</div>
                    </div>
                    @endif
                    @if($appointment->technician)
                    <div class="detail-row">
                        <div class="detail-label">Technician:</div>
                        <div class="detail-value">{{ $appointment->technician }}</div>
                    </div>
                    @endif
                    <div class="detail-row">
                        <div class="detail-label">Duration:</div>
                        <div class="detail-value">~{{ $appointment->estimated_duration }} minutes</div>
                    </div>
                </div>

                @if($appointment->description)
                <div style="margin-top: 20px;">
                    <strong>Service Notes:</strong>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin-top: 10px;">
                        {{ $appointment->description }}
                    </div>
                </div>
                @endif
            </div>

            <!-- What to Bring -->
            <div class="info-box">
                <h3>📋 What to Bring</h3>
                <ul>
                    <li>Vehicle keys (all if available)</li>
                    <li>Driver's license</li>
                    <li>Any maintenance records or notes about vehicle issues</li>
                    <li>List of any additional concerns about your vehicle</li>
                </ul>
            </div>

            <!-- Contact Information -->
            <div class="contact-box">
                <h3>Need to Reschedule or Cancel?</h3>
                <p>Please contact us as soon as possible:</p>
                <p>
                    📞 <a href="tel:901-357-2348">901-357-2348</a><br>
                    ✉️ <a href="mailto:{{ env('MAIL_FROM_ADDRESS', 'service@russelltire.com') }}">{{ env('MAIL_FROM_ADDRESS', 'service@russelltire.com') }}</a>
                </p>
                <p style="margin-top: 15px; font-size: 13px; color: #666;">
                    We ask for at least 24 hours notice for cancellations
                </p>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <p style="color: #666; font-size: 16px; margin-bottom: 15px;">
                    <strong>We look forward to seeing you!</strong>
                </p>
            </div>
        </div>

        <div class="footer">
            <p><strong style="color: #FF4C1C; font-size: 16px;">RUSSELL TIRE</strong></p>
            <p>Professional Auto Repair & Tire Services</p>

            <div style="margin: 20px 0; padding: 15px 0; border-top: 1px solid #dee2e6; border-bottom: 1px solid #dee2e6;">
                <p style="margin: 5px 0;">📍 Memphis, TN</p>
                <p style="margin: 5px 0;">📞 <a href="tel:901-357-2348">901-357-2348</a></p>
                <p style="margin: 5px 0;">🕐 Mon-Fri: 8AM-6PM | Sat: 8AM-4PM</p>
            </div>

            <p style="font-size: 12px; color: #999; margin-top: 20px;">
                This is an automated appointment reminder.<br>
                For assistance, please contact us using the information above.
            </p>

            <p style="font-size: 11px; color: #aaa; margin-top: 20px;">
                © {{ date('Y') }} Russell Tire. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
