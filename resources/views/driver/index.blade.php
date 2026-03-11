<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Driver — Russell Tire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root { --brand:#FF4C1C; --dark:#1A1A1A; }
        * { box-sizing:border-box; }
        body { background:#f0f2f5; font-family:'Segoe UI',Tahoma,sans-serif; min-height:100vh; padding-bottom:72px; }

        /* ── Header ── */
        .dv-header {
            background:var(--dark); color:white; padding:14px 16px;
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:200;
        }
        .dv-header .brand { color:var(--brand); font-weight:800; font-size:1.2rem; }
        .dv-header .user  { font-size:.78rem; color:#aaa; }

        /* ── Summary bar ── */
        .summary-bar {
            background:white; padding:10px 16px;
            display:flex; gap:20px; border-bottom:1px solid #e9ecef;
            overflow-x:auto; white-space:nowrap;
        }
        .sum-item { text-align:center; flex-shrink:0; }
        .sum-item .num { font-size:1.5rem; font-weight:800; line-height:1; }
        .sum-item .lbl { font-size:.65rem; color:#999; margin-top:1px; text-transform:uppercase; letter-spacing:.4px; }

        /* ── Section label ── */
        .section-label {
            padding:12px 16px 4px;
            font-size:.68rem; text-transform:uppercase; letter-spacing:.7px;
            font-weight:700; color:#aaa;
        }

        /* ── Job card ── */
        .job-card {
            background:white; border-radius:16px;
            margin:8px 14px;
            box-shadow:0 2px 10px rgba(0,0,0,.07);
            border-left:6px solid #dee2e6;
            overflow:hidden;
        }
        .job-card.status-dispatched { border-left-color:#ffc107; }
        .job-card.status-en_route   { border-left-color:#17a2b8; }
        .job-card.status-picked_up  { border-left-color:#0d6efd; }
        .job-card.status-in_shop    { border-left-color:#28a745; }
        .job-card.status-pending    { border-left-color:#adb5bd; }

        /* Card body */
        .jc-body { padding:14px 16px 10px; }

        /* Top row: customer name + status pill */
        .jc-top { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:6px; }
        .jc-name { font-size:1.05rem; font-weight:700; color:#1a1a1a; }
        .status-pill {
            border-radius:20px; padding:4px 10px;
            font-size:.7rem; font-weight:700; white-space:nowrap; flex-shrink:0; margin-left:8px;
        }

        /* Info lines */
        .jc-line { font-size:.84rem; color:#555; display:flex; align-items:center; gap:6px; margin-bottom:3px; }
        .jc-line i { color:#aaa; font-size:.9rem; flex-shrink:0; }
        .jc-line strong { color:#1a1a1a; }

        /* Expected completion badge */
        .due-badge {
            display:inline-flex; align-items:center; gap:4px;
            background:#fff3cd; color:#856404; border-radius:8px;
            padding:4px 10px; font-size:.75rem; font-weight:600; margin-top:6px;
        }
        .due-badge.overdue { background:#fde8e8; color:#b91c1c; }

        /* ── Button row ── */
        .jc-actions {
            display:flex; gap:0; border-top:1px solid #f0f0f0;
        }
        .jc-btn {
            flex:1; padding:13px 6px;
            font-size:.82rem; font-weight:700;
            border:none; background:transparent; cursor:pointer;
            display:flex; flex-direction:column; align-items:center; gap:3px;
            transition:background .15s; color:#444;
            text-decoration:none;
        }
        .jc-btn i { font-size:1.2rem; }
        .jc-btn:hover, .jc-btn:focus { background:#f8f8f8; color:#1a1a1a; }
        .jc-btn.primary { color:var(--brand); }
        .jc-btn.primary:hover { background:#fff5f3; }
        .jc-btn.nav-btn { color:#17a2b8; }
        .jc-btn.nav-btn:hover { background:#f0fbff; }
        .jc-btn.call-btn { color:#28a745; }
        .jc-btn.call-btn:hover { background:#f0fff4; }
        .jc-btn + .jc-btn { border-left:1px solid #f0f0f0; }

        /* ── Empty state ── */
        .empty-state { text-align:center; padding:56px 20px; color:#aaa; }
        .empty-state i { font-size:3.5rem; display:block; margin-bottom:12px; }
        .empty-state h4 { font-size:1rem; font-weight:600; color:#666; margin:0 0 6px; }
        .empty-state p  { font-size:.84rem; margin:0; }

        /* ── Bottom nav ── */
        .bottom-nav {
            position:fixed; bottom:0; left:0; right:0;
            background:white; border-top:1px solid #e9ecef;
            display:flex; z-index:100; box-shadow:0 -2px 8px rgba(0,0,0,.06);
        }
        .bottom-nav a {
            flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center;
            padding:9px 4px 6px; text-decoration:none; color:#6c757d; font-size:.66rem;
            transition:color .15s;
        }
        .bottom-nav a i { font-size:1.35rem; }
        .bottom-nav a.active, .bottom-nav a:hover { color:var(--brand); }

        @media (min-width:480px) {
            .job-card { margin:8px auto; max-width:480px; }
        }
    </style>
</head>
<body>

{{-- Header --}}
<div class="dv-header">
    <div>
        <div class="brand">Russell Tire</div>
        <div class="user"><i class="bi bi-person-fill"></i> {{ Auth::user()->name }}</div>
    </div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" style="background:none;border:none;color:#aaa;font-size:.8rem;cursor:pointer;padding:6px 8px;">
            <i class="bi bi-box-arrow-right"></i> Sign Out
        </button>
    </form>
</div>

{{-- Summary bar --}}
@php
$byStatus = $activeJobs->groupBy('status');
$statusMeta = [
    'dispatched' => ['label'=>'Dispatched', 'color'=>'#856404'],
    'en_route'   => ['label'=>'En Route',   'color'=>'#0c5460'],
    'picked_up'  => ['label'=>'Picked Up',  'color'=>'#084298'],
    'in_shop'    => ['label'=>'In Shop',    'color'=>'#0a3622'],
    'pending'    => ['label'=>'Pending',    'color'=>'#6c757d'],
];
@endphp
<div class="summary-bar">
    <div class="sum-item">
        <div class="num" style="color:var(--brand);">{{ $activeJobs->count() }}</div>
        <div class="lbl">Active</div>
    </div>
    @foreach($statusMeta as $s => $m)
        @if(isset($byStatus[$s]))
        <div class="sum-item">
            <div class="num" style="color:{{ $m['color'] }};">{{ $byStatus[$s]->count() }}</div>
            <div class="lbl">{{ $m['label'] }}</div>
        </div>
        @endif
    @endforeach
    @if($completedToday > 0)
    <div class="sum-item">
        <div class="num" style="color:#28a745;">{{ $completedToday }}</div>
        <div class="lbl">Done Today</div>
    </div>
    @endif
</div>

{{-- Flash --}}
@if(session('success'))
<div class="mx-3 mt-3 alert alert-success py-2 mb-0" style="font-size:.84rem;border-radius:10px;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

{{-- Job list --}}
@if($activeJobs->count() > 0)

@php
$sorted = $activeJobs->sortByDesc(fn($j) => match($j->status) {
    'en_route'   => 5,
    'dispatched' => 4,
    'picked_up'  => 3,
    'in_shop'    => 2,
    default      => 1,
});
@endphp

<div class="section-label">Your Assigned Jobs</div>

@foreach($sorted as $job)
@php
$pillStyles = [
    'dispatched' => ['bg'=>'#fff3cd', 'color'=>'#856404', 'label'=>'Dispatched'],
    'en_route'   => ['bg'=>'#cff4fc', 'color'=>'#0c5460', 'label'=>'En Route'],
    'picked_up'  => ['bg'=>'#cfe2ff', 'color'=>'#084298', 'label'=>'Picked Up'],
    'in_shop'    => ['bg'=>'#d1e7dd', 'color'=>'#0a3622', 'label'=>'In Shop'],
    'pending'    => ['bg'=>'#e2e3e5', 'color'=>'#41464b', 'label'=>'Pending'],
];
$ps = $pillStyles[$job->status] ?? ['bg'=>'#e2e3e5','color'=>'#333','label'=>ucfirst($job->status)];
$isOverdue = $job->expected_completion_at && $job->expected_completion_at->isPast() && !in_array($job->status, ['in_shop','completed']);
@endphp

<div class="job-card status-{{ $job->status }}">
    {{-- Card body --}}
    <div class="jc-body">
        <div class="jc-top">
            <div class="jc-name">{{ $job->customer_name }}</div>
            <span class="status-pill" style="background:{{ $ps['bg'] }};color:{{ $ps['color'] }};">
                {{ $ps['label'] }}
            </span>
        </div>

        <div class="jc-line">
            <i class="bi bi-car-front"></i>
            <span>
                <strong>{{ $job->vehicle_description ?: 'Vehicle TBD' }}</strong>
                @if($job->vehicle_color) · {{ $job->vehicle_color }} @endif
                @if($job->vehicle_license_plate) · <strong>{{ $job->vehicle_license_plate }}</strong> @endif
            </span>
        </div>

        @if($job->rim_count || $job->rim_size)
        <div class="jc-line">
            <i class="bi bi-circle"></i>
            <span>{{ $job->rim_count ? $job->rim_count.'× ' : '' }}{{ $job->rim_size ?: '' }} rims</span>
        </div>
        @endif

        <div class="jc-line">
            <i class="bi bi-tools" style="color:var(--brand);"></i>
            <span>{{ $job->service_type }}</span>
        </div>

        @if($job->customer_address)
        <div class="jc-line">
            <i class="bi bi-geo-alt"></i>
            <span>{{ $job->customer_address }}</span>
        </div>
        @endif

        @if($job->scheduled_pickup)
        <div class="jc-line">
            <i class="bi bi-calendar-event"></i>
            <span>Pickup: <strong>{{ $job->scheduled_pickup->format('M j, g:i A') }}</strong></span>
        </div>
        @endif

        @if($job->expected_completion_at)
        <div class="due-badge {{ $isOverdue ? 'overdue' : '' }}">
            <i class="bi bi-{{ $isOverdue ? 'exclamation-triangle-fill' : 'clock' }}"></i>
            Due {{ $job->expected_completion_at->format('M j, g:i A') }}
            @if($isOverdue) — Overdue! @endif
        </div>
        @endif

        @if($job->admin_notes)
        <div style="background:#fff3cd;border-radius:8px;padding:7px 10px;margin-top:8px;font-size:.78rem;color:#856404;">
            <i class="bi bi-exclamation-triangle"></i> {{ Str::limit($job->admin_notes, 80) }}
        </div>
        @endif
    </div>

    {{-- Action buttons --}}
    <div class="jc-actions">
        <a href="{{ route('driver.show', $job) }}" class="jc-btn primary">
            <i class="bi bi-pencil-square"></i>
            <span>Open Job</span>
        </a>

        @if($job->customer_address)
        <a href="https://maps.apple.com/?q={{ urlencode($job->customer_address) }}"
           target="_blank" class="jc-btn nav-btn">
            <i class="bi bi-geo-alt-fill"></i>
            <span>Navigate</span>
        </a>
        @endif

        <a href="tel:{{ $job->customer_phone }}" class="jc-btn call-btn">
            <i class="bi bi-telephone-fill"></i>
            <span>Call</span>
        </a>
    </div>
</div>
@endforeach

@else
<div class="empty-state">
    <i class="bi bi-truck"></i>
    <h4>No active jobs</h4>
    <p>You're all caught up! Check back soon.</p>
</div>
@endif

{{-- Bottom nav --}}
<div class="bottom-nav">
    <a href="{{ url('/driver') }}" class="active">
        <i class="bi bi-truck"></i>My Jobs
    </a>
    <a href="{{ route('pickup-jobs.index') }}">
        <i class="bi bi-grid-3x3-gap"></i>Shop Board
    </a>
    <a href="{{ route('pickup-jobs.create') }}">
        <i class="bi bi-plus-circle"></i>New Job
    </a>
    <a href="{{ url('/dashboard') }}">
        <i class="bi bi-speedometer2"></i>Dashboard
    </a>
</div>

</body>
</html>
