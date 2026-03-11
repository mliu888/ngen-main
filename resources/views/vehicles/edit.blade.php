@extends('layouts.app')
@section('title', isset($vehicle) ? 'Edit Vehicle' : 'Register Vehicle')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-car-front me-2"></i>{{ isset($vehicle) ? 'Edit Vehicle' : 'Register New Vehicle' }}</h1>
</div>
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($vehicle) ? route('vehicles.update', $vehicle) : route('vehicles.store') }}" method="POST">
                    @csrf
                    @if(isset($vehicle)) @method('PUT') @endif
                    
                    <div class="mb-3">
                        <label class="form-label">Customer <span class="text-danger">*</span></label>
                        @if(isset($customer))
                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                            <input type="text" class="form-control" value="{{ $customer->full_name }}" readonly>
                        @else
                            <select name="customer_id" class="form-select" required>
                                <option value="">Select Customer</option>
                                {{-- In production, populate with customers --}}
                            </select>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">VIN (17 characters) <span class="text-danger">*</span></label>
                        <input type="text" name="vin" class="form-control" maxlength="17" value="{{ old('vin', $vehicle->vin ?? '') }}" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Year <span class="text-danger">*</span></label>
                            <input type="number" name="year" class="form-control" min="1900" max="{{ date('Y')+1 }}" value="{{ old('year', $vehicle->year ?? '') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Make <span class="text-danger">*</span></label>
                            <input type="text" name="make" class="form-control" value="{{ old('make', $vehicle->make ?? '') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Model <span class="text-danger">*</span></label>
                            <input type="text" name="model" class="form-control" value="{{ old('model', $vehicle->model ?? '') }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Trim</label>
                            <input type="text" name="trim" class="form-control" value="{{ old('trim', $vehicle->trim ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Color</label>
                            <input type="text" name="color" class="form-control" value="{{ old('color', $vehicle->color ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">License Plate</label>
                            <input type="text" name="license_plate" class="form-control" value="{{ old('license_plate', $vehicle->license_plate ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Mileage <span class="text-danger">*</span></label>
                        <input type="number" name="mileage" class="form-control" value="{{ old('mileage', $vehicle->mileage ?? '') }}" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Front Tire Size</label>
                            <input type="text" name="tire_size_front" class="form-control" placeholder="e.g., 225/50R17" value="{{ old('tire_size_front', $vehicle->tire_size_front ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rear Tire Size</label>
                            <input type="text" name="tire_size_rear" class="form-control" placeholder="e.g., 225/50R17" value="{{ old('tire_size_rear', $vehicle->tire_size_rear ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $vehicle->notes ?? '') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            {{ isset($vehicle) ? 'Update Vehicle' : 'Register Vehicle' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
