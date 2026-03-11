<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Request a Wheel Pickup — Russell Tire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --brand:#FF4C1C; --dark:#1A1A1A; }
        * { box-sizing:border-box; }
        body { background:#f0f2f5; font-family:'Segoe UI',Tahoma,sans-serif; min-height:100vh; padding-bottom:40px; }

        .rt-header {
            background:var(--dark); color:white; padding:18px 20px;
            text-align:center; border-bottom:4px solid var(--brand);
        }
        .rt-header .logo { color:var(--brand); font-size:1.5rem; font-weight:900; letter-spacing:1px; }
        .rt-header .sub { font-size:.85rem; color:#aaa; margin-top:2px; }
        .rt-header .partner { font-size:.8rem; color:#ccc; margin-top:4px; }
        .rt-header .partner span { color:white; font-weight:600; }

        .form-card {
            background:white; border-radius:16px;
            margin:16px 16px; padding:22px 20px;
            box-shadow:0 2px 12px rgba(0,0,0,.08);
        }
        .section-header {
            font-size:.7rem; text-transform:uppercase; letter-spacing:.7px;
            font-weight:700; color:#aaa; padding:14px 0 6px;
            border-top:1px solid #f0f0f0; margin-top:16px;
        }
        .section-header:first-child { margin-top:0; border-top:none; padding-top:0; }

        .form-label { font-size:.83rem; font-weight:600; color:#444; margin-bottom:3px; }
        .form-hint { font-size:.72rem; color:#aaa; margin-top:2px; }
        .form-control, .form-select {
            border-radius:10px; font-size:.9rem; padding:10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color:var(--brand); box-shadow:0 0 0 .2rem rgba(255,76,28,.18);
        }

        /* Location toggle */
        .loc-toggle { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:8px; }
        .loc-btn {
            border:2px solid #e9ecef; border-radius:12px;
            padding:14px 10px; text-align:center; cursor:pointer;
            transition:all .15s; font-size:.82rem; font-weight:600; color:#555;
            background:white;
        }
        .loc-btn i { display:block; font-size:1.5rem; margin-bottom:5px; color:#aaa; }
        .loc-btn.selected { border-color:var(--brand); background:#fff5f3; color:var(--brand); }
        .loc-btn.selected i { color:var(--brand); }

        /* Wheel count buttons */
        .wheel-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:7px; margin-top:8px; }
        .wheel-btn {
            border:2px solid #e9ecef; border-radius:12px;
            padding:14px 4px; text-align:center; cursor:pointer;
            font-size:1.25rem; font-weight:800; color:#555;
            background:white; line-height:1;
            transition:all .15s;
        }
        .wheel-btn small { display:block; font-size:.58rem; font-weight:600; color:#aaa; text-transform:uppercase; margin-top:3px; }
        .wheel-btn.selected { border-color:var(--brand); background:#fff5f3; color:var(--brand); }
        .wheel-btn.selected small { color:var(--brand); }

        /* Binary toggle (Yes/No, On/Off) */
        .yn-toggle { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:6px; }
        .yn-btn {
            border:2px solid #e9ecef; border-radius:10px;
            padding:11px 8px; text-align:center; cursor:pointer;
            font-size:.88rem; font-weight:700; color:#555; background:white;
            transition:all .15s;
        }
        .yn-btn.yes.selected  { border-color:#28a745; background:#d4edda; color:#155724; }
        .yn-btn.no.selected   { border-color:#dc3545; background:#f8d7da; color:#721c24; }
        .yn-btn.opt.selected  { border-color:var(--brand); background:#fff5f3; color:var(--brand); }

        /* Service tiles */
        .service-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:6px; }
        .service-tile {
            border:2px solid #e9ecef; border-radius:12px;
            padding:12px 10px; text-align:center; cursor:pointer;
            transition:all .15s; font-size:.8rem; font-weight:600; color:#555;
        }
        .service-tile i { display:block; font-size:1.4rem; margin-bottom:4px; color:#aaa; }
        .service-tile.selected { border-color:var(--brand); background:#fff5f3; color:var(--brand); }
        .service-tile.selected i { color:var(--brand); }

        .vin-row { display:flex; gap:8px; }
        .vin-row .form-control { flex:1; }
        .btn-scan { background:#f0f2f5; border:none; border-radius:10px; padding:10px 14px; white-space:nowrap; }
        .btn-scan:active { background:#e0e2e5; }

        .submit-btn {
            background:var(--brand); color:white; border:none;
            border-radius:12px; padding:16px; font-size:1.05rem;
            font-weight:700; width:100%; margin-top:10px;
            display:flex; align-items:center; justify-content:center; gap:8px;
        }
        .submit-btn:disabled { opacity:.7; }

        .shop-address-box {
            background:#f8f9fa; border-radius:10px; padding:12px 14px;
            font-size:.84rem; color:#444; margin-top:8px;
            border:1px solid #e9ecef;
        }
        .shop-address-box strong { color:var(--dark); }

        @media (min-width:520px) {
            .form-card { max-width:500px; margin:20px auto; }
        }
    </style>
</head>
<body>

<div class="rt-header">
    <div class="logo">RUSSELL TIRE</div>
    <div class="sub">Wheel & Rim Specialists</div>
    <div class="partner">Referral from <span>{{ $referralSource->name }}</span></div>
</div>

@if($errors->any())
<div class="mx-3 mt-3 alert alert-danger py-2" style="font-size:.84rem;border-radius:10px;">
    <strong>Please fix:</strong>
    <ul class="mb-0 mt-1 ps-3">
        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
    </ul>
</div>
@endif

<form action="{{ route('referral.submit', $referralSource->slug) }}" method="POST" id="refForm">
@csrf

{{-- ── Customer Info ── --}}
<div class="form-card">
    <div class="section-header">Customer Information</div>

    <div class="mb-3">
        <label class="form-label">Customer Name *</label>
        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}"
               placeholder="Full name" required>
    </div>

    <div class="mb-0">
        <label class="form-label">Phone Number *</label>
        <input type="tel" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}"
               placeholder="(901) 555-0100" id="phoneInput" required>
    </div>
</div>

{{-- ── Pickup Location ── --}}
<div class="form-card">
    <div class="section-header" style="margin-top:0;border-top:none;padding-top:0;">Where Should We Pick Up?</div>

    <input type="hidden" name="pickup_location_type" id="pickupLocType" value="{{ old('pickup_location_type', 'shop') }}">
    <input type="hidden" name="customer_address"     id="customerAddressHidden" value="{{ old('customer_address') }}">

    <div class="loc-toggle">
        <div class="loc-btn {{ old('pickup_location_type','shop') === 'shop' ? 'selected' : '' }}"
             id="locShopBtn" onclick="setPickupLoc('shop')">
            <i class="bi bi-building"></i>
            From Our Shop
            <div style="font-size:.68rem;color:#888;font-weight:400;margin-top:3px;">{{ $referralSource->name }}</div>
        </div>
        <div class="loc-btn {{ old('pickup_location_type','shop') === 'customer' ? 'selected' : '' }}"
             id="locCustBtn" onclick="setPickupLoc('customer')">
            <i class="bi bi-house-door"></i>
            Customer's Location
            <div style="font-size:.68rem;color:#888;font-weight:400;margin-top:3px;">Enter address below</div>
        </div>
    </div>

    {{-- Shop address confirmation --}}
    <div id="shopAddressBox" style="display:none;">
        <div class="shop-address-box">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-building" style="color:var(--brand);font-size:1.1rem;margin-top:2px;"></i>
                <div>
                    <strong>{{ $referralSource->name }}</strong>
                    @if($referralSource->company_address)
                    <div style="font-size:.82rem;color:#666;margin-top:1px;">{{ $referralSource->company_address }}</div>
                    @endif
                    @if($referralSource->contact_name || $referralSource->phone)
                    <div style="margin-top:6px;padding-top:6px;border-top:1px solid #e9ecef;">
                        @if($referralSource->contact_name)
                        <span style="font-size:.8rem;color:#444;"><i class="bi bi-person me-1"></i>{{ $referralSource->contact_name }}</span>
                        @endif
                        @if($referralSource->phone)
                        <a href="tel:{{ $referralSource->phone }}" style="display:block;font-size:.8rem;color:var(--brand);font-weight:600;margin-top:2px;">
                            <i class="bi bi-telephone me-1"></i>{{ $referralSource->phone }}
                        </a>
                        @endif
                    </div>
                    @endif
                    @if(!$referralSource->company_address)
                    <div style="font-size:.75rem;color:#aaa;margin-top:4px;">No address on file — we'll confirm by phone</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Who to ask for at the shop --}}
        <div class="mt-3">
            <label class="form-label">Who should our driver ask for? <small class="text-muted fw-normal">(optional)</small></label>
            <input type="text" name="shop_contact_name" id="shopContactName" class="form-control"
                   value="{{ old('shop_contact_name', $referralSource->contact_name) }}"
                   placeholder="Contact name at the shop">
            @if($referralSource->phone)
            <div class="form-hint">Shop phone: {{ $referralSource->phone }}</div>
            @endif
        </div>
    </div>

    {{-- Customer address input --}}
    <div id="custAddressBox" class="mt-3" style="display:none;">
        <label class="form-label">Customer Pickup Address *</label>
        <input type="text" id="custAddressInput" class="form-control"
               value="{{ old('pickup_location_type') === 'customer' ? old('customer_address') : '' }}"
               placeholder="123 Main St, Memphis, TN">
        <div class="form-hint">Street address where we should pick up the vehicle or rims</div>
    </div>
</div>

{{-- ── Preferred Pickup Date & Time ── --}}
<div class="form-card">
    <div class="section-header" style="margin-top:0;border-top:none;padding-top:0;">Preferred Pickup Date & Time</div>

    <label class="form-label">When do you need us to pick them up?</label>
    <input type="datetime-local" name="scheduled_pickup" class="form-control"
           value="{{ old('scheduled_pickup') }}"
           min="{{ now()->format('Y-m-d\TH:i') }}">
    <div class="form-hint">Leave blank if flexible — we'll coordinate by phone</div>
</div>

{{-- ── Wheel Count (Prominent) ── --}}
<div class="form-card">
    <div class="section-header" style="margin-top:0;border-top:none;padding-top:0;">How Many Wheels / Rims?</div>

    <input type="hidden" name="rim_count" id="rimCountInput" value="{{ old('rim_count') }}">

    <div class="wheel-grid">
        @foreach([1,2,3,4] as $n)
        <div class="wheel-btn {{ old('rim_count') == $n ? 'selected' : '' }}"
             onclick="setWheelCount({{ $n }})">
            {{ $n }}
            @if($n === 4)<small>Full Set</small>@else<small>Wheel{{ $n > 1 ? 's' : '' }}</small>@endif
        </div>
        @endforeach
        <div class="wheel-btn {{ !in_array(old('rim_count'),[1,2,3,4,'']) && old('rim_count') ? 'selected' : '' }}"
             id="wheelOtherBtn" onclick="setWheelCount('other')">
            +<small>Other</small>
        </div>
    </div>

    <div id="wheelOtherWrap" class="mt-3" style="display:none;">
        <label class="form-label">Enter qty</label>
        <input type="number" id="wheelOtherInput" class="form-control" min="1" max="20"
               placeholder="5" style="width:100px;"
               value="{{ !in_array(old('rim_count'),[1,2,3,4,'']) ? old('rim_count') : '' }}">
    </div>

    <div class="mt-3">
        <label class="form-label">Rim / Tire Size <small class="text-muted fw-normal">(if known)</small></label>
        <input type="text" name="rim_size" class="form-control" value="{{ old('rim_size') }}"
               placeholder="e.g. 18×8.5, 225/45R17">
    </div>
</div>

{{-- ── Vehicle Information ── --}}
<div class="form-card">
    <div class="section-header" style="margin-top:0;border-top:none;padding-top:0;">Vehicle Information</div>

    <div class="mb-3">
        <label class="form-label">VIN <small class="text-muted">(optional — auto-fills details)</small></label>
        <div class="vin-row">
            <input type="text" name="vehicle_vin" class="form-control" id="vinInput"
                   value="{{ old('vehicle_vin') }}" placeholder="17-character VIN" maxlength="17">
            <button type="button" class="btn-scan" id="scanBtn" title="Scan barcode">
                <i class="bi bi-camera"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="lookupBtn" style="border-radius:10px;white-space:nowrap;">
                Lookup
            </button>
        </div>
        <div id="vinStatus" class="form-hint mt-1"></div>
    </div>

    <div class="row g-2 mb-2">
        <div class="col-4">
            <label class="form-label">Year</label>
            <input type="number" name="vehicle_year" class="form-control" id="vYear"
                   value="{{ old('vehicle_year') }}" placeholder="2020" min="1900" max="{{ date('Y')+1 }}">
        </div>
        <div class="col-4">
            <label class="form-label">Make</label>
            <input type="text" name="vehicle_make" class="form-control" id="vMake"
                   value="{{ old('vehicle_make') }}" placeholder="Toyota" list="makeList">
            <datalist id="makeList">
                @foreach(['Acura','Audi','BMW','Buick','Cadillac','Chevrolet','Chrysler','Dodge','Ford','GMC','Honda','Hyundai','Infiniti','Jeep','Kia','Lexus','Lincoln','Mazda','Mercedes-Benz','Mitsubishi','Nissan','Ram','Subaru','Tesla','Toyota','Volkswagen','Volvo'] as $make)
                <option value="{{ $make }}">
                @endforeach
            </datalist>
        </div>
        <div class="col-4">
            <label class="form-label">Model</label>
            <input type="text" name="vehicle_model" class="form-control" id="vModel"
                   value="{{ old('vehicle_model') }}" placeholder="Camry">
        </div>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-6">
            <label class="form-label">Color</label>
            <input type="text" name="vehicle_color" class="form-control"
                   value="{{ old('vehicle_color') }}" placeholder="Silver">
        </div>
        <div class="col-6">
            <label class="form-label">License Plate</label>
            <input type="text" name="vehicle_license_plate" class="form-control"
                   value="{{ old('vehicle_license_plate') }}" placeholder="ABC-1234">
        </div>
    </div>

    <div class="mb-0">
        <label class="form-label">Can the vehicle be driven?</label>
        <input type="hidden" name="vehicle_drivable" id="drivableInput" value="{{ old('vehicle_drivable', '') }}">
        <div class="yn-toggle">
            <div class="yn-btn yes {{ old('vehicle_drivable') === 'yes' ? 'selected' : '' }}"
                 onclick="setBool('drivableInput', 'yes', this, 'drivableNo')">
                <i class="bi bi-check-circle me-1"></i> Yes — Drivable
            </div>
            <div class="yn-btn no {{ old('vehicle_drivable') === 'no' ? 'selected' : '' }}"
                 id="drivableNo" onclick="setBool('drivableInput', 'no', this, 'drivableYes')">
                <i class="bi bi-x-circle me-1"></i> No — Needs Tow
            </div>
        </div>
    </div>
</div>

{{-- ── Service Requested ── --}}
<div class="form-card">
    <div class="section-header" style="margin-top:0;border-top:none;padding-top:0;">Service Requested</div>

    <input type="hidden" name="service_type" id="serviceTypeInput" value="{{ old('service_type') }}" required>

    <div class="service-grid" id="serviceGrid">
        @php
        $services = [
            ['icon'=>'bi-arrow-repeat',     'label'=>'Tire Install'],
            ['icon'=>'bi-wrench-adjustable', 'label'=>'Flat Repair'],
            ['icon'=>'bi-stars',             'label'=>'Rim Repair'],
            ['icon'=>'bi-brush',             'label'=>'Rim Refinish/Remanufacture'],
            ['icon'=>'bi-palette2',          'label'=>'Powder Coat'],
            ['icon'=>'bi-shield-check',      'label'=>'Custom Wheels'],
            ['icon'=>'bi-graph-up-arrow',    'label'=>'Alignment'],
            ['icon'=>'bi-cpu',               'label'=>'TPMS Service'],
            ['icon'=>'bi-tools',             'label'=>'General Maintenance'],
            ['icon'=>'bi-three-dots',        'label'=>'Other'],
        ];
        $oldService = old('service_type','');
        @endphp

        @foreach($services as $svc)
        <div class="service-tile {{ $oldService === $svc['label'] ? 'selected' : '' }}"
             data-service="{{ $svc['label'] }}">
            <i class="bi {{ $svc['icon'] }}"></i>
            {{ $svc['label'] }}
        </div>
        @endforeach
    </div>
</div>

{{-- ── Condition & Shop Notes ── --}}
<div class="form-card">
    <div class="section-header" style="margin-top:0;border-top:none;padding-top:0;">Condition & Shop Notes</div>

    <div class="mb-3">
        <label class="form-label">Are the rims currently on or off the vehicle?</label>
        <input type="hidden" name="rims_on_vehicle" id="rimsOnInput" value="{{ old('rims_on_vehicle', '') }}">
        <div class="yn-toggle">
            <div class="yn-btn opt {{ old('rims_on_vehicle') === 'on' ? 'selected' : '' }}"
                 onclick="setOpt('rimsOnInput', 'on', this, ['rimsOffBtn'])">
                <i class="bi bi-car-front me-1"></i> On Vehicle
            </div>
            <div class="yn-btn opt {{ old('rims_on_vehicle') === 'off' ? 'selected' : '' }}"
                 id="rimsOffBtn" onclick="setOpt('rimsOnInput', 'off', this, ['rimsOnBtn'])">
                <i class="bi bi-archive me-1"></i> Off Vehicle
            </div>
        </div>
    </div>

    <div class="mb-0">
        <label class="form-label">Damage Description / Special Instructions</label>
        <textarea name="driver_notes" class="form-control" rows="3"
                  placeholder="Curb rash on front left, customer wants OEM color match, rush needed by Friday…">{{ old('driver_notes') }}</textarea>
        <div class="form-hint">Include damage details, customer expectations, or any other info we should know</div>
    </div>
</div>

<div class="px-3 pb-2">
    <button type="submit" class="submit-btn" id="submitBtn">
        <i class="bi bi-send-fill"></i> Submit Pickup Request
    </button>
    <p class="text-center text-muted mt-2" style="font-size:.72rem;">
        You'll receive a tracking link so you can follow the job status in real time.
    </p>
</div>

</form>

<script>
// ── Pickup location toggle ──
const shopAddr = @json($referralSource->company_address ?? '');

function setPickupLoc(type) {
    document.getElementById('pickupLocType').value = type;
    document.getElementById('locShopBtn').classList.toggle('selected', type === 'shop');
    document.getElementById('locCustBtn').classList.toggle('selected', type === 'customer');
    document.getElementById('shopAddressBox').style.display  = type === 'shop'     ? '' : 'none';
    document.getElementById('custAddressBox').style.display  = type === 'customer' ? '' : 'none';

    if (type === 'shop') {
        document.getElementById('customerAddressHidden').value = shopAddr || '';
        document.getElementById('custAddressInput') && (document.getElementById('custAddressInput').required = false);
    } else {
        document.getElementById('customerAddressHidden').value = '';
        const custInput = document.getElementById('custAddressInput');
        if (custInput) {
            custInput.required = true;
            custInput.addEventListener('input', () => {
                document.getElementById('customerAddressHidden').value = custInput.value;
            });
        }
    }
}

// Sync customer address input to hidden field on every keystroke
const custAddrIn = document.getElementById('custAddressInput');
if (custAddrIn) {
    custAddrIn.addEventListener('input', () => {
        document.getElementById('customerAddressHidden').value = custAddrIn.value;
    });
}

// Init on load
setPickupLoc(document.getElementById('pickupLocType').value || 'shop');

// ── Wheel count ──
function setWheelCount(val) {
    if (val === 'other') {
        document.querySelectorAll('.wheel-btn').forEach(b => b.classList.remove('selected'));
        document.getElementById('wheelOtherBtn').classList.add('selected');
        document.getElementById('wheelOtherWrap').style.display = '';
        const inp = document.getElementById('wheelOtherInput');
        document.getElementById('rimCountInput').value = inp.value || '';
        inp.addEventListener('input', () => { document.getElementById('rimCountInput').value = inp.value; });
        inp.focus();
    } else {
        document.querySelectorAll('.wheel-btn').forEach(b => b.classList.remove('selected'));
        const btn = document.querySelectorAll('.wheel-btn')[val - 1];
        if (btn) btn.classList.add('selected');
        document.getElementById('wheelOtherWrap').style.display = 'none';
        document.getElementById('rimCountInput').value = val;
    }
}

// Init wheel count from old value
@php $oldRim = old('rim_count'); @endphp
@if($oldRim && !in_array($oldRim, [1,2,3,4]))
document.getElementById('wheelOtherWrap').style.display = '';
@endif

// ── Binary toggles ──
function setBool(inputId, value, clickedEl, otherId) {
    document.getElementById(inputId).value = value;
    clickedEl.classList.add('selected');
    const other = document.getElementById(otherId);
    if (other) other.classList.remove('selected');
}

function setOpt(inputId, value, clickedEl, otherIds) {
    document.getElementById(inputId).value = value;
    clickedEl.classList.add('selected');
    otherIds.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.remove('selected');
    });
}

// Fix id references for yn buttons
document.querySelectorAll('.yn-btn').forEach(btn => btn.id = btn.id || '');
// Assign missing ids
document.querySelector('.yn-btn.yes')?.setAttribute('id', 'drivableYes');

// ── Service tile selection ──
document.querySelectorAll('.service-tile').forEach(tile => {
    tile.addEventListener('click', () => {
        document.querySelectorAll('.service-tile').forEach(t => t.classList.remove('selected'));
        tile.classList.add('selected');
        document.getElementById('serviceTypeInput').value = tile.dataset.service;
    });
});

// ── Phone formatting ──
document.getElementById('phoneInput').addEventListener('input', function() {
    let v = this.value.replace(/\D/g,'');
    if (v.length >= 10) {
        this.value = '(' + v.slice(0,3) + ') ' + v.slice(3,6) + '-' + v.slice(6,10);
    }
});

// ── VIN lookup ──
document.getElementById('lookupBtn').addEventListener('click', async () => {
    const vin = document.getElementById('vinInput').value.trim();
    if (vin.length !== 17) {
        document.getElementById('vinStatus').textContent = 'Please enter a full 17-character VIN.';
        return;
    }
    document.getElementById('vinStatus').textContent = 'Looking up VIN…';
    try {
        const resp = await fetch('{{ route("public.decode-vin") }}', {
            method:'POST',
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
            body: JSON.stringify({vin})
        });
        const data = await resp.json();
        if (data.year)  document.getElementById('vYear').value  = data.year;
        if (data.make)  document.getElementById('vMake').value  = data.make;
        if (data.model) document.getElementById('vModel').value = data.model;
        document.getElementById('vinStatus').textContent = 'Vehicle details filled in ✓';
    } catch {
        document.getElementById('vinStatus').textContent = 'Could not decode VIN. Please fill in manually.';
    }
});

// ── Barcode scanner ──
document.getElementById('scanBtn').addEventListener('click', async () => {
    if (!('BarcodeDetector' in window)) {
        alert('Camera barcode scan not supported on this device. Please type the VIN.');
        return;
    }
    const video = document.createElement('video');
    video.setAttribute('playsinline','');
    const stream = await navigator.mediaDevices.getUserMedia({video:{facingMode:'environment'}});
    video.srcObject = stream;
    await video.play();
    const detector = new BarcodeDetector({formats:['code_39','code_128','pdf417','data_matrix']});
    let found = false;
    const interval = setInterval(async () => {
        const codes = await detector.detect(video);
        if (codes.length && !found) {
            found = true;
            clearInterval(interval);
            stream.getTracks().forEach(t => t.stop());
            document.getElementById('vinInput').value = codes[0].rawValue;
            document.getElementById('lookupBtn').click();
        }
    }, 400);
    setTimeout(() => { if(!found) { clearInterval(interval); stream.getTracks().forEach(t=>t.stop()); } }, 15000);
});

// ── Prevent double-submit ──
document.getElementById('refForm').addEventListener('submit', function(e) {
    // Sync customer address one more time before submit
    const locType = document.getElementById('pickupLocType').value;
    if (locType === 'customer') {
        const addr = document.getElementById('custAddressInput')?.value || '';
        document.getElementById('customerAddressHidden').value = addr;
    }
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Submitting…';
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
