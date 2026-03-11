<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Check In - Russell Tire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root { --brand:#FF4C1C; --brand-dark:#CC3D16; --dark:#1A1A1A; }
        * { box-sizing:border-box; }

        body {
            background:#f0f2f5;
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
            min-height:100vh;
        }

        /* ── Header ── */
        .ci-header {
            background:var(--dark);
            color:white;
            padding:16px 20px;
            text-align:center;
        }
        .ci-header .brand-name { color:var(--brand); font-weight:800; font-size:1.5rem; }
        .ci-header .sub        { font-size:.82rem; color:#aaa; margin-top:2px; }

        /* ── Progress ── */
        .ci-progress { background:white; padding:14px 20px 0; border-bottom:1px solid #e9ecef; }
        .step-dots   { display:flex; justify-content:center; align-items:center; gap:0; margin-bottom:10px; }
        .step-dot {
            width:32px; height:32px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            font-size:.8rem; font-weight:700;
            background:#dee2e6; color:#6c757d;
            transition:all .3s; position:relative; z-index:1;
        }
        .step-dot.active { background:var(--brand); color:white; box-shadow:0 0 0 4px rgba(255,76,28,.2); }
        .step-dot.done   { background:#28a745; color:white; }
        .step-line       { flex:1; height:3px; background:#dee2e6; max-width:60px; transition:background .3s; }
        .step-line.done  { background:#28a745; }
        .step-labels     { display:flex; justify-content:space-between; padding:0 4px; margin-bottom:8px; }
        .step-label      { font-size:.68rem; color:#aaa; text-align:center; flex:1; transition:color .3s; }
        .step-label.active { color:var(--brand); font-weight:600; }
        .step-label.done   { color:#28a745; }

        /* ── Card ── */
        .ci-card {
            background:white; border-radius:16px;
            box-shadow:0 4px 20px rgba(0,0,0,.08);
            margin:20px 16px; padding:28px 24px;
        }
        .ci-card h2        { font-size:1.35rem; font-weight:700; color:var(--dark); margin-bottom:6px; }
        .ci-card .step-desc{ font-size:.9rem; color:#6c757d; margin-bottom:24px; }

        /* ── Form ── */
        .form-label { font-weight:600; font-size:.9rem; color:#333; margin-bottom:6px; }
        .form-control, .form-select {
            font-size:1rem; padding:14px 16px;
            border-radius:10px; border:1.5px solid #dee2e6;
            transition:border-color .2s, box-shadow .2s;
            -webkit-appearance:none;
        }
        .form-control:focus, .form-select:focus {
            border-color:var(--brand); box-shadow:0 0 0 3px rgba(255,76,28,.18); outline:none;
        }
        .form-control.is-invalid { border-color:#dc3545; }

        /* ── VIN row ── */
        .vin-row { display:flex; gap:8px; align-items:stretch; }
        .vin-row .form-control { flex:1; }
        .btn-vin-scan {
            border:1.5px solid #dee2e6; border-radius:10px;
            padding:0 14px; background:white;
            font-size:1.4rem; color:#555; cursor:pointer;
            display:flex; align-items:center; gap:6px;
            white-space:nowrap; transition:border-color .2s, color .2s;
        }
        .btn-vin-scan:hover { border-color:var(--brand); color:var(--brand); }
        .btn-vin-decode {
            border:none; border-radius:10px; padding:0 16px;
            background:var(--brand); color:white; font-weight:700;
            font-size:.85rem; cursor:pointer; white-space:nowrap;
            transition:background .2s;
        }
        .btn-vin-decode:hover { background:var(--brand-dark); }
        .btn-vin-decode:disabled { opacity:.6; cursor:default; }
        .vin-status { font-size:.82rem; margin-top:6px; min-height:20px; }

        /* ── Service categories ── */
        .service-category { margin-bottom:20px; }
        .cat-label {
            font-size:.72rem; text-transform:uppercase; letter-spacing:.6px;
            font-weight:700; color:#999; margin-bottom:10px;
        }
        .service-tiles { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .service-tile {
            border:2px solid #dee2e6; border-radius:12px;
            padding:14px 8px; text-align:center;
            cursor:pointer; transition:all .2s;
            background:white; user-select:none;
        }
        .service-tile:hover   { border-color:var(--brand); background:#fff5f3; }
        .service-tile.selected{
            border-color:var(--brand); background:#fff0eb;
            box-shadow:0 0 0 2px rgba(255,76,28,.25);
        }
        .tile-icon  { font-size:1.8rem; display:block; margin-bottom:5px; }
        .tile-label { font-size:.78rem; font-weight:600; color:#333; line-height:1.2; }
        .service-tile.selected .tile-label { color:var(--brand); }

        /* Tire sub-options */
        .tire-detail-box {
            background:#fff8f6; border:1.5px solid #ffd0c0; border-radius:12px;
            padding:16px; margin-top:12px; display:none;
        }
        .tire-detail-box.visible { display:block; }
        .tire-detail-box .sub-label { font-size:.78rem; font-weight:700; color:#555; margin-bottom:8px; }
        .tire-opts { display:flex; flex-wrap:wrap; gap:8px; }
        .tire-opt {
            border:1.5px solid #dee2e6; border-radius:20px; padding:7px 14px;
            font-size:.82rem; font-weight:600; cursor:pointer; background:white;
            transition:all .2s;
        }
        .tire-opt:hover   { border-color:var(--brand); color:var(--brand); }
        .tire-opt.selected{ background:var(--brand); color:white; border-color:var(--brand); }

        /* ── Buttons ── */
        .btn-brand {
            background:var(--brand); color:white; border:none; border-radius:12px;
            padding:16px; font-size:1.05rem; font-weight:700; width:100%;
            transition:background .2s, transform .1s; cursor:pointer;
        }
        .btn-brand:hover  { background:var(--brand-dark); color:white; }
        .btn-brand:active { transform:scale(.98); }
        .btn-back {
            background:transparent; color:#6c757d; border:none;
            border-radius:12px; padding:14px; font-size:.95rem;
            width:100%; cursor:pointer; margin-top:10px;
        }
        .btn-back:hover { color:#333; }

        /* ── Step panels ── */
        .step-panel { display:none; }
        .step-panel.active { display:block; }

        /* ── Error box ── */
        .error-box {
            background:#fff5f5; border:1.5px solid #dc3545;
            border-radius:10px; padding:12px 16px; margin-bottom:18px;
            font-size:.88rem; color:#dc3545;
        }
        .error-box ul { margin:6px 0 0; padding-left:18px; }

        /* Camera overlay */
        #camera-overlay {
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,.9); z-index:9999;
            flex-direction:column; align-items:center; justify-content:center;
        }
        #camera-overlay.open { display:flex; }
        #camera-video { width:100%; max-width:400px; border-radius:12px; }
        .camera-hint { color:white; font-size:.85rem; margin-top:12px; text-align:center; }
        .btn-cancel-camera {
            margin-top:20px; padding:12px 28px; border:2px solid white;
            background:transparent; color:white; border-radius:10px;
            font-size:1rem; cursor:pointer;
        }
        .scan-line {
            position:absolute; left:0; right:0; height:2px;
            background:var(--brand); animation:scanAnim 2s linear infinite;
        }
        @keyframes scanAnim { 0%{top:20%} 100%{top:80%} }

        @media (min-width:480px) {
            .ci-card { margin:24px auto; max-width:500px; }
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="ci-header">
    <div class="brand-name">Russell Tire</div>
    <div class="sub">Walk-In Check-In</div>
</div>

<!-- Progress -->
<div class="ci-progress">
    <div class="step-dots">
        <div class="step-dot active" id="dot-1">1</div>
        <div class="step-line" id="line-1"></div>
        <div class="step-dot" id="dot-2">2</div>
        <div class="step-line" id="line-2"></div>
        <div class="step-dot" id="dot-3">3</div>
        <div class="step-line" id="line-3"></div>
        <div class="step-dot" id="dot-4">4</div>
    </div>
    <div class="step-labels">
        <span class="step-label active" id="label-1">You</span>
        <span class="step-label" id="label-2">Vehicle</span>
        <span class="step-label" id="label-3">Service</span>
        <span class="step-label" id="label-4">Confirm</span>
    </div>
</div>

<!-- Camera scanner overlay -->
<div id="camera-overlay">
    <div style="position:relative;width:100%;max-width:400px;">
        <video id="camera-video" autoplay muted playsinline></video>
        <div class="scan-line"></div>
    </div>
    <p class="camera-hint">Point at the VIN barcode on your dashboard or door jamb</p>
    <button type="button" class="btn-cancel-camera" onclick="stopCamera()">Cancel</button>
</div>

<form id="checkin-form" action="{{ route('self-checkin.store') }}" method="POST" novalidate>
    @csrf

    @if ($errors->any())
    <div class="ci-card" id="server-errors">
        <div class="error-box">
            <strong>Please fix the following:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    </div>
    @endif

    {{-- ═══ STEP 1: Your Info ═══ --}}
    <div class="ci-card step-panel {{ $errors->any() ? '' : 'active' }}" id="step-1">
        <h2><i class="bi bi-person-circle" style="color:var(--brand)"></i> Your Info</h2>
        <p class="step-desc">Tell us who you are so we can get you started.</p>

        <div class="mb-3">
            <label class="form-label" for="name">Full Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror"
                   id="name" name="name" value="{{ old('name') }}"
                   placeholder="Jane Smith" autocomplete="name" inputmode="text">
        </div>

        <div class="mb-3">
            <label class="form-label" for="phone">Phone Number <span class="text-danger">*</span></label>
            <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                   id="phone" name="phone" value="{{ old('phone') }}"
                   placeholder="(555) 000-0000" autocomplete="tel" inputmode="tel">
        </div>

        <div class="mb-4">
            <label class="form-label" for="email">
                Email <span class="text-muted" style="font-weight:400">(optional — for receipt)</span>
            </label>
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email') }}"
                   placeholder="jane@email.com" autocomplete="email" inputmode="email">
        </div>

        <button type="button" class="btn-brand" onclick="goToStep(2)">
            Next: Vehicle Info <i class="bi bi-arrow-right"></i>
        </button>
    </div>

    {{-- ═══ STEP 2: Vehicle + VIN Scan ═══ --}}
    <div class="ci-card step-panel" id="step-2">
        <h2><i class="bi bi-car-front" style="color:var(--brand)"></i> Your Vehicle</h2>
        <p class="step-desc">Scan your VIN or enter your vehicle details manually.</p>

        {{-- VIN Scan Row --}}
        <div class="mb-4">
            <label class="form-label" for="vin_input">
                VIN <span class="text-muted" style="font-weight:400">(optional — auto-fills details)</span>
            </label>
            <div class="vin-row">
                <input type="text" class="form-control" id="vin_input"
                       placeholder="e.g. 1HGCM82633A123456"
                       maxlength="17" inputmode="text"
                       style="text-transform:uppercase; letter-spacing:1px;">
                <button type="button" class="btn-vin-scan" id="btn-camera" onclick="startCamera()" title="Scan VIN barcode">
                    <i class="bi bi-qr-code-scan"></i>
                </button>
                <button type="button" class="btn-vin-decode" id="btn-decode" onclick="decodeVin()">
                    Lookup
                </button>
            </div>
            <div class="vin-status" id="vin-status"></div>
        </div>

        <div style="text-align:center; color:#ccc; font-size:.8rem; margin:-8px 0 16px;">
            — or enter manually —
        </div>

        <div class="mb-3">
            <label class="form-label" for="vehicle_year">Year</label>
            <input type="number" class="form-control @error('vehicle_year') is-invalid @enderror"
                   id="vehicle_year" name="vehicle_year" value="{{ old('vehicle_year') }}"
                   placeholder="e.g. 2019" inputmode="numeric" min="1900" max="{{ date('Y') + 1 }}">
        </div>

        <div class="mb-3">
            <label class="form-label" for="vehicle_make">Make</label>
            <input type="text" class="form-control @error('vehicle_make') is-invalid @enderror"
                   id="vehicle_make" name="vehicle_make" value="{{ old('vehicle_make') }}"
                   placeholder="e.g. Toyota" inputmode="text" list="makes-list">
            <datalist id="makes-list">
                <option>Acura</option><option>Audi</option><option>BMW</option>
                <option>Buick</option><option>Cadillac</option><option>Chevrolet</option>
                <option>Chrysler</option><option>Dodge</option><option>Ford</option>
                <option>GMC</option><option>Honda</option><option>Hyundai</option>
                <option>Infiniti</option><option>Jeep</option><option>Kia</option>
                <option>Lexus</option><option>Lincoln</option><option>Mazda</option>
                <option>Mercedes-Benz</option><option>Mitsubishi</option><option>Nissan</option>
                <option>Ram</option><option>Subaru</option><option>Tesla</option>
                <option>Toyota</option><option>Volkswagen</option><option>Volvo</option>
            </datalist>
        </div>

        <div class="mb-4">
            <label class="form-label" for="vehicle_model">Model</label>
            <input type="text" class="form-control @error('vehicle_model') is-invalid @enderror"
                   id="vehicle_model" name="vehicle_model" value="{{ old('vehicle_model') }}"
                   placeholder="e.g. Camry" inputmode="text">
        </div>

        <button type="button" class="btn-brand" onclick="goToStep(3)">
            Next: Service Needed <i class="bi bi-arrow-right"></i>
        </button>
        <button type="button" class="btn-back" onclick="goToStep(1)">
            <i class="bi bi-arrow-left"></i> Back
        </button>
    </div>

    {{-- ═══ STEP 3: Service Type ═══ --}}
    <div class="ci-card step-panel" id="step-3">
        <h2><i class="bi bi-tools" style="color:var(--brand)"></i> Service Needed</h2>
        <p class="step-desc">What can we help you with today?</p>

        <input type="hidden" name="service_type" id="service_type_input" value="{{ old('service_type') }}">

        {{-- TIRES & WHEELS --}}
        <div class="service-category">
            <div class="cat-label"><i class="bi bi-circle"></i> Tires &amp; Wheels</div>
            <div class="service-tiles">
                <div class="service-tile {{ str_starts_with(old('service_type',''), 'Tire Install') ? 'selected' : '' }}"
                     onclick="selectService('Tire Install', this, true)">
                    <span class="tile-icon">🔧</span>
                    <span class="tile-label">Tire Install / Mount &amp; Balance</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Tire Rotation & Balance' ? 'selected' : '' }}"
                     onclick="selectService('Tire Rotation & Balance', this)">
                    <span class="tile-icon">🔄</span>
                    <span class="tile-label">Rotation &amp; Balance</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Flat Repair' ? 'selected' : '' }}"
                     onclick="selectService('Flat Repair', this)">
                    <span class="tile-icon">🩹</span>
                    <span class="tile-label">Flat Repair / Plug &amp; Patch</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Wheel Alignment' ? 'selected' : '' }}"
                     onclick="selectService('Wheel Alignment', this)">
                    <span class="tile-icon">📐</span>
                    <span class="tile-label">Wheel Alignment</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'TPMS Service' ? 'selected' : '' }}"
                     onclick="selectService('TPMS Service', this)">
                    <span class="tile-icon">📡</span>
                    <span class="tile-label">TPMS / Tire Pressure Sensor</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Tire Inspection' ? 'selected' : '' }}"
                     onclick="selectService('Tire Inspection', this)">
                    <span class="tile-icon">🔍</span>
                    <span class="tile-label">Tire Inspection</span>
                </div>
            </div>
        </div>

        {{-- RIM / WHEEL --}}
        <div class="service-category">
            <div class="cat-label"><i class="bi bi-stars"></i> Rim &amp; Wheel Services</div>
            <div class="service-tiles">
                <div class="service-tile {{ old('service_type') === 'Rim Repair' ? 'selected' : '' }}"
                     onclick="selectService('Rim Repair', this)">
                    <span class="tile-icon">🛠️</span>
                    <span class="tile-label">Rim Repair (Curb Rash / Bent)</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Rim Remanufacturing' ? 'selected' : '' }}"
                     onclick="selectService('Rim Remanufacturing', this)">
                    <span class="tile-icon">✨</span>
                    <span class="tile-label">Rim Remanufacturing / Full Restore</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Powder Coat / Refinish' ? 'selected' : '' }}"
                     onclick="selectService('Powder Coat / Refinish', this)">
                    <span class="tile-icon">🎨</span>
                    <span class="tile-label">Powder Coat / Refinish</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Custom Wheels' ? 'selected' : '' }}"
                     onclick="selectService('Custom Wheels', this)">
                    <span class="tile-icon">💎</span>
                    <span class="tile-label">Custom Wheels / Upgrade</span>
                </div>
            </div>
        </div>

        {{-- GENERAL AUTO --}}
        <div class="service-category">
            <div class="cat-label"><i class="bi bi-wrench"></i> General Auto</div>
            <div class="service-tiles">
                <div class="service-tile {{ old('service_type') === 'Oil Change' ? 'selected' : '' }}"
                     onclick="selectService('Oil Change', this)">
                    <span class="tile-icon">🛢️</span>
                    <span class="tile-label">Oil Change</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Brakes' ? 'selected' : '' }}"
                     onclick="selectService('Brakes', this)">
                    <span class="tile-icon">🛑</span>
                    <span class="tile-label">Brakes</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Battery' ? 'selected' : '' }}"
                     onclick="selectService('Battery', this)">
                    <span class="tile-icon">🔋</span>
                    <span class="tile-label">Battery</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Engine / Check Engine' ? 'selected' : '' }}"
                     onclick="selectService('Engine / Check Engine', this)">
                    <span class="tile-icon">⚙️</span>
                    <span class="tile-label">Engine / Check Engine</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'AC / Heating' ? 'selected' : '' }}"
                     onclick="selectService('AC / Heating', this)">
                    <span class="tile-icon">🌡️</span>
                    <span class="tile-label">AC / Heating</span>
                </div>
                <div class="service-tile {{ old('service_type') === 'Other' ? 'selected' : '' }}"
                     onclick="selectService('Other', this)">
                    <span class="tile-icon">❓</span>
                    <span class="tile-label">Other / Not Sure</span>
                </div>
            </div>
        </div>

        {{-- Tire detail sub-options (shown when Tire Install selected) --}}
        <div class="tire-detail-box" id="tire-detail-box">
            <div class="sub-label">Which tires? (select all that apply)</div>
            <div class="tire-opts" id="tire-opts">
                <button type="button" class="tire-opt" data-val="All 4">All 4</button>
                <button type="button" class="tire-opt" data-val="Front 2">Front 2</button>
                <button type="button" class="tire-opt" data-val="Rear 2">Rear 2</button>
                <button type="button" class="tire-opt" data-val="1 Tire">1 Tire</button>
                <button type="button" class="tire-opt" data-val="Staggered">Staggered Set</button>
            </div>
            <div class="sub-label mt-3">Customer supplying tires?</div>
            <div class="tire-opts">
                <button type="button" class="tire-opt" id="supply-yes" data-val="customer-tires"
                        onclick="toggleSupply(this)">Yes – I have my own</button>
                <button type="button" class="tire-opt" id="supply-no" data-val="shop-tires"
                        onclick="toggleSupply(this)">No – Need tires from shop</button>
            </div>
        </div>

        @error('service_type')
        <div class="error-box mt-2">Please choose a service type above.</div>
        @enderror

        <div class="mb-4 mt-3">
            <label class="form-label" for="customer_notes">
                Anything else? <span class="text-muted" style="font-weight:400">(optional)</span>
            </label>
            <textarea class="form-control" id="customer_notes" name="customer_notes"
                      rows="3" placeholder="Describe sounds, warning lights, damage, or specific concerns…"
                      style="resize:none">{{ old('customer_notes') }}</textarea>
        </div>

        <button type="button" class="btn-brand" onclick="goToStep(4)">
            Review &amp; Check In <i class="bi bi-arrow-right"></i>
        </button>
        <button type="button" class="btn-back" onclick="goToStep(2)">
            <i class="bi bi-arrow-left"></i> Back
        </button>
    </div>

    {{-- ═══ STEP 4: Review & Submit ═══ --}}
    <div class="ci-card step-panel" id="step-4">
        <h2><i class="bi bi-clipboard-check" style="color:var(--brand)"></i> Ready to Check In</h2>
        <p class="step-desc">Confirm everything looks right, then tap the button below.</p>

        <div style="background:#f8f9fa;border-radius:12px;padding:18px;margin-bottom:24px;">
            <div class="mb-3">
                <div style="font-size:.72rem;text-transform:uppercase;color:#999;font-weight:700;letter-spacing:.5px;">You</div>
                <div id="summary-name" style="font-size:1.1rem;font-weight:600;color:#1a1a1a;"></div>
                <div id="summary-phone" style="color:#555;font-size:.9rem;"></div>
                <div id="summary-email" style="color:#555;font-size:.9rem;"></div>
            </div>
            <div class="mb-3">
                <div style="font-size:.72rem;text-transform:uppercase;color:#999;font-weight:700;letter-spacing:.5px;">Vehicle</div>
                <div id="summary-vehicle" style="font-size:1rem;font-weight:600;color:#1a1a1a;"></div>
                <div id="summary-vin" style="font-size:.82rem;color:#777;"></div>
            </div>
            <div>
                <div style="font-size:.72rem;text-transform:uppercase;color:#999;font-weight:700;letter-spacing:.5px;">Service</div>
                <div id="summary-service" style="font-size:1rem;font-weight:600;color:var(--brand);"></div>
                <div id="summary-notes" style="color:#555;font-size:.88rem;margin-top:3px;"></div>
            </div>
        </div>

        <button type="submit" class="btn-brand" id="submit-btn">
            <i class="bi bi-check-circle"></i> Check Me In!
        </button>
        <button type="button" class="btn-back" onclick="goToStep(3)">
            <i class="bi bi-arrow-left"></i> Go Back &amp; Edit
        </button>
    </div>

</form>

<div class="text-center py-3" style="font-size:.78rem;color:#aaa;">
    A team member will be with you shortly after check-in.
</div>

{{-- ───────── JavaScript ───────── --}}
<script>
let currentStep = 1;
let tireQty = null;
let customerSupply = null;

@if($errors->any())
currentStep = 1;
document.getElementById('step-1').classList.add('active');
@endif

// ── Step navigation ──
function goToStep(step) {
    if (step > currentStep && !validateStep(currentStep)) return;
    document.getElementById('step-' + currentStep).classList.remove('active');
    document.getElementById('step-' + step).classList.add('active');
    currentStep = step;
    updateProgress(step);
    if (step === 4) buildSummary();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function validateStep(step) {
    if (step === 1) {
        const name  = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        if (!name)  { shake('name');  return false; }
        if (!phone) { shake('phone'); return false; }
    }
    if (step === 3) {
        const svc = document.getElementById('service_type_input').value;
        if (!svc) {
            document.querySelectorAll('.service-tile')[0].scrollIntoView({ behavior: 'smooth' });
            document.querySelectorAll('.service-tile').forEach(t => {
                t.style.animation = 'none';
                setTimeout(() => t.style.animation = '', 10);
            });
            return false;
        }
    }
    return true;
}

function shake(id) {
    const el = document.getElementById(id);
    el.classList.add('is-invalid');
    el.focus();
    setTimeout(() => el.classList.remove('is-invalid'), 1500);
}

// ── Progress indicator ──
function updateProgress(step) {
    for (let i = 1; i <= 4; i++) {
        const dot   = document.getElementById('dot-' + i);
        const label = document.getElementById('label-' + i);
        dot.classList.remove('active','done');
        label.classList.remove('active','done');
        if (i < step) {
            dot.classList.add('done');
            dot.innerHTML = '<i class="bi bi-check"></i>';
            label.classList.add('done');
        } else if (i === step) {
            dot.classList.add('active');
            dot.innerHTML = i;
            label.classList.add('active');
        } else {
            dot.innerHTML = i;
        }
    }
    for (let i = 1; i <= 3; i++) {
        const line = document.getElementById('line-' + i);
        if (i < step) line.classList.add('done');
        else          line.classList.remove('done');
    }
}

// ── Service tile selection ──
function selectService(value, el, isTireInstall) {
    document.querySelectorAll('.service-tile').forEach(t => t.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('service_type_input').value = value;

    const tireBox = document.getElementById('tire-detail-box');
    if (isTireInstall) {
        tireBox.classList.add('visible');
    } else {
        tireBox.classList.remove('visible');
        tireQty = null;
        customerSupply = null;
    }
}

// ── Tire sub-options ──
document.querySelectorAll('#tire-opts .tire-opt').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('#tire-opts .tire-opt').forEach(b => b.classList.remove('selected'));
        this.classList.add('selected');
        tireQty = this.dataset.val;
        updateServiceType();
    });
});

function toggleSupply(btn) {
    document.getElementById('supply-yes').classList.remove('selected');
    document.getElementById('supply-no').classList.remove('selected');
    btn.classList.add('selected');
    customerSupply = btn.dataset.val;
    updateServiceType();
}

function updateServiceType() {
    let parts = ['Tire Install'];
    if (tireQty) parts.push(tireQty);
    if (customerSupply === 'customer-tires') parts.push('Customer Tires');
    if (customerSupply === 'shop-tires') parts.push('Shop Tires');
    document.getElementById('service_type_input').value = parts.join(' – ');
}

// ── Restore old service selection on page re-load (server validation error) ──
@if(old('service_type'))
(function() {
    const oldSvc = '{{ old("service_type") }}';
    if (oldSvc.startsWith('Tire Install')) {
        document.getElementById('tire-detail-box').classList.add('visible');
    }
})();
@endif

// ── Summary ──
function buildSummary() {
    document.getElementById('summary-name').textContent    = document.getElementById('name').value.trim() || '—';
    document.getElementById('summary-phone').textContent   = document.getElementById('phone').value.trim();
    document.getElementById('summary-email').textContent   = document.getElementById('email').value.trim();
    const year  = document.getElementById('vehicle_year').value.trim();
    const make  = document.getElementById('vehicle_make').value.trim();
    const model = document.getElementById('vehicle_model').value.trim();
    document.getElementById('summary-vehicle').textContent = [year, make, model].filter(Boolean).join(' ') || 'Not specified';
    const vin = document.getElementById('vin_input').value.trim();
    document.getElementById('summary-vin').textContent = vin ? 'VIN: ' + vin : '';
    document.getElementById('summary-service').textContent = document.getElementById('service_type_input').value || '—';
    document.getElementById('summary-notes').textContent   = document.getElementById('customer_notes').value.trim();
}

// ── Phone formatting ──
document.getElementById('phone').addEventListener('input', function () {
    let v = this.value.replace(/\D/g, '').slice(0, 10);
    if (v.length >= 7)      v = '(' + v.slice(0,3) + ') ' + v.slice(3,6) + '-' + v.slice(6);
    else if (v.length >= 4) v = '(' + v.slice(0,3) + ') ' + v.slice(3);
    this.value = v;
});

// ── VIN field uppercase ──
document.getElementById('vin_input').addEventListener('input', function () {
    this.value = this.value.toUpperCase().replace(/[^A-HJ-NPR-Z0-9]/g, '');
});

// ── VIN decode via API ──
function decodeVin() {
    const vin = document.getElementById('vin_input').value.trim();
    const status = document.getElementById('vin-status');
    const btn = document.getElementById('btn-decode');

    if (vin.length !== 17) {
        status.innerHTML = '<span style="color:#dc3545"><i class="bi bi-exclamation-circle"></i> VIN must be 17 characters</span>';
        return;
    }

    btn.disabled = true;
    btn.textContent = '…';
    status.innerHTML = '<span style="color:#6c757d"><i class="bi bi-hourglass-split"></i> Looking up VIN…</span>';

    fetch('{{ route("public.decode-vin") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ vin: vin }),
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.textContent = 'Lookup';

        if (data.success && data.data) {
            const d = data.data;
            const year  = d.ModelYear  || d.year  || '';
            const make  = d.Make       || d.make  || '';
            const model = d.Model      || d.model || '';

            if (year)  document.getElementById('vehicle_year').value  = year;
            if (make)  document.getElementById('vehicle_make').value  = make;
            if (model) document.getElementById('vehicle_model').value = model;

            status.innerHTML = '<span style="color:#28a745"><i class="bi bi-check-circle-fill"></i> '
                + [year, make, model].filter(Boolean).join(' ') + ' — details filled in!</span>';
        } else {
            status.innerHTML = '<span style="color:#dc3545"><i class="bi bi-x-circle"></i> VIN not found. Please enter details manually.</span>';
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.textContent = 'Lookup';
        status.innerHTML = '<span style="color:#dc3545"><i class="bi bi-x-circle"></i> Lookup failed — please enter manually.</span>';
    });
}

// Also decode when Enter pressed in VIN field
document.getElementById('vin_input').addEventListener('keydown', function (e) {
    if (e.key === 'Enter') { e.preventDefault(); decodeVin(); }
});

// ── Camera / BarcodeDetector for VIN scanning ──
let cameraStream = null;
let barcodeInterval = null;

async function startCamera() {
    if (!('BarcodeDetector' in window)) {
        // Fallback: just focus the VIN input
        document.getElementById('vin_input').focus();
        document.getElementById('vin-status').innerHTML =
            '<span style="color:#6c757d"><i class="bi bi-info-circle"></i> Camera scan not available on this device — please type your VIN above.</span>';
        return;
    }

    try {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'environment', width: { ideal: 1280 }, height: { ideal: 720 } }
        });
        cameraStream = stream;
        const video = document.getElementById('camera-video');
        video.srcObject = stream;
        document.getElementById('camera-overlay').classList.add('open');

        const detector = new BarcodeDetector({ formats: ['code_39', 'code_128', 'data_matrix', 'pdf417', 'qr_code'] });

        barcodeInterval = setInterval(async () => {
            try {
                const codes = await detector.detect(video);
                for (const code of codes) {
                    const raw = code.rawValue.trim().toUpperCase().replace(/[^A-HJ-NPR-Z0-9]/g, '');
                    if (raw.length === 17) {
                        document.getElementById('vin_input').value = raw;
                        stopCamera();
                        document.getElementById('vin-status').innerHTML =
                            '<span style="color:#28a745"><i class="bi bi-camera-fill"></i> VIN scanned! Tap Lookup to decode.</span>';
                        // Auto-decode
                        setTimeout(decodeVin, 300);
                        return;
                    }
                }
            } catch (_) { /* keep scanning */ }
        }, 300);

    } catch (err) {
        document.getElementById('vin-status').innerHTML =
            '<span style="color:#dc3545"><i class="bi bi-x-circle"></i> Camera access denied — please type your VIN.</span>';
    }
}

function stopCamera() {
    if (barcodeInterval) { clearInterval(barcodeInterval); barcodeInterval = null; }
    if (cameraStream)    { cameraStream.getTracks().forEach(t => t.stop()); cameraStream = null; }
    document.getElementById('camera-overlay').classList.remove('open');
}

// ── Prevent double-submit ──
document.getElementById('checkin-form').addEventListener('submit', function () {
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Checking in…';
});
</script>

<style>
@keyframes shake {
    0%,100% { transform:translateX(0); }
    25%      { transform:translateX(-6px); }
    75%      { transform:translateX(6px); }
}
</style>

</body>
</html>
