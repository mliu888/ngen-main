<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Service Request</title>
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
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .header .icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .content {
            padding: 30px;
        }
        .alert {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert strong {
            color: #856404;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #FF4C1C;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #f0f0f0;
        }
        .info-row {
            display: flex;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .info-label {
            font-weight: 600;
            width: 140px;
            color: #666;
        }
        .info-value {
            flex: 1;
            color: #333;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            background: #6c757d;
            color: white;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge.pending {
            background: #ffc107;
            color: #000;
        }
        .message-box {
            background: #f8f9fa;
            border-left: 3px solid #FF4C1C;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .actions {
            margin-top: 30px;
            text-align: center;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: #FF4C1C;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            margin: 5px;
        }
        .button:hover {
            background: #CC3D16;
        }
        .button.secondary {
            background: #6c757d;
        }
        .button.secondary:hover {
            background: #5a6268;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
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
            <div class="icon">📋</div>
            <h1>New Service Request</h1>
        </div>

        <div class="content">
            <div class="alert">
                <strong>Action Required:</strong> A new service request has been submitted through your website and requires your attention.
            </div>

            <!-- Customer Information -->
            <div class="section">
                <div class="section-title">Customer Information</div>
                <div class="info-row">
                    <div class="info-label">Name:</div>
                    <div class="info-value"><strong>{{ $serviceRequest->name }}</strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email:</div>
                    <div class="info-value">
                        <a href="mailto:{{ $serviceRequest->email }}">{{ $serviceRequest->email }}</a>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Phone:</div>
                    <div class="info-value">
                        <a href="tel:{{ $serviceRequest->phone }}">{{ $serviceRequest->phone }}</a>
                    </div>
                </div>
            </div>

            <!-- Vehicle Information -->
            @if($serviceRequest->vehicle_year || $serviceRequest->vehicle_make || $serviceRequest->vehicle_model)
            <div class="section">
                <div class="section-title">Vehicle Information</div>
                <div class="info-row">
                    <div class="info-label">Vehicle:</div>
                    <div class="info-value">
                        <strong>{{ $serviceRequest->vehicle_year }} {{ $serviceRequest->vehicle_make }} {{ $serviceRequest->vehicle_model }}</strong>
                    </div>
                </div>
            </div>
            @endif

            <!-- Service Details -->
            <div class="section">
                <div class="section-title">Service Details</div>
                <div class="info-row">
                    <div class="info-label">Service Type:</div>
                    <div class="info-value">
                        <span class="badge">{{ $serviceRequest->service_type }}</span>
                    </div>
                </div>
                @if($serviceRequest->preferred_date)
                <div class="info-row">
                    <div class="info-label">Preferred Date:</div>
                    <div class="info-value">{{ $serviceRequest->preferred_date->format('l, F j, Y') }}</div>
                </div>
                @endif
                <div class="info-row">
                    <div class="info-label">Status:</div>
                    <div class="info-value">
                        <span class="badge pending">{{ ucfirst($serviceRequest->status) }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Submitted:</div>
                    <div class="info-value">{{ $serviceRequest->created_at->format('M j, Y \a\t g:i A') }}</div>
                </div>
            </div>

            <!-- Customer Message -->
            @if($serviceRequest->message)
            <div class="section">
                <div class="section-title">Customer Message</div>
                <div class="message-box">
                    {{ $serviceRequest->message }}
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="actions">
                <a href="{{ route('service-requests.show', $serviceRequest) }}" class="button">
                    View Full Details
                </a>
                <a href="mailto:{{ $serviceRequest->email }}" class="button secondary">
                    Reply to Customer
                </a>
            </div>
        </div>

        <div class="footer">
            <p>
                <strong>Russell Tire Management System</strong><br>
                This is an automated notification from your service request system.<br>
                <a href="{{ route('service-requests.index') }}">Manage all service requests</a>
            </p>
            <p style="margin-top: 15px; font-size: 12px; color: #999;">
                Request ID: #{{ $serviceRequest->id }} |
                Submitted: {{ $serviceRequest->created_at->diffForHumans() }}
            </p>
        </div>
    </div>
</body>
</html>
