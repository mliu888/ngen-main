<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Submitted — Russell Tire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --brand:#FF4C1C; --dark:#1A1A1A; }
        body { background:#f0f2f5; font-family:'Segoe UI',Tahoma,sans-serif; min-height:100vh; }
        .rt-header { background:var(--dark); color:white; padding:18px 20px; text-align:center; border-bottom:4px solid var(--brand); }
        .rt-header .logo { color:var(--brand); font-size:1.5rem; font-weight:900; }
        .card-wrap { max-width:480px; margin:32px auto; padding:0 16px; }
        .success-card { background:white; border-radius:20px; padding:36px 28px; text-align:center; box-shadow:0 4px 20px rgba(0,0,0,.08); }
        .check-circle { width:72px; height:72px; background:#d1e7dd; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; }
        .check-circle i { font-size:2.2rem; color:#0a3622; }
        .success-card h2 { font-size:1.4rem; font-weight:800; color:#1a1a1a; margin-bottom:8px; }
        .success-card p { color:#666; font-size:.9rem; }
        .track-box { background:#f8f9fa; border-radius:12px; padding:18px; margin:20px 0; text-align:center; }
        .track-box p { font-size:.83rem; color:#555; margin-bottom:12px; }
        .track-btn { background:var(--brand); color:white; border:none; border-radius:10px; padding:12px 24px; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
        .back-link { color:var(--brand); text-decoration:none; font-weight:600; font-size:.88rem; }
    </style>
</head>
<body>

<div class="rt-header">
    <div class="logo">RUSSELL TIRE</div>
</div>

<div class="card-wrap">
    <div class="success-card">
        <div class="check-circle">
            <i class="bi bi-check-lg"></i>
        </div>
        <h2>Pickup Request Submitted!</h2>
        <p>
            Thanks, <strong>{{ $referralSource->name }}</strong>! We've received your referral and
            will follow up shortly.
        </p>

        @if($job && $job->tracking_token)
        <div class="track-box">
            <p>Track this job in real time — no login required:</p>
            <a href="{{ url('/track/' . $job->tracking_token) }}" class="track-btn">
                <i class="bi bi-geo-alt-fill"></i> Track This Job
            </a>
        </div>
        <p style="font-size:.75rem;color:#aaa;">
            Bookmark the tracking link above — we'll also email you updates as the status changes.
        </p>
        @endif

        <a href="{{ route('referral.form', $referralSource->slug) }}" class="back-link">
            <i class="bi bi-plus-circle"></i> Submit Another Pickup Request
        </a>
    </div>
</div>

</body>
</html>
