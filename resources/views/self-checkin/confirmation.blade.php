<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Checked In - Russell Tire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --brand: #FF4C1C;
            --dark: #1A1A1A;
        }
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .ci-header {
            background: var(--dark);
            color: white;
            padding: 16px 20px;
            text-align: center;
        }
        .ci-header .brand-name { color: var(--brand); font-weight: 800; font-size: 1.5rem; }

        .confirm-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.1);
            margin: 28px 16px;
            padding: 36px 24px;
            text-align: center;
        }
        .success-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #d4edda;
            color: #28a745;
            font-size: 2.4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .confirm-card h2 {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 8px;
        }
        .confirm-card .sub {
            color: #6c757d;
            margin-bottom: 28px;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        .info-row {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 16px 18px;
            text-align: left;
            margin-bottom: 12px;
        }
        .info-row .label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #999;
            font-weight: 700;
            margin-bottom: 2px;
        }
        .info-row .value {
            font-size: 1rem;
            font-weight: 600;
            color: #1a1a1a;
        }
        .queue-badge {
            display: inline-block;
            background: #fff0eb;
            color: var(--brand);
            border: 1.5px solid var(--brand);
            border-radius: 20px;
            padding: 6px 18px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 24px;
        }
        .btn-new-checkin {
            display: block;
            background: var(--brand);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            margin-top: 24px;
            transition: background 0.2s;
        }
        .btn-new-checkin:hover { background: #CC3D16; color: white; }

        @media (min-width: 480px) {
            .confirm-card { margin: 32px auto; max-width: 460px; }
        }
    </style>
</head>
<body>

<div class="ci-header">
    <div class="brand-name">Russell Tire</div>
</div>

<div class="confirm-card">
    <div class="success-icon">
        <i class="bi bi-check-lg"></i>
    </div>

    <h2>You're Checked In!</h2>
    <p class="sub">
        A team member will be with you shortly.<br>
        Please have a seat in our waiting area.
    </p>

    <div class="queue-badge">
        <i class="bi bi-clock"></i> Queue #{{ $serviceRequest->id }}
    </div>

    <div class="info-row">
        <div class="label">Name</div>
        <div class="value">{{ $serviceRequest->name }}</div>
    </div>

    @if($serviceRequest->vehicle_year || $serviceRequest->vehicle_make || $serviceRequest->vehicle_model)
    <div class="info-row">
        <div class="label">Vehicle</div>
        <div class="value">
            {{ trim($serviceRequest->vehicle_year . ' ' . $serviceRequest->vehicle_make . ' ' . $serviceRequest->vehicle_model) }}
        </div>
    </div>
    @endif

    <div class="info-row">
        <div class="label">Service Requested</div>
        <div class="value">{{ $serviceRequest->service_type }}</div>
    </div>

    <div class="info-row">
        <div class="label">Checked In At</div>
        <div class="value">{{ $serviceRequest->checked_in_at->format('g:i A \o\n M j, Y') }}</div>
    </div>

    @if($serviceRequest->customer_notes)
    <div class="info-row">
        <div class="label">Your Notes</div>
        <div class="value" style="font-weight:400;color:#555">{{ $serviceRequest->customer_notes }}</div>
    </div>
    @endif

    <p style="margin-top:20px;font-size:0.85rem;color:#999;">
        Thank you for choosing Russell Tire!
    </p>

    <a href="{{ route('self-checkin.show') }}" class="btn-new-checkin">
        <i class="bi bi-plus-circle"></i> Check In Another Vehicle
    </a>
</div>

</body>
</html>
