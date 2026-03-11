<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wheel Pickup Status Update</title>
    <style>
        body { font-family:'Segoe UI',Tahoma,sans-serif; line-height:1.6; color:#333; background:#f4f4f4; margin:0; padding:0; }
        .container { max-width:600px; margin:20px auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,.1); }
        .header { background:linear-gradient(135deg,#FF4C1C 0%,#CC3D16 100%); color:white; padding:30px; text-align:center; }
        .header h1 { margin:0; font-size:22px; font-weight:700; }
        .header .icon { font-size:48px; margin-bottom:10px; }
        .status-banner { padding:16px 30px; text-align:center; font-size:18px; font-weight:700; }
        .content { padding:30px; }
        .section { margin-bottom:20px; }
        .section-title { font-size:15px; font-weight:600; color:#FF4C1C; margin-bottom:8px; padding-bottom:4px; border-bottom:2px solid #f0f0f0; }
        .info-row { display:flex; padding:7px 0; border-bottom:1px solid #f0f0f0; }
        .info-label { font-weight:600; width:150px; color:#666; flex-shrink:0; }
        .info-value { flex:1; color:#333; }
        .track-box { background:#f8f9fa; border:2px dashed #dee2e6; border-radius:8px; padding:20px; text-align:center; margin:20px 0; }
        .track-box p { margin:0 0 12px; color:#666; font-size:14px; }
        .button { display:inline-block; padding:12px 28px; background:#FF4C1C; color:white; text-decoration:none; border-radius:4px; font-weight:600; margin:5px; }
        .button.secondary { background:#6c757d; }
        .footer { background:#f8f9fa; padding:20px; text-align:center; color:#6c757d; font-size:13px; }
        .footer a { color:#FF4C1C; text-decoration:none; }
        .pill { display:inline-block; padding:4px 14px; border-radius:20px; font-size:13px; font-weight:700; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="icon">🔔</div>
        <h1>Wheel Pickup Status Update</h1>
    </div>

    @php
    $statusColors = [
        'dispatched' => ['bg'=>'#fff3cd','color'=>'#856404'],
        'en_route'   => ['bg'=>'#cff4fc','color'=>'#0c5460'],
        'picked_up'  => ['bg'=>'#cfe2ff','color'=>'#084298'],
        'in_shop'    => ['bg'=>'#d1e7dd','color'=>'#0a3622'],
        'completed'  => ['bg'=>'#d4edda','color'=>'#155724'],
    ];
    $sc = $statusColors[$job->status] ?? ['bg'=>'#e2e3e5','color'=>'#333'];
    @endphp

    <div class="status-banner" style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
        {{ $job->status_label }}
    </div>

    <div class="content">
        <p>Hello {{ $job->referralSource->contact_name ?? $job->referralSource->name ?? 'Partner' }},</p>
        <p>Here's a status update on a wheel pickup job you referred to us:</p>

        <div class="section">
            <div class="section-title">Job Details</div>
            <div class="info-row">
                <div class="info-label">Customer:</div>
                <div class="info-value"><strong>{{ $job->customer_name }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Vehicle:</div>
                <div class="info-value">{{ $job->vehicle_description }}</div>
            </div>
            @if($job->vehicle_license_plate)
            <div class="info-row">
                <div class="info-label">License Plate:</div>
                <div class="info-value">{{ $job->vehicle_license_plate }}</div>
            </div>
            @endif
            <div class="info-row">
                <div class="info-label">Service:</div>
                <div class="info-value">{{ $job->service_type }}</div>
            </div>
            @if($job->rim_count || $job->rim_size)
            <div class="info-row">
                <div class="info-label">Rim Details:</div>
                <div class="info-value">{{ $job->rim_count ? $job->rim_count.'× ' : '' }}{{ $job->rim_size }}</div>
            </div>
            @endif
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    <span class="pill" style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
                        {{ $job->status_label }}
                    </span>
                </div>
            </div>
            @if($job->expected_completion_at)
            <div class="info-row">
                <div class="info-label">Expected Done:</div>
                <div class="info-value">{{ $job->expected_completion_at->format('M j, Y \a\t g:i A') }}</div>
            </div>
            @endif
        </div>

        @if($job->tracking_token)
        <div class="track-box">
            <p>Track this job in real time — no login needed:</p>
            <a href="{{ url('/track/' . $job->tracking_token) }}" class="button">
                🔍 Track This Job
            </a>
        </div>
        @endif

        <p style="color:#888;font-size:13px;margin-top:20px;">
            Questions? Call us at <strong>{{ \App\Models\AppSetting::get('shop_phone', '901-357-2348') }}</strong>.
        </p>
    </div>

    <div class="footer">
        <p>
            <strong>{{ \App\Models\AppSetting::get('shop_name', 'Russell Tire') }}</strong><br>
            This update was sent because your shop referred this job to us.<br>
            Job #{{ $job->id }} &mdash; {{ now()->format('M j, Y') }}
        </p>
    </div>
</div>
</body>
</html>
