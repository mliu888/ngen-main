@extends('layouts.app')

@section('title', 'New Pickup Job')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-truck"></i> New Pickup Job</h1>
        <p class="text-muted mb-0">Schedule a driver to pick up a vehicle or rims</p>
    </div>
    <a href="{{ route('pickup-jobs.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<form action="{{ route('pickup-jobs.store') }}" method="POST">
    @csrf

    <div class="row">
        <div class="col-lg-8">

            {{-- Customer --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-person"></i> Customer</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror"
                                   value="{{ old('customer_name') }}" required>
                            @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="tel" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror"
                                   value="{{ old('customer_phone') }}" required>
                            @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Pickup Address</label>
                            <textarea name="customer_address" class="form-control" rows="2"
                                      placeholder="Street address, city, state…">{{ old('customer_address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Vehicle --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-car-front"></i> Vehicle</h6>
                    <small class="text-muted">Optional — driver will verify at pickup</small>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Year</label>
                            <input type="number" name="vehicle_year" class="form-control"
                                   value="{{ old('vehicle_year') }}" min="1900" max="{{ date('Y')+1 }}" placeholder="2020">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Make</label>
                            <input type="text" name="vehicle_make" class="form-control"
                                   value="{{ old('vehicle_make') }}" placeholder="Toyota">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Model</label>
                            <input type="text" name="vehicle_model" class="form-control"
                                   value="{{ old('vehicle_model') }}" placeholder="Camry">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Color</label>
                            <input type="text" name="vehicle_color" class="form-control"
                                   value="{{ old('vehicle_color') }}" placeholder="Silver">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">License Plate</label>
                            <input type="text" name="vehicle_license_plate" class="form-control"
                                   value="{{ old('vehicle_license_plate') }}" placeholder="ABC-1234"
                                   style="text-transform:uppercase;">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">VIN</label>
                            <input type="text" name="vehicle_vin" class="form-control @error('vehicle_vin') is-invalid @enderror"
                                   value="{{ old('vehicle_vin') }}" maxlength="17" placeholder="17-character VIN"
                                   style="text-transform:uppercase; letter-spacing:1px;">
                            @error('vehicle_vin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rim / Wheel Details --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-circle"></i> Rim &amp; Wheel Details</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Qty</label>
                            <select name="rim_count" class="form-select">
                                <option value="">—</option>
                                @foreach([1,2,3,4,5,6,8] as $n)
                                <option value="{{ $n }}" {{ old('rim_count') == $n ? 'selected' : '' }}>{{ $n }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Size</label>
                            <input type="text" name="rim_size" class="form-control"
                                   value="{{ old('rim_size') }}" placeholder='18"'>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Bolt Pattern</label>
                            <input type="text" name="rim_bolt_pattern" class="form-control"
                                   value="{{ old('rim_bolt_pattern') }}" placeholder="5x114.3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Material / Finish</label>
                            <select name="rim_material" class="form-select">
                                <option value="">— Select —</option>
                                <option value="alloy" {{ old('rim_material')=='alloy' ? 'selected' : '' }}>Alloy</option>
                                <option value="chrome" {{ old('rim_material')=='chrome' ? 'selected' : '' }}>Chrome</option>
                                <option value="steel" {{ old('rim_material')=='steel' ? 'selected' : '' }}>Steel</option>
                                <option value="painted" {{ old('rim_material')=='painted' ? 'selected' : '' }}>Painted</option>
                                <option value="machined" {{ old('rim_material')=='machined' ? 'selected' : '' }}>Machined Face</option>
                                <option value="powder_coat" {{ old('rim_material')=='powder_coat' ? 'selected' : '' }}>Powder Coat</option>
                                <option value="other" {{ old('rim_material')=='other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Rim Description / Brand / Model</label>
                            <textarea name="rim_description" class="form-control" rows="2"
                                      placeholder="e.g. OEM factory rims — curb rash on 2 rims, bent lip on 1…">{{ old('rim_description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Service --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-tools"></i> Service</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Service Type <span class="text-danger">*</span></label>
                            <select name="service_type" class="form-select @error('service_type') is-invalid @enderror" required>
                                <option value="">— Select —</option>
                                <optgroup label="Rim &amp; Wheel">
                                    <option value="Rim Repair" {{ old('service_type')=='Rim Repair' ? 'selected' : '' }}>Rim Repair (Curb Rash / Bent)</option>
                                    <option value="Rim Remanufacturing" {{ old('service_type')=='Rim Remanufacturing' ? 'selected' : '' }}>Rim Remanufacturing / Full Restore</option>
                                    <option value="Powder Coat / Refinish" {{ old('service_type')=='Powder Coat / Refinish' ? 'selected' : '' }}>Powder Coat / Refinish</option>
                                    <option value="Chrome Plating" {{ old('service_type')=='Chrome Plating' ? 'selected' : '' }}>Chrome Plating</option>
                                    <option value="Custom Wheels" {{ old('service_type')=='Custom Wheels' ? 'selected' : '' }}>Custom Wheels</option>
                                </optgroup>
                                <optgroup label="Tires">
                                    <option value="Tire Install" {{ old('service_type')=='Tire Install' ? 'selected' : '' }}>Tire Install / Mount &amp; Balance</option>
                                    <option value="Tire Rotation" {{ old('service_type')=='Tire Rotation' ? 'selected' : '' }}>Tire Rotation &amp; Balance</option>
                                    <option value="Flat Repair" {{ old('service_type')=='Flat Repair' ? 'selected' : '' }}>Flat Repair</option>
                                    <option value="Wheel Alignment" {{ old('service_type')=='Wheel Alignment' ? 'selected' : '' }}>Wheel Alignment</option>
                                </optgroup>
                                <optgroup label="General">
                                    <option value="Oil Change" {{ old('service_type')=='Oil Change' ? 'selected' : '' }}>Oil Change</option>
                                    <option value="Other" {{ old('service_type')=='Other' ? 'selected' : '' }}>Other</option>
                                </optgroup>
                            </select>
                            @error('service_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Scheduled Pickup</label>
                            <input type="datetime-local" name="scheduled_pickup" class="form-control"
                                   value="{{ old('scheduled_pickup') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Admin Notes</label>
                            <textarea name="admin_notes" class="form-control" rows="2"
                                      placeholder="Internal notes for the driver or shop…">{{ old('admin_notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-person-badge"></i> Assign Driver</h6></div>
                <div class="card-body">
                    <select name="assigned_driver_id" class="form-select">
                        <option value="">— Assign Later —</option>
                        @foreach($drivers as $d)
                        <option value="{{ $d->id }}" {{ old('assigned_driver_id') == $d->id ? 'selected' : '' }}>
                            {{ $d->name }}
                        </option>
                        @endforeach
                    </select>
                    <small class="text-muted mt-1 d-block">
                        Assigning a driver automatically dispatches the job.
                    </small>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-truck"></i> Create Pickup Job
                    </button>
                    <a href="{{ route('pickup-jobs.index') }}" class="btn btn-outline-secondary w-100">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
