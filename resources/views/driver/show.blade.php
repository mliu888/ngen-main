<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Job #{{ $pickupJob->id }} · {{ $pickupJob->customer_name }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root { --brand:#FF4C1C; --brand-dark:#CC3D16; --dark:#1A1A1A; }
        * { box-sizing:border-box; }
        body { background:#f0f2f5; font-family:'Segoe UI',Tahoma,sans-serif; min-height:100vh; padding-bottom:72px; }

        /* ── Header ── */
        .dv-header {
            background:var(--dark); color:white; padding:12px 16px;
            display:flex; align-items:center; gap:12px;
            position:sticky; top:0; z-index:200;
        }
        .dv-back { color:white; font-size:1.5rem; text-decoration:none; flex-shrink:0; padding:4px; }
        .dv-title { flex:1; min-width:0; }
        .dv-title h1 { font-size:.95rem; font-weight:700; margin:0; color:white; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .dv-title p  { color:#aaa; font-size:.75rem; margin:0; }

        /* ── Status banner ── */
        .status-banner { padding:11px 16px; font-weight:700; font-size:.88rem; text-align:center; }

        /* ── Section card ── */
        .sec-card {
            background:white; border-radius:16px;
            margin:10px 14px; padding:18px 16px;
            box-shadow:0 2px 10px rgba(0,0,0,.07);
        }
        .sec-card h2 {
            font-size:.88rem; font-weight:700; color:#1a1a1a;
            border-bottom:2px solid #f3f4f6; padding-bottom:8px; margin-bottom:14px;
            display:flex; align-items:center; gap:8px;
        }
        .sec-card h2 i { color:var(--brand); }

        /* ── Info rows ── */
        .info-row { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:7px; font-size:.87rem; }
        .info-row .lbl { color:#888; flex-shrink:0; margin-right:8px; }
        .info-row .val { font-weight:600; color:#1a1a1a; text-align:right; }

        /* ── Form ── */
        .form-label { font-weight:600; font-size:.84rem; color:#444; margin-bottom:4px; display:block; }
        .form-hint  { font-size:.73rem; color:#999; margin-top:3px; }
        .form-control, .form-select {
            font-size:.95rem; padding:13px 14px; border-radius:11px;
            border:1.5px solid #e0e0e0; width:100%; display:block;
            background:white; color:#1a1a1a; appearance:none; -webkit-appearance:none;
            transition:border-color .2s, box-shadow .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color:var(--brand); box-shadow:0 0 0 3px rgba(255,76,28,.15); outline:none;
        }
        .input-group { display:flex; gap:6px; }
        .input-group .form-control { flex:1; }

        /* ── VIN bar ── */
        .btn-scan {
            border:1.5px solid #e0e0e0; border-radius:11px; padding:0 13px;
            background:white; font-size:1.3rem; color:#666; cursor:pointer; flex-shrink:0;
        }
        .btn-decode {
            border:none; border-radius:11px; padding:0 14px;
            background:var(--brand); color:white; font-weight:700;
            font-size:.82rem; cursor:pointer; white-space:nowrap; flex-shrink:0;
        }
        .decode-status { font-size:.76rem; margin-top:4px; min-height:16px; }

        /* ── Condition pills ── */
        .cond-row { display:flex; flex-wrap:wrap; gap:8px; }
        .cond-pill {
            border:2px solid #e0e0e0; border-radius:20px; padding:8px 14px;
            font-size:.8rem; font-weight:700; cursor:pointer; background:white;
            transition:all .15s; user-select:none;
        }
        .cond-pill.selected                 { color:white; }
        .cond-pill[data-val=good].selected   { background:#28a745; border-color:#28a745; }
        .cond-pill[data-val=fair].selected   { background:#e69c00; border-color:#e69c00; color:#fff; }
        .cond-pill[data-val=damaged].selected{ background:#dc3545; border-color:#dc3545; }
        .cond-pill[data-val=severe].selected { background:#7c1c1c; border-color:#7c1c1c; }
        .cond-pill[data-val=unknown].selected{ background:#6c757d; border-color:#6c757d; }

        /* ── Status action buttons ── */
        .status-btns { display:flex; flex-direction:column; gap:10px; }
        .btn-status {
            display:flex; align-items:center; gap:14px;
            padding:16px 18px; border-radius:14px; border:2.5px solid transparent;
            cursor:pointer; width:100%; text-align:left; transition:all .2s;
            background:white; font-size:.95rem; font-weight:700;
        }
        .btn-status i { font-size:1.5rem; flex-shrink:0; }
        .btn-status .btn-desc { font-size:.75rem; font-weight:400; color:inherit; opacity:.8; margin-top:2px; }
        .btn-status.en-route  { border-color:#17a2b8; color:#0c5460; background:#f0fbff; }
        .btn-status.picked-up { border-color:#0d6efd; color:#084298; background:#f0f5ff; }
        .btn-status.in-shop   { border-color:#28a745; color:#0a3622; background:#f0fff4; }
        .btn-status.active-status { box-shadow:0 0 0 3px rgba(0,0,0,.12); }
        .btn-status.en-route.active-status  { box-shadow:0 0 0 3px rgba(23,162,184,.35); }
        .btn-status.picked-up.active-status { box-shadow:0 0 0 3px rgba(13,110,253,.35); }
        .btn-status.in-shop.active-status   { box-shadow:0 0 0 3px rgba(40,167,69,.35); }
        .btn-status .check { margin-left:auto; font-size:1.2rem; opacity:0; }
        .btn-status.active-status .check { opacity:1; }

        /* ── Wheel cards ── */
        .wheel-card {
            border:1.5px solid #e0e0e0; border-radius:12px;
            padding:14px; margin-bottom:10px; background:#fafafa; position:relative;
        }
        .wheel-card.good    { border-left:5px solid #28a745; }
        .wheel-card.fair    { border-left:5px solid #e69c00; }
        .wheel-card.damaged { border-left:5px solid #dc3545; }
        .wheel-card.severe  { border-left:5px solid #7c1c1c; }
        .wheel-card-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; }
        .wheel-number { font-weight:700; color:#1a1a1a; font-size:.88rem; }
        .btn-remove-wheel {
            background:none; border:none; color:#dc3545; cursor:pointer;
            font-size:1rem; padding:2px 6px; border-radius:6px;
        }
        .btn-remove-wheel:hover { background:#fde8e8; }

        /* ── Add Wheel button ── */
        .btn-add-wheel {
            display:flex; align-items:center; justify-content:center; gap:8px;
            width:100%; padding:14px; border-radius:12px;
            border:2px dashed #dee2e6; background:white; cursor:pointer;
            color:#666; font-size:.88rem; font-weight:600; transition:all .2s;
        }
        .btn-add-wheel:hover { border-color:var(--brand); color:var(--brand); background:#fff5f3; }
        .btn-add-wheel i { font-size:1.2rem; }

        /* ── Big save button ── */
        .btn-save {
            display:block; width:100%; padding:17px;
            background:var(--brand); color:white; border:none;
            border-radius:14px; font-size:1rem; font-weight:800;
            cursor:pointer; transition:background .2s; text-align:center;
        }
        .btn-save:hover { background:var(--brand-dark); }
        .btn-save:disabled { opacity:.6; cursor:default; }

        /* ── Photo grid ── */
        .photo-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:6px; }
        .photo-thumb { aspect-ratio:1; border-radius:8px; overflow:hidden; }
        .photo-thumb img { width:100%;height:100%;object-fit:cover; }
        .photo-add-tile {
            aspect-ratio:1; border-radius:8px; border:2px dashed #dee2e6;
            display:flex; flex-direction:column; align-items:center; justify-content:center;
            color:#aaa; cursor:pointer; background:white; font-size:.7rem; font-weight:600; gap:4px;
        }
        .photo-add-tile i { font-size:1.8rem; }

        /* ── Camera overlay ── */
        #cam-overlay {
            display:none; position:fixed; inset:0; background:rgba(0,0,0,.92);
            z-index:9999; flex-direction:column; align-items:center; justify-content:center;
        }
        #cam-overlay.open { display:flex; }
        #cam-video { width:100%; max-width:400px; border-radius:12px; }
        .cam-hint { color:white; font-size:.82rem; margin-top:10px; text-align:center; }
        .scan-line {
            position:absolute; left:0; right:0; height:2px;
            background:var(--brand); animation:scanAnim 2.5s ease-in-out infinite;
        }
        @keyframes scanAnim { 0%,100%{top:15%} 50%{top:80%} }
        .btn-cancel-cam {
            margin-top:18px; padding:11px 28px; border:2px solid white;
            background:transparent; color:white; border-radius:10px; cursor:pointer; font-size:.9rem;
        }

        /* ── Bottom nav ── */
        .bottom-nav {
            position:fixed; bottom:0; left:0; right:0; background:white;
            border-top:1px solid #e9ecef; display:flex; z-index:100;
            box-shadow:0 -2px 8px rgba(0,0,0,.06);
        }
        .bottom-nav a {
            flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center;
            padding:9px 4px 6px; text-decoration:none; color:#6c757d; font-size:.66rem;
        }
        .bottom-nav a i { font-size:1.3rem; }
        .bottom-nav a.active, .bottom-nav a:hover { color:var(--brand); }

        @media (min-width:480px) {
            .sec-card { margin:10px auto; max-width:480px; }
        }
    </style>
</head>
<body>

{{-- Camera overlay --}}
<div id="cam-overlay">
    <div style="position:relative;width:100%;max-width:400px;">
        <video id="cam-video" autoplay muted playsinline></video>
        <div class="scan-line"></div>
    </div>
    <p class="cam-hint">Point at the VIN barcode on the dashboard or door jamb</p>
    <button type="button" class="btn-cancel-cam" onclick="stopCam()">Cancel</button>
</div>

{{-- Header --}}
<div class="dv-header">
    <a href="{{ route('driver.index') }}" class="dv-back"><i class="bi bi-arrow-left"></i></a>
    <div class="dv-title">
        <h1>Job #{{ $pickupJob->id }} — {{ $pickupJob->customer_name }}</h1>
        <p>{{ $pickupJob->service_type }}</p>
    </div>
</div>

{{-- Status banner --}}
@php
$banners = [
    'pending'    => ['bg'=>'#6c757d','color'=>'white', 'msg'=>'Pending — waiting to be dispatched'],
    'dispatched' => ['bg'=>'#ffc107','color'=>'#333',  'msg'=>'Dispatched — head to the customer'],
    'en_route'   => ['bg'=>'#17a2b8','color'=>'white', 'msg'=>'En Route to customer'],
    'picked_up'  => ['bg'=>'#0d6efd','color'=>'white', 'msg'=>'Picked Up — heading back to shop'],
    'in_shop'    => ['bg'=>'#28a745','color'=>'white', 'msg'=>'In Shop — delivered!'],
    'completed'  => ['bg'=>'#1a1a1a','color'=>'white', 'msg'=>'Completed'],
    'cancelled'  => ['bg'=>'#dc3545','color'=>'white', 'msg'=>'Cancelled'],
];
$b = $banners[$pickupJob->status] ?? ['bg'=>'#6c757d','color'=>'white','msg'=>ucfirst($pickupJob->status)];
@endphp
<div class="status-banner" style="background:{{ $b['bg'] }};color:{{ $b['color'] }};">
    {{ $b['msg'] }}
</div>

@if(session('success'))
<div class="mx-3 mt-2 alert alert-success py-2 mb-0" style="font-size:.84rem;border-radius:10px;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

{{-- ─────────────────────────────────────────────────────────────────── --}}
{{-- CUSTOMER & LOCATION CARD                                          --}}
{{-- ─────────────────────────────────────────────────────────────────── --}}
<div class="sec-card">
    <h2><i class="bi bi-person-circle"></i> Customer</h2>

    <div class="info-row">
        <span class="lbl">Name</span>
        <span class="val">{{ $pickupJob->customer_name }}</span>
    </div>
    <div class="info-row">
        <span class="lbl">Phone</span>
        <span class="val">
            <a href="tel:{{ $pickupJob->customer_phone }}"
               style="color:var(--brand);text-decoration:none;font-weight:700;">
                <i class="bi bi-telephone-fill"></i> {{ $pickupJob->customer_phone }}
            </a>
        </span>
    </div>
    @if($pickupJob->customer_address)
    <div class="info-row">
        <span class="lbl">Address</span>
        <span class="val">
            <a href="https://maps.apple.com/?q={{ urlencode($pickupJob->customer_address) }}"
               target="_blank" style="color:#17a2b8;text-decoration:none;font-weight:700;">
                <i class="bi bi-geo-alt-fill"></i> {{ $pickupJob->customer_address }}
            </a>
        </span>
    </div>
    @endif
    @if($pickupJob->scheduled_pickup)
    <div class="info-row">
        <span class="lbl">Pickup Time</span>
        <span class="val">{{ $pickupJob->scheduled_pickup->format('M j, Y g:i A') }}</span>
    </div>
    @endif
    @if($pickupJob->expected_completion_at)
    <div class="info-row">
        <span class="lbl">Due Back</span>
        <span class="val" style="color:{{ $pickupJob->expected_completion_at->isPast() ? '#dc3545' : '#0a3622' }};">
            {{ $pickupJob->expected_completion_at->format('M j, Y g:i A') }}
            @if($pickupJob->expected_completion_at->isPast() && !in_array($pickupJob->status,['in_shop','completed']))
                ⚠️
            @endif
        </span>
    </div>
    @endif
    @if($pickupJob->admin_notes)
    <div style="background:#fff3cd;border-radius:10px;padding:10px 12px;margin-top:8px;font-size:.82rem;color:#856404;">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <strong>Shop Note:</strong> {{ $pickupJob->admin_notes }}
    </div>
    @endif
</div>

{{-- ─────────────────────────────────────────────────────────────────── --}}
{{-- MAIN FORM                                                          --}}
{{-- ─────────────────────────────────────────────────────────────────── --}}
@if(!in_array($pickupJob->status, ['completed','cancelled']))
<form action="{{ route('driver.update', $pickupJob) }}" method="POST"
      enctype="multipart/form-data" id="job-form">
    @csrf @method('PATCH')

    {{-- ── STATUS BUTTONS ── --}}
    <div class="sec-card">
        <h2><i class="bi bi-flag-fill"></i> What's happening right now?</h2>
        <input type="hidden" name="status" id="status-val" value="{{ $pickupJob->status }}">

        <div class="status-btns">
            @if(!in_array($pickupJob->status, ['picked_up','in_shop']))
            <button type="button"
                    class="btn-status en-route {{ $pickupJob->status === 'en_route' ? 'active-status' : '' }}"
                    onclick="pickStatus('en_route', this)">
                <i class="bi bi-arrow-right-circle-fill"></i>
                <div>
                    I'm Heading to the Customer
                    <div class="btn-desc">Tap when you leave the shop</div>
                </div>
                <i class="bi bi-check-circle-fill check"></i>
            </button>
            @endif

            @if(!in_array($pickupJob->status, ['in_shop']))
            <button type="button"
                    class="btn-status picked-up {{ $pickupJob->status === 'picked_up' ? 'active-status' : '' }}"
                    onclick="pickStatus('picked_up', this)">
                <i class="bi bi-check2-circle"></i>
                <div>
                    I've Picked It Up
                    <div class="btn-desc">Tap when you have the vehicle/rims</div>
                </div>
                <i class="bi bi-check-circle-fill check"></i>
            </button>
            @endif

            <button type="button"
                    class="btn-status in-shop {{ $pickupJob->status === 'in_shop' ? 'active-status' : '' }}"
                    onclick="pickStatus('in_shop', this)">
                <i class="bi bi-building-fill"></i>
                <div>
                    Delivered to Shop
                    <div class="btn-desc">Tap when you drop it off at the shop</div>
                </div>
                <i class="bi bi-check-circle-fill check"></i>
            </button>
        </div>

        <p style="font-size:.75rem;color:#aaa;margin-top:10px;margin-bottom:0;">
            Tap a button above, fill in details, then tap Save at the bottom.
        </p>
    </div>

    {{-- ── VEHICLE DETAILS ── --}}
    <div class="sec-card">
        <h2><i class="bi bi-car-front-fill"></i> Vehicle Details</h2>

        <div class="mb-3">
            <label class="form-label">Scan or Enter VIN</label>
            <div class="input-group">
                <input type="text" id="vin-field" name="vehicle_vin"
                       class="form-control"
                       value="{{ old('vehicle_vin', $pickupJob->vehicle_vin) }}"
                       maxlength="17" placeholder="17-character VIN"
                       style="text-transform:uppercase;letter-spacing:1.5px;font-family:monospace;">
                <button type="button" class="btn-scan" onclick="startCam()" title="Scan VIN barcode">
                    <i class="bi bi-qr-code-scan"></i>
                </button>
                <button type="button" class="btn-decode" onclick="decodeVin()">Lookup</button>
            </div>
            <div class="decode-status" id="decode-status"></div>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-4">
                <label class="form-label">Year</label>
                <input type="number" name="vehicle_year" id="v-year"
                       class="form-control" inputmode="numeric"
                       value="{{ old('vehicle_year', $pickupJob->vehicle_year) }}"
                       placeholder="{{ date('Y') }}" min="1900" max="{{ date('Y')+1 }}">
            </div>
            <div class="col-4">
                <label class="form-label">Make</label>
                <input type="text" name="vehicle_make" id="v-make"
                       class="form-control"
                       value="{{ old('vehicle_make', $pickupJob->vehicle_make) }}"
                       placeholder="Toyota">
            </div>
            <div class="col-4">
                <label class="form-label">Model</label>
                <input type="text" name="vehicle_model" id="v-model"
                       class="form-control"
                       value="{{ old('vehicle_model', $pickupJob->vehicle_model) }}"
                       placeholder="Camry">
            </div>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-6">
                <label class="form-label">Color</label>
                <input type="text" name="vehicle_color"
                       class="form-control"
                       value="{{ old('vehicle_color', $pickupJob->vehicle_color) }}"
                       placeholder="e.g. Silver, Midnight Blue">
            </div>
            <div class="col-6">
                <label class="form-label">License Plate</label>
                <input type="text" name="vehicle_license_plate"
                       class="form-control"
                       value="{{ old('vehicle_license_plate', $pickupJob->vehicle_license_plate) }}"
                       placeholder="ABC-1234"
                       style="text-transform:uppercase;">
            </div>
        </div>

        <div class="mb-0">
            <label class="form-label">Mileage at Pickup</label>
            <input type="number" name="vehicle_mileage"
                   class="form-control" inputmode="numeric"
                   value="{{ old('vehicle_mileage', $pickupJob->vehicle_mileage) }}"
                   placeholder="e.g. 48,250">
            <div class="form-hint">Enter the odometer reading when you pick up the vehicle</div>
        </div>
    </div>

    {{-- ── PER-WHEEL DETAILS ── --}}
    <div class="sec-card">
        <h2><i class="bi bi-circle-fill"></i> Wheel Inspection</h2>

        <p style="font-size:.82rem;color:#777;margin-bottom:14px;">
            Add a card for each wheel or rim you're picking up. Tap "Add Wheel" for each one.
        </p>

        {{-- Existing saved wheels --}}
        <div id="wheels-container">
            @php $savedWheels = $pickupJob->wheel_details ?? []; @endphp
            @foreach($savedWheels as $wi => $wheel)
            <div class="wheel-card {{ $wheel['condition'] ?? 'unknown' }}" data-index="{{ $wi }}">
                <div class="wheel-card-header">
                    <div class="wheel-number">
                        <i class="bi bi-circle" style="color:var(--brand)"></i>
                        Wheel {{ $wi + 1 }}
                    </div>
                    <button type="button" class="btn-remove-wheel" onclick="removeWheel(this)">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label">Position</label>
                        <select name="wheels[{{ $wi }}][position]" class="form-select">
                            <option value="">— Select —</option>
                            @foreach(['Front Left (Driver)','Front Right (Pass.)','Rear Left','Rear Right','Spare','All'] as $pos)
                            <option value="{{ $pos }}" {{ ($wheel['position'] ?? '') === $pos ? 'selected' : '' }}>{{ $pos }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Size</label>
                        <input type="text" name="wheels[{{ $wi }}][size]"
                               class="form-control" placeholder='e.g. 18"'
                               value="{{ $wheel['size'] ?? '' }}">
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label">Condition</label>
                    <input type="hidden" name="wheels[{{ $wi }}][condition]"
                           value="{{ $wheel['condition'] ?? 'unknown' }}" class="cond-hidden">
                    <div class="cond-row">
                        @foreach(['unknown'=>'Unknown','good'=>'Good','fair'=>'Fair','damaged'=>'Damaged','severe'=>'Severe'] as $v => $l)
                        <button type="button"
                                class="cond-pill {{ ($wheel['condition'] ?? 'unknown') === $v ? 'selected' : '' }}"
                                data-val="{{ $v }}"
                                onclick="setCond(this)">{{ $l }}</button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="form-label">Damage / Notes</label>
                    <textarea name="wheels[{{ $wi }}][notes]" class="form-control" rows="2"
                              placeholder="Curb rash, bent lip, cracks…">{{ $wheel['notes'] ?? '' }}</textarea>
                </div>
            </div>
            @endforeach
        </div>

        <button type="button" class="btn-add-wheel mt-2" onclick="addWheel()">
            <i class="bi bi-plus-circle-fill"></i>
            Add a Wheel / Rim
        </button>
    </div>

    {{-- ── EXPECTED COMPLETION ── --}}
    <div class="sec-card">
        <h2><i class="bi bi-calendar-check-fill"></i> Expected Completion</h2>
        <label class="form-label">When should this job be done / returned to customer?</label>
        <input type="datetime-local" name="expected_completion_at"
               class="form-control"
               value="{{ old('expected_completion_at', $pickupJob->expected_completion_at?->format('Y-m-d\TH:i')) }}">
        <div class="form-hint">This shows on the shop board and dashboard so the team knows when to expect it.</div>
    </div>

    {{-- ── DRIVER NOTES ── --}}
    <div class="sec-card">
        <h2><i class="bi bi-chat-left-text-fill"></i> Your Notes</h2>
        <textarea name="driver_notes" class="form-control" rows="3"
                  placeholder="Anything the shop should know — customer's instructions, extra items, special requests…">{{ old('driver_notes', $pickupJob->driver_notes) }}</textarea>
    </div>

    {{-- ── PHOTOS ── --}}
    <div class="sec-card">
        <h2><i class="bi bi-camera-fill"></i> Photos</h2>
        <p style="font-size:.82rem;color:#777;margin-bottom:12px;">
            Take photos of the vehicle, rims, damage, and odometer.
        </p>

        @if($pickupJob->photos && count($pickupJob->photos) > 0)
        <div class="photo-grid mb-3">
            @foreach($pickupJob->photos as $ph)
            <div class="photo-thumb">
                <a href="{{ Storage::url($ph) }}" target="_blank">
                    <img src="{{ Storage::url($ph) }}" alt="photo">
                </a>
            </div>
            @endforeach
        </div>
        @endif

        <label for="photo-input">
            <div class="photo-add-tile" style="height:80px;">
                <i class="bi bi-camera-fill" style="color:var(--brand);"></i>
                <span>Tap to add photos</span>
            </div>
        </label>
        <input type="file" id="photo-input" name="photos[]" multiple accept="image/*"
               capture="environment" style="display:none;" onchange="previewPhotos(this)">

        <div id="photo-preview" class="photo-grid mt-2"></div>
    </div>

    {{-- ── SIGNATURES ── --}}
    <div class="sec-card" id="sig-section">
        <h2><i class="bi bi-pen-fill"></i> Signatures</h2>
        <p style="font-size:.82rem;color:#777;margin-bottom:14px;">
            Have the customer sign with their finger on the screen.
        </p>

        {{-- Pickup Signature --}}
        <div class="mb-4" id="pickup-sig-wrap">
            <label class="form-label" style="margin-bottom:6px;">
                Pickup Authorization
                @if($pickupJob->pickup_signature)
                    <span style="color:#28a745;font-size:.75rem;margin-left:6px;"><i class="bi bi-check-circle-fill"></i> Signed</span>
                @endif
            </label>
            @if($pickupJob->pickup_signature)
            <img src="{{ Storage::url($pickupJob->pickup_signature) }}" style="max-height:70px;border:1px solid #ddd;border-radius:8px;display:block;margin-bottom:8px;">
            @endif
            <canvas id="pickup-canvas" style="width:100%;height:110px;border:2px dashed #ddd;border-radius:10px;touch-action:none;background:#fafafa;cursor:crosshair;"></canvas>
            <div class="d-flex gap-2 mt-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSig('pickup')">Clear</button>
                <button type="button" class="btn btn-sm btn-primary" onclick="saveSig('pickup')">
                    <i class="bi bi-cloud-upload me-1"></i>Save Pickup Signature
                </button>
            </div>
            <div id="pickup-sig-status" style="font-size:.78rem;margin-top:6px;"></div>
        </div>

        {{-- Dropoff Signature --}}
        <div id="dropoff-sig-wrap">
            <label class="form-label" style="margin-bottom:6px;">
                Drop-off Acceptance
                @if($pickupJob->dropoff_signature)
                    <span style="color:#28a745;font-size:.75rem;margin-left:6px;"><i class="bi bi-check-circle-fill"></i> Signed</span>
                @endif
            </label>
            @if($pickupJob->dropoff_signature)
            <img src="{{ Storage::url($pickupJob->dropoff_signature) }}" style="max-height:70px;border:1px solid #ddd;border-radius:8px;display:block;margin-bottom:8px;">
            @endif
            <canvas id="dropoff-canvas" style="width:100%;height:110px;border:2px dashed #ddd;border-radius:10px;touch-action:none;background:#fafafa;cursor:crosshair;"></canvas>
            <div class="d-flex gap-2 mt-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSig('dropoff')">Clear</button>
                <button type="button" class="btn btn-sm btn-primary" onclick="saveSig('dropoff')">
                    <i class="bi bi-cloud-upload me-1"></i>Save Drop-off Signature
                </button>
            </div>
            <div id="dropoff-sig-status" style="font-size:.78rem;margin-top:6px;"></div>
        </div>
    </div>

    {{-- ── PAYMENT (if priced) ── --}}
    @if($pickupJob->total_amount > 0)
    <div class="sec-card" style="border-left:4px solid #28a745;">
        <h2><i class="bi bi-credit-card-fill" style="color:#28a745;"></i> Collect Payment</h2>

        @php
        $balance = max(0, $pickupJob->total_amount - $pickupJob->amount_paid);
        @endphp

        <div style="background:#f8f9fa;border-radius:10px;padding:12px;margin-bottom:14px;">
            <div style="display:flex;justify-content:space-between;font-size:.88rem;margin-bottom:4px;">
                <span style="color:#666;">Total Due</span>
                <strong>${{ number_format($pickupJob->total_amount, 2) }}</strong>
            </div>
            @if($pickupJob->amount_paid > 0)
            <div style="display:flex;justify-content:space-between;font-size:.88rem;margin-bottom:4px;">
                <span style="color:#666;">Already Paid</span>
                <span style="color:#28a745;">-${{ number_format($pickupJob->amount_paid, 2) }}</span>
            </div>
            @endif
            <div style="display:flex;justify-content:space-between;font-size:1.05rem;font-weight:800;margin-top:6px;border-top:1px solid #ddd;padding-top:6px;">
                <span>Balance</span>
                <span style="color:{{ $balance > 0 ? '#dc3545' : '#28a745' }};">${{ number_format($balance, 2) }}</span>
            </div>
        </div>

        @php $valorEnabled = \App\Models\AppSetting::bool('valor_enabled'); @endphp

        @if($balance > 0)
        <form action="{{ route('driver.record-payment', $pickupJob) }}" method="POST" id="driverPayForm">
            @csrf @method('PATCH')

            <label class="form-label">Payment Method</label>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px;" id="driverPayGrid">
                @foreach(['cash'=>'💵 Cash', 'credit_card'=>'💳 Credit Card', 'debit_card'=>'💳 Debit Card', 'check'=>'📄 Check'] as $val => $label)
                <label style="border:2px solid #e0e0e0;border-radius:10px;padding:10px;cursor:pointer;display:flex;align-items:center;gap:8px;font-size:.88rem;font-weight:600;">
                    <input type="radio" name="payment_method" value="{{ $val }}" {{ $pickupJob->payment_method == $val ? 'checked' : '' }}
                           id="pm_{{ $val }}" onchange="onDriverPayChange()"
                           style="accent-color:var(--brand);"> {{ $label }}
                </label>
                @endforeach
                @if($valorEnabled)
                <label style="border:2px solid var(--brand);border-radius:10px;padding:10px;cursor:pointer;display:flex;align-items:center;gap:8px;font-size:.88rem;font-weight:600;color:var(--brand);">
                    <input type="radio" name="payment_method" value="valor_emv" {{ $pickupJob->payment_method == 'valor_emv' ? 'checked' : '' }}
                           id="pm_valor" onchange="onDriverPayChange()"
                           style="accent-color:var(--brand);"> 💳 Valor Terminal
                </label>
                @endif
            </div>

            <div id="driverAmountSection">
                <label class="form-label">Amount Collected ($)</label>
                <input type="number" name="amount_paid" id="driverAmountInput" class="form-control" step="0.01" min="0"
                       value="{{ $pickupJob->amount_paid ?: number_format($balance, 2, '.', '') }}"
                       placeholder="0.00" style="font-size:1.3rem;text-align:center;font-weight:700;">

                <div style="margin-top:10px;">
                    <label class="form-label">Notes</label>
                    <input type="text" name="payment_notes" class="form-control"
                           value="{{ $pickupJob->payment_notes }}"
                           placeholder="Last 4 digits, check #, etc.">
                </div>

                <button type="submit" id="driverConfirmBtn" style="margin-top:14px;background:#28a745;color:white;border:none;border-radius:12px;padding:16px;font-size:1rem;font-weight:700;width:100%;">
                    <i class="bi bi-check-circle-fill me-2"></i>Confirm Payment
                </button>
            </div>

            @if($valorEnabled)
            <button type="button" id="driverChargeBtn" onclick="driverStartValor()" class="d-none"
                    style="margin-top:14px;background:var(--brand);color:white;border:none;border-radius:12px;padding:16px;font-size:1rem;font-weight:700;width:100%;">
                <i class="bi bi-credit-card me-2"></i>Charge Terminal
            </button>
            @endif
        </form>
        @else
        <div style="background:#d1e7dd;border-radius:10px;padding:14px;text-align:center;font-weight:700;color:#0a3622;">
            <i class="bi bi-check-circle-fill me-2"></i>Paid in Full
            @if($pickupJob->payment_method)
                via {{ ucwords(str_replace('_',' ',$pickupJob->payment_method)) }}
            @endif
        </div>
        @endif
    </div>
    @endif

    {{-- ── SAVE BUTTON ── --}}
    <div style="margin:4px 14px 20px;">
        <button type="submit" class="btn-save" id="save-btn">
            <i class="bi bi-save-fill"></i> Save &amp; Update Status
        </button>
    </div>

</form>

@else
{{-- ── Read-only completed view ── --}}
<div class="sec-card">
    <h2><i class="bi bi-info-circle-fill"></i> Job Summary</h2>
    <div class="info-row"><span class="lbl">Vehicle</span><span class="val">{{ $pickupJob->vehicle_description }}</span></div>
    @if($pickupJob->vehicle_color)
    <div class="info-row"><span class="lbl">Color</span><span class="val">{{ $pickupJob->vehicle_color }}</span></div>
    @endif
    @if($pickupJob->vehicle_license_plate)
    <div class="info-row"><span class="lbl">Plate</span><span class="val">{{ $pickupJob->vehicle_license_plate }}</span></div>
    @endif
    @if($pickupJob->rim_count)
    <div class="info-row"><span class="lbl">Rims</span><span class="val">{{ $pickupJob->rim_count }}× {{ $pickupJob->rim_size }}</span></div>
    @endif
    @if($pickupJob->actual_pickup_at)
    <div class="info-row"><span class="lbl">Picked Up</span><span class="val">{{ $pickupJob->actual_pickup_at->format('M j, g:i A') }}</span></div>
    @endif
    @if($pickupJob->in_shop_at)
    <div class="info-row"><span class="lbl">In Shop</span><span class="val">{{ $pickupJob->in_shop_at->format('M j, g:i A') }}</span></div>
    @endif
    @if($pickupJob->expected_completion_at)
    <div class="info-row"><span class="lbl">Due</span><span class="val">{{ $pickupJob->expected_completion_at->format('M j, g:i A') }}</span></div>
    @endif
</div>

@if($pickupJob->wheel_details && count($pickupJob->wheel_details) > 0)
<div class="sec-card">
    <h2><i class="bi bi-circle-fill"></i> Wheels</h2>
    @foreach($pickupJob->wheel_details as $i => $wheel)
    <div class="wheel-card {{ $wheel['condition'] ?? '' }}" style="margin-bottom:8px;">
        <div class="d-flex justify-content-between mb-1">
            <strong style="font-size:.88rem;">Wheel {{ $i+1 }}{{ $wheel['position'] ? ' — '.$wheel['position'] : '' }}</strong>
            <span class="badge bg-{{ ['good'=>'success','fair'=>'warning','damaged'=>'danger','severe'=>'dark'][$wheel['condition']??''] ?? 'secondary' }}">
                {{ ucfirst($wheel['condition'] ?? 'unknown') }}
            </span>
        </div>
        @if($wheel['size']) <div style="font-size:.82rem;color:#666;">Size: {{ $wheel['size'] }}</div> @endif
        @if($wheel['notes']) <div style="font-size:.8rem;color:#777;margin-top:4px;">{{ $wheel['notes'] }}</div> @endif
    </div>
    @endforeach
</div>
@endif
@endif

{{-- ── Bottom nav ── --}}
<div class="bottom-nav">
    <a href="{{ route('driver.index') }}" class="active">
        <i class="bi bi-arrow-left-circle"></i>Jobs
    </a>
    @if($pickupJob->customer_address)
    <a href="https://maps.apple.com/?q={{ urlencode($pickupJob->customer_address) }}" target="_blank">
        <i class="bi bi-geo-alt-fill"></i>Navigate
    </a>
    @endif
    <a href="tel:{{ $pickupJob->customer_phone }}">
        <i class="bi bi-telephone-fill"></i>Call
    </a>
    <a href="{{ route('pickup-jobs.show', $pickupJob) }}">
        <i class="bi bi-building"></i>Shop View
    </a>
</div>

{{-- ──────────── JavaScript ──────────── --}}
<script>
// ── Status buttons ─────────────────────────────────
function pickStatus(val, btn) {
    document.getElementById('status-val').value = val;
    document.querySelectorAll('.btn-status').forEach(b => b.classList.remove('active-status'));
    btn.classList.add('active-status');
}

// ── Condition pills ─────────────────────────────────
function setCond(pill) {
    const group = pill.closest('.cond-row');
    group.querySelectorAll('.cond-pill').forEach(p => p.classList.remove('selected'));
    pill.classList.add('selected');
    // Update hidden input in parent wheel card
    const card = pill.closest('.wheel-card');
    if (card) {
        card.querySelector('.cond-hidden').value = pill.dataset.val;
        card.className = 'wheel-card ' + pill.dataset.val;
    }
}

// ── Per-wheel builder ──────────────────────────────
let wheelCount = {{ count($pickupJob->wheel_details ?? []) }};

function addWheel() {
    const idx = wheelCount++;
    const positions = ['Front Left (Driver)', 'Front Right (Pass.)', 'Rear Left', 'Rear Right', 'Spare', 'All'];

    const html = `
    <div class="wheel-card unknown" data-index="${idx}">
        <div class="wheel-card-header">
            <div class="wheel-number"><i class="bi bi-circle" style="color:var(--brand)"></i> Wheel ${idx + 1}</div>
            <button type="button" class="btn-remove-wheel" onclick="removeWheel(this)">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="row g-2 mb-2">
            <div class="col-6">
                <label class="form-label">Position</label>
                <select name="wheels[${idx}][position]" class="form-select">
                    <option value="">— Select —</option>
                    ${positions.map(p => `<option value="${p}">${p}</option>`).join('')}
                </select>
            </div>
            <div class="col-6">
                <label class="form-label">Size</label>
                <input type="text" name="wheels[${idx}][size]"
                       class="form-control" placeholder='e.g. 18"'>
            </div>
        </div>
        <div class="mb-2">
            <label class="form-label">Condition</label>
            <input type="hidden" name="wheels[${idx}][condition]" value="unknown" class="cond-hidden">
            <div class="cond-row">
                ${['unknown','good','fair','damaged','severe'].map((v,i) =>
                    `<button type="button" class="cond-pill${v==='unknown'?' selected':''}" data-val="${v}" onclick="setCond(this)">${
                        ['Unknown','Good','Fair','Damaged','Severe'][i]
                    }</button>`
                ).join('')}
            </div>
        </div>
        <div>
            <label class="form-label">Damage / Notes</label>
            <textarea name="wheels[${idx}][notes]" class="form-control" rows="2"
                      placeholder="Curb rash, bent lip, cracks, missing hardware…"></textarea>
        </div>
    </div>`;

    document.getElementById('wheels-container').insertAdjacentHTML('beforeend', html);

    // Scroll to the new card
    const cards = document.querySelectorAll('.wheel-card');
    cards[cards.length - 1].scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function removeWheel(btn) {
    btn.closest('.wheel-card').remove();
    // Re-label remaining wheels
    document.querySelectorAll('.wheel-card').forEach((c, i) => {
        const label = c.querySelector('.wheel-number');
        label.innerHTML = `<i class="bi bi-circle" style="color:var(--brand)"></i> Wheel ${i + 1}`;
    });
}

// ── Photo preview ───────────────────────────────────
function previewPhotos(input) {
    const preview = document.getElementById('photo-preview');
    preview.innerHTML = '';
    Array.from(input.files).forEach(file => {
        const div = document.createElement('div');
        div.className = 'photo-thumb';
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        div.appendChild(img);
        preview.appendChild(div);
    });
}

// ── VIN auto-uppercase ──────────────────────────────
document.getElementById('vin-field').addEventListener('input', function () {
    this.value = this.value.toUpperCase().replace(/[^A-HJ-NPR-Z0-9]/g, '');
});

// ── VIN decode ──────────────────────────────────────
function decodeVin() {
    const vin = document.getElementById('vin-field').value.trim();
    const st  = document.getElementById('decode-status');
    if (vin.length !== 17) {
        st.innerHTML = '<span style="color:#dc3545">⚠️ VIN must be exactly 17 characters</span>';
        return;
    }
    st.innerHTML = '<span style="color:#6c757d">Looking up VIN…</span>';

    fetch('{{ route("public.decode-vin") }}', {
        method:'POST',
        headers: {
            'Content-Type':'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ vin }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.data) {
            const d = data.data;
            const year  = d.ModelYear || d.year  || '';
            const make  = d.Make      || d.make  || '';
            const model = d.Model     || d.model || '';
            if (year)  document.getElementById('v-year').value  = year;
            if (make)  document.getElementById('v-make').value  = make;
            if (model) document.getElementById('v-model').value = model;
            st.innerHTML = `<span style="color:#28a745">✅ ${[year,make,model].filter(Boolean).join(' ')} — filled in!</span>`;
        } else {
            st.innerHTML = '<span style="color:#dc3545">❌ VIN not found — please enter details manually</span>';
        }
    })
    .catch(() => { st.innerHTML = '<span style="color:#dc3545">❌ Lookup failed — check connection</span>'; });
}

document.getElementById('vin-field').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); decodeVin(); }
});

// ── VIN barcode camera ──────────────────────────────
let camStream = null, camTimer = null;

async function startCam() {
    if (!('BarcodeDetector' in window)) {
        document.getElementById('vin-field').focus();
        document.getElementById('decode-status').innerHTML =
            '<span style="color:#6c757d">Camera scan not available — type the VIN above.</span>';
        return;
    }
    try {
        camStream = await navigator.mediaDevices.getUserMedia({ video:{ facingMode:'environment' } });
        const vid = document.getElementById('cam-video');
        vid.srcObject = camStream;
        document.getElementById('cam-overlay').classList.add('open');

        const det = new BarcodeDetector({ formats:['code_39','code_128','data_matrix','pdf417'] });
        camTimer = setInterval(async () => {
            try {
                const codes = await det.detect(vid);
                for (const c of codes) {
                    const raw = c.rawValue.trim().toUpperCase().replace(/[^A-HJ-NPR-Z0-9]/g,'');
                    if (raw.length === 17) {
                        document.getElementById('vin-field').value = raw;
                        stopCam();
                        document.getElementById('decode-status').innerHTML =
                            '<span style="color:#28a745">📷 VIN scanned! Tap Lookup to decode.</span>';
                        setTimeout(decodeVin, 400);
                        return;
                    }
                }
            } catch (_) {}
        }, 350);
    } catch (e) {
        document.getElementById('decode-status').innerHTML =
            '<span style="color:#dc3545">Camera access denied — type the VIN above.</span>';
    }
}

function stopCam() {
    if (camTimer) { clearInterval(camTimer); camTimer = null; }
    if (camStream) { camStream.getTracks().forEach(t => t.stop()); camStream = null; }
    document.getElementById('cam-overlay').classList.remove('open');
}

// ── Prevent double-submit ───────────────────────────
@if(!in_array($pickupJob->status, ['completed','cancelled']))
document.getElementById('job-form').addEventListener('submit', function () {
    const btn = document.getElementById('save-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Saving…';
});
@endif

// ── Signature Pads ──────────────────────────────────
(function() {
    ['pickup', 'dropoff'].forEach(type => {
        const canvas = document.getElementById(type + '-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let drawing = false;

        function resize() {
            const rect = canvas.getBoundingClientRect();
            canvas.width  = rect.width;
            canvas.height = rect.height;
        }
        resize();
        window.addEventListener('resize', resize);

        function getPos(e) {
            const r = canvas.getBoundingClientRect();
            if (e.touches) {
                return { x: e.touches[0].clientX - r.left, y: e.touches[0].clientY - r.top };
            }
            return { x: e.clientX - r.left, y: e.clientY - r.top };
        }

        function start(e) { e.preventDefault(); drawing = true; const p = getPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); }
        function draw(e)  { e.preventDefault(); if (!drawing) return; const p = getPos(e); ctx.lineWidth = 2.5; ctx.lineCap = 'round'; ctx.strokeStyle = '#1a1a1a'; ctx.lineTo(p.x, p.y); ctx.stroke(); }
        function end()    { drawing = false; }

        canvas.addEventListener('mousedown', start);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', end);
        canvas.addEventListener('touchstart', start, { passive: false });
        canvas.addEventListener('touchmove', draw, { passive: false });
        canvas.addEventListener('touchend', end);
    });
})();

function clearSig(type) {
    const canvas = document.getElementById(type + '-canvas');
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);
}

function saveSig(type) {
    const canvas = document.getElementById(type + '-canvas');
    const dataUrl = canvas.toDataURL('image/png');
    const statusEl = document.getElementById(type + '-sig-status');
    statusEl.innerHTML = '<span style="color:#6c757d">Saving…</span>';

    fetch('{{ route("driver.save-signature", $pickupJob) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ type: type, signature: dataUrl }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            statusEl.innerHTML = '<span style="color:#28a745"><i class="bi bi-check-circle-fill"></i> Signature saved!</span>';
        } else {
            statusEl.innerHTML = '<span style="color:#dc3545">Save failed — try again.</span>';
        }
    })
    .catch(() => { statusEl.innerHTML = '<span style="color:#dc3545">Connection error.</span>'; });
}

// ── Valor EMV driver flow ────────────────────────────────────────────────
@if(\App\Models\AppSetting::bool('valor_enabled'))
function onDriverPayChange() {
    const isValor = document.getElementById('pm_valor')?.checked;
    document.getElementById('driverAmountSection').style.display = isValor ? 'none' : '';
    document.getElementById('driverConfirmBtn').style.display = isValor ? 'none' : '';
    document.getElementById('driverChargeBtn').classList.toggle('d-none', !isValor);
}

let driverPollInterval = null;
let driverReqTxnId = null;
let driverEpi = null;

function driverStartValor() {
    const amount = parseFloat(document.getElementById('driverAmountInput')?.value || '{{ number_format($balance, 2, ".", "") }}');
    if (!amount || amount <= 0) { alert('Invalid amount.'); return; }

    fetch('{{ route("payment.valor.initiate") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ pickup_job_id: {{ $pickupJob->id }}, amount })
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) { alert('Error: ' + data.message); return; }
        driverReqTxnId = data.req_txn_id;
        driverEpi = data.epi;

        document.getElementById('driverValorAmount').textContent = '$' + amount.toFixed(2);
        document.getElementById('driverValorEpi').textContent = driverEpi;
        document.getElementById('driverValorStatus').textContent = 'Waiting for card…';
        document.getElementById('driverValorStatus').style.color = '#666';
        new bootstrap.Modal(document.getElementById('driverValorModal')).show();
        driverStartPoll(amount);
    })
    .catch(() => alert('Failed to connect to payment service.'));
}

function driverStartPoll(amount) {
    let elapsed = 0;
    driverPollInterval = setInterval(() => {
        elapsed += 3;
        if (elapsed > 90) {
            driverStopPoll();
            document.getElementById('driverValorStatus').textContent = 'Timed out. Please try again.';
            document.getElementById('driverValorStatus').style.color = '#dc3545';
            return;
        }
        fetch('{{ route("payment.valor.status") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ req_txn_id: driverReqTxnId, epi: driverEpi, pickup_job_id: {{ $pickupJob->id }}, amount })
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'approved') {
                driverStopPoll();
                bootstrap.Modal.getInstance(document.getElementById('driverValorModal'))?.hide();
                const card = data.masked_pan || ('**** ' + (data.card_last4 || '????'));
                alert('Payment approved!\nCard: ' + card + (data.auth_code ? '\nAuth: ' + data.auth_code : ''));
                location.reload();
            } else if (!data.success) {
                driverStopPoll();
                document.getElementById('driverValorStatus').textContent = data.message || 'Payment declined.';
                document.getElementById('driverValorStatus').style.color = '#dc3545';
            }
        })
        .catch(() => {});
    }, 3000);
}

function driverStopPoll() {
    if (driverPollInterval) { clearInterval(driverPollInterval); driverPollInterval = null; }
}

function driverCancelValor() {
    driverStopPoll();
    if (!driverReqTxnId) return;
    fetch('{{ route("payment.valor.cancel") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ req_txn_id: driverReqTxnId, epi: driverEpi })
    }).finally(() => {
        bootstrap.Modal.getInstance(document.getElementById('driverValorModal'))?.hide();
    });
}

document.getElementById('driverValorModal')?.addEventListener('hidden.bs.modal', driverStopPoll);
@endif
</script>

{{-- Valor modal for driver --}}
@if(\App\Models\AppSetting::bool('valor_enabled'))
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="modal fade" id="driverValorModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-credit-card me-2"></i>Waiting for Payment</h5>
            </div>
            <div class="modal-body text-center py-4">
                <div style="font-size:3rem;margin-bottom:.8rem;">💳</div>
                <p class="mb-1 fw-semibold">Tap, swipe, or insert card on terminal</p>
                <p class="text-muted small mb-3">Amount: <strong id="driverValorAmount"></strong> &nbsp;|&nbsp; EPI: <span id="driverValorEpi" style="font-family:monospace;"></span></p>
                <div class="progress mb-3" style="height:8px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" style="width:100%;background:var(--brand);"></div>
                </div>
                <p id="driverValorStatus" class="text-muted small mb-0">Waiting…</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-danger" onclick="driverCancelValor()">
                    <i class="bi bi-x-circle me-1"></i>Cancel Transaction
                </button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endif

</body>
</html>
