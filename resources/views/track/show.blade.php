<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Tracker — Russell Tire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --brand:#FF4C1C; --dark:#1A1A1A; }
        body { background:#f0f2f5; font-family:'Segoe UI',Tahoma,sans-serif; min-height:100vh; padding-bottom:40px; }
        .rt-header { background:var(--dark); color:white; padding:18px 20px; text-align:center; border-bottom:4px solid var(--brand); }
        .rt-header .logo { color:var(--brand); font-size:1.5rem; font-weight:900; }
        .rt-header .sub { font-size:.8rem; color:#aaa; }
        .card-wrap { max-width:520px; margin:24px auto; padding:0 14px; }
        .info-card { background:white; border-radius:16px; padding:22px; margin-bottom:16px; box-shadow:0 2px 10px rgba(0,0,0,.07); }
        .info-card h5 { font-size:.72rem; text-transform:uppercase; letter-spacing:.7px; font-weight:700; color:#aaa; margin-bottom:14px; }
        .info-row { display:flex; align-items:center; gap:10px; padding:7px 0; border-bottom:1px solid #f5f5f5; font-size:.88rem; }
        .info-row:last-child { border-bottom:none; }
        .info-row i { color:#aaa; flex-shrink:0; font-size:1rem; }
        .info-row .lbl { color:#666; width:110px; flex-shrink:0; font-size:.8rem; }
        .info-row .val { font-weight:600; color:#1a1a1a; }

        /* Status pill */
        .status-hero { text-align:center; padding:24px 20px; border-radius:16px; margin-bottom:16px; }
        .status-hero .label { font-size:1.5rem; font-weight:900; }
        .status-hero .sub { font-size:.84rem; opacity:.85; margin-top:4px; }

        /* Timeline */
        .timeline { position:relative; padding-left:28px; }
        .timeline::before { content:''; position:absolute; left:10px; top:8px; bottom:8px; width:2px; background:#dee2e6; }
        .tl-step { position:relative; margin-bottom:20px; }
        .tl-dot { position:absolute; left:-24px; top:2px; width:16px; height:16px; border-radius:50%; border:3px solid #dee2e6; background:white; }
        .tl-dot.done { background:var(--brand); border-color:var(--brand); }
        .tl-dot.active { background:white; border-color:var(--brand); box-shadow:0 0 0 3px rgba(255,76,28,.2); }
        .tl-label { font-size:.88rem; font-weight:700; color:#555; }
        .tl-label.done { color:#1a1a1a; }
        .tl-label.active { color:var(--brand); }
        .tl-time { font-size:.74rem; color:#aaa; }

        .refresh-note { text-align:center; color:#aaa; font-size:.74rem; margin-top:6px; }
    </style>
</head>
<body>

<div class="rt-header">
    <div class="logo">RUSSELL TIRE</div>
    <div class="sub">Live Job Tracker</div>
</div>

@php
$statusOrder = ['pending','dispatched','en_route','picked_up','in_shop','completed'];
$currentIndex = array_search($job->status, $statusOrder);

$statusColors = [
    'pending'    => ['bg'=>'#e2e3e5','color'=>'#41464b'],
    'dispatched' => ['bg'=>'#fff3cd','color'=>'#856404'],
    'en_route'   => ['bg'=>'#cff4fc','color'=>'#0c5460'],
    'picked_up'  => ['bg'=>'#cfe2ff','color'=>'#084298'],
    'in_shop'    => ['bg'=>'#d1e7dd','color'=>'#0a3622'],
    'completed'  => ['bg'=>'#d4edda','color'=>'#155724'],
    'cancelled'  => ['bg'=>'#f8d7da','color'=>'#721c24'],
];
$sc = $statusColors[$job->status] ?? ['bg'=>'#e2e3e5','color'=>'#333'];

$statusMessages = [
    'pending'    => 'Your request has been received. We\'ll dispatch a driver soon.',
    'dispatched' => 'A driver has been assigned and will head to the pickup location.',
    'en_route'   => 'Your driver is on the way to the pickup location.',
    'picked_up'  => 'The wheels have been picked up and are in transit to our shop.',
    'in_shop'    => 'The wheels are at our shop and service has begun.',
    'completed'  => 'Service is complete! Your wheels are ready.',
    'cancelled'  => 'This job has been cancelled. Please contact us for details.',
];

$stepLabels = [
    'pending'    => 'Request Received',
    'dispatched' => 'Driver Assigned',
    'en_route'   => 'Driver En Route',
    'picked_up'  => 'Wheels Picked Up',
    'in_shop'    => 'In Shop',
    'completed'  => 'Completed',
];
@endphp

<div class="card-wrap">

    {{-- Status Hero --}}
    <div class="status-hero" style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
        <div class="label">{{ $job->status_label }}</div>
        <div class="sub">{{ $statusMessages[$job->status] ?? '' }}</div>
    </div>

    {{-- Job Info --}}
    <div class="info-card">
        <h5>Job Details</h5>
        <div class="info-row">
            <i class="bi bi-person-fill"></i>
            <span class="lbl">Customer</span>
            <span class="val">{{ $job->customer_name }}</span>
        </div>
        <div class="info-row">
            <i class="bi bi-car-front"></i>
            <span class="lbl">Vehicle</span>
            <span class="val">{{ $job->vehicle_description }}</span>
        </div>
        @if($job->vehicle_license_plate)
        <div class="info-row">
            <i class="bi bi-credit-card"></i>
            <span class="lbl">License Plate</span>
            <span class="val">{{ $job->vehicle_license_plate }}</span>
        </div>
        @endif
        @if($job->vehicle_color)
        <div class="info-row">
            <i class="bi bi-palette"></i>
            <span class="lbl">Color</span>
            <span class="val">{{ $job->vehicle_color }}</span>
        </div>
        @endif
        <div class="info-row">
            <i class="bi bi-tools"></i>
            <span class="lbl">Service</span>
            <span class="val">{{ $job->service_type }}</span>
        </div>
        @if($job->rim_count || $job->rim_size)
        <div class="info-row">
            <i class="bi bi-circle"></i>
            <span class="lbl">Rims</span>
            <span class="val">{{ $job->rim_count ? $job->rim_count.'× ' : '' }}{{ $job->rim_size }}</span>
        </div>
        @endif
        @if($job->assignedDriver)
        <div class="info-row">
            <i class="bi bi-truck"></i>
            <span class="lbl">Driver</span>
            <span class="val">{{ $job->assignedDriver->name }}</span>
        </div>
        @endif
        @if($job->expected_completion_at)
        <div class="info-row">
            <i class="bi bi-clock"></i>
            <span class="lbl">Expected Done</span>
            <span class="val">{{ $job->expected_completion_at->format('M j, Y g:i A') }}</span>
        </div>
        @endif
        @if($job->in_shop_at)
        <div class="info-row">
            <i class="bi bi-building"></i>
            <span class="lbl">Arrived at Shop</span>
            <span class="val">{{ $job->in_shop_at->format('M j, Y g:i A') }}</span>
        </div>
        @endif
    </div>

    {{-- Progress Timeline --}}
    @if($job->status !== 'cancelled')
    <div class="info-card">
        <h5>Progress</h5>
        <div class="timeline">
            @foreach($stepLabels as $key => $label)
            @php
                $stepIdx = array_search($key, $statusOrder);
                $isDone = $stepIdx < $currentIndex;
                $isActive = $stepIdx === $currentIndex;
                $dotClass = $isDone ? 'done' : ($isActive ? 'active' : '');
                $labelClass = $isDone ? 'done' : ($isActive ? 'active' : '');
            @endphp
            <div class="tl-step">
                <div class="tl-dot {{ $dotClass }}"></div>
                <div class="tl-label {{ $labelClass }}">{{ $label }}</div>
                @if($isActive)
                <div class="tl-time">Current status — {{ now()->format('M j, g:i A') }}</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Contact --}}
    <div class="info-card" style="text-align:center;padding:18px;">
        <p style="color:#666;font-size:.85rem;margin-bottom:12px;">Questions about this job?</p>
        <a href="tel:{{ \App\Models\AppSetting::get('shop_phone','901-357-2348') }}" style="color:var(--brand);font-weight:700;font-size:1.1rem;text-decoration:none;">
            <i class="bi bi-telephone-fill"></i>
            {{ \App\Models\AppSetting::get('shop_phone','901-357-2348') }}
        </a>
    </div>

    <p class="refresh-note">
        <i class="bi bi-arrow-clockwise"></i>
        Refresh this page for the latest status.
        @if($job->referralSource) Referred by {{ $job->referralSource->name }}. @endif
    </p>
</div>

</body>
</html>
