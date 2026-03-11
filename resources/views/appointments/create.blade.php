@extends('layouts.app')

@section('title', 'Schedule Appointment')

@section('content')
@include('partials.workflow-breadcrumb', ['currentStep' => 2])

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-calendar-plus"></i> Schedule Appointment</h1>
        <p class="text-muted mb-0">Book a new service appointment</p>
    </div>
    <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Appointments
    </a>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('appointments.store') }}" method="POST">
                    @csrf

                    <!-- Customer Selection -->
                    <h5 class="mb-3 pb-2 border-bottom">
                        <i class="bi bi-person"></i> Customer Information
                    </h5>

                    <div class="mb-3">
                        <label class="form-label">Customer <span class="text-danger">*</span></label>
                        @if(isset($customer))
                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                            <input type="text" class="form-control" value="{{ $customer->full_name }}" readonly>
                        @else
                            <select name="customer_id" id="appointmentCustomerSelect" class="form-select" required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                                        {{ $cust->full_name }} - {{ $cust->phone }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Vehicle <span class="text-danger">*</span></label>
                        @if(isset($vehicle))
                            <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                            <input type="text" class="form-control" value="{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}" readonly>
                        @else
                            <select name="vehicle_id" id="appointmentVehicleSelect" class="form-select" required>
                                <option value="">Select Vehicle</option>
                                @foreach($vehicles as $veh)
                                    <option value="{{ $veh->id }}" data-customer-id="{{ $veh->customer_id }}" {{ old('vehicle_id') == $veh->id ? 'selected' : '' }}>
                                        {{ $veh->year }} {{ $veh->make }} {{ $veh->model }} - {{ $veh->vin }} ({{ $veh->customer->full_name }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <!-- Appointment Date & Time -->
                    <h5 class="mb-3 pb-2 border-bottom mt-4">
                        <i class="bi bi-calendar-check"></i> Schedule
                    </h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Appointment Date <span class="text-danger">*</span></label>
                            <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror"
                                   value="{{ old('appointment_date', $date) }}" required>
                            @error('appointment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Appointment Time <span class="text-danger">*</span></label>
                            <select name="appointment_time" class="form-select @error('appointment_time') is-invalid @enderror" required>
                                <option value="">Select Time</option>
                                @foreach($availableSlots as $slot)
                                    @if(is_array($slot) && isset($slot['time']))
                                        <option value="{{ $slot['time'] }}" {{ old('appointment_time') == $slot['time'] ? 'selected' : '' }} {{ !$slot['available'] ? 'disabled' : '' }}>
                                            {{ $slot['time'] }} {{ !$slot['available'] ? '(Booked)' : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @error('appointment_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Service Details -->
                    <h5 class="mb-3 pb-2 border-bottom mt-4">
                        <i class="bi bi-tools"></i> Service Details
                    </h5>

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="form-label">Service Type <span class="text-danger">*</span></label>
                            <select name="service_type" class="form-select @error('service_type') is-invalid @enderror" required>
                                <option value="">Select Service Type</option>
                                @foreach(config('service_types') as $category => $services)
                                    <optgroup label="{{ $category }}">
                                        @foreach($services as $service)
                                            <option value="{{ $service }}" {{ old('service_type') == $service ? 'selected' : '' }}>
                                                {{ $service }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('service_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                            <input type="number" name="estimated_duration" class="form-control @error('estimated_duration') is-invalid @enderror"
                                   value="{{ old('estimated_duration', 60) }}" min="30" step="30" required>
                            @error('estimated_duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description') }}</textarea>
                        <small class="text-muted">Describe the service needed or customer concerns</small>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="2">{{ old('notes') }}</textarea>
                        <small class="text-muted">Internal notes</small>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-calendar-check"></i> Schedule Appointment
                        </button>
                        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Filter vehicles by selected customer
    $('#appointmentCustomerSelect').change(function() {
        const customerId = $(this).val();
        const vehicleSelect = $('#appointmentVehicleSelect');

        if (customerId) {
            // Show only vehicles for selected customer
            vehicleSelect.find('option').each(function() {
                const option = $(this);
                if (option.val() === '') {
                    option.show();
                } else if (option.data('customer-id') == customerId) {
                    option.show();
                } else {
                    option.hide();
                }
            });
            vehicleSelect.val('').prop('disabled', false);
        } else {
            vehicleSelect.find('option').show();
            vehicleSelect.val('').prop('disabled', false);
        }
    });
});
</script>
@endpush
@endsection
