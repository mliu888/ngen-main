@extends('layouts.app')

@section('title', 'Edit Appointment')

@section('content')
@include('partials.workflow-breadcrumb', ['currentStep' => 2])

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-pencil"></i> Edit Appointment</h1>
        <p class="text-muted mb-0">Update appointment details for {{ $appointment->customer->full_name }}</p>
    </div>
    <div>
        <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-outline-primary me-2">
            <i class="bi bi-eye"></i> View Details
        </a>
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('appointments.update', $appointment) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Customer & Vehicle Info (Read-only) -->
                    <div class="alert alert-info border-0 mb-4">
                        <h6 class="mb-2"><i class="bi bi-info-circle"></i> Appointment For</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Customer:</strong> {{ $appointment->customer->full_name }}<br>
                                <strong>Phone:</strong> {{ $appointment->customer->phone }}
                            </div>
                            <div class="col-md-6">
                                <strong>Vehicle:</strong> {{ $appointment->vehicle->year }} {{ $appointment->vehicle->make }} {{ $appointment->vehicle->model }}<br>
                                <strong>VIN:</strong> {{ $appointment->vehicle->vin }}
                            </div>
                        </div>
                    </div>

                    <!-- Appointment Date & Time -->
                    <h5 class="mb-3 pb-2 border-bottom">
                        <i class="bi bi-calendar-check"></i> Schedule
                    </h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="appointment_date" class="form-label">Appointment Date <span class="text-danger">*</span></label>
                            <input type="date" name="appointment_date" id="appointment_date"
                                   class="form-control @error('appointment_date') is-invalid @enderror"
                                   value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d')) }}" required>
                            @error('appointment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="appointment_time" class="form-label">Appointment Time <span class="text-danger">*</span></label>
                            <input type="time" name="appointment_time" id="appointment_time"
                                   class="form-control @error('appointment_time') is-invalid @enderror"
                                   value="{{ old('appointment_time', $appointment->appointment_time) }}" required>
                            @error('appointment_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="estimated_duration" class="form-label">Estimated Duration <span class="text-danger">*</span></label>
                            <select name="estimated_duration" id="estimated_duration" class="form-select @error('estimated_duration') is-invalid @enderror" required>
                                <option value="30" {{ old('estimated_duration', $appointment->estimated_duration) == 30 ? 'selected' : '' }}>30 minutes</option>
                                <option value="60" {{ old('estimated_duration', $appointment->estimated_duration) == 60 ? 'selected' : '' }}>1 hour</option>
                                <option value="90" {{ old('estimated_duration', $appointment->estimated_duration) == 90 ? 'selected' : '' }}>1.5 hours</option>
                                <option value="120" {{ old('estimated_duration', $appointment->estimated_duration) == 120 ? 'selected' : '' }}>2 hours</option>
                                <option value="180" {{ old('estimated_duration', $appointment->estimated_duration) == 180 ? 'selected' : '' }}>3 hours</option>
                                <option value="240" {{ old('estimated_duration', $appointment->estimated_duration) == 240 ? 'selected' : '' }}>4 hours</option>
                            </select>
                            @error('estimated_duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="scheduled" {{ old('status', $appointment->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="confirmed" {{ old('status', $appointment->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="in_progress" {{ old('status', $appointment->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status', $appointment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ old('status', $appointment->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Service Details -->
                    <h5 class="mb-3 pb-2 border-bottom mt-4">
                        <i class="bi bi-tools"></i> Service Details
                    </h5>

                    <div class="mb-3">
                        <label for="service_type" class="form-label">Service Type <span class="text-danger">*</span></label>
                        <select name="service_type" id="service_type" class="form-select @error('service_type') is-invalid @enderror" required>
                            <option value="">Select Service...</option>
                            @foreach(config('service_types') as $category => $services)
                                <optgroup label="{{ $category }}">
                                    @foreach($services as $service)
                                        <option value="{{ $service }}" {{ old('service_type', $appointment->service_type) == $service ? 'selected' : '' }}>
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

                    <div class="mb-3">
                        <label for="technician" class="form-label">Assigned Technician</label>
                        <select name="technician" id="technician" class="form-select @error('technician') is-invalid @enderror">
                            <option value="">Not assigned</option>
                            @foreach(\App\Models\User::where('role', 'technician')->where('is_active', true)->orderBy('name')->get() as $tech)
                                <option value="{{ $tech->name }}" {{ old('technician', $appointment->technician) == $tech->name ? 'selected' : '' }}>
                                    {{ $tech->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('technician')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Service Description</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Describe the service needed or customer concerns...">{{ old('description', $appointment->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Internal Notes</label>
                        <textarea name="notes" id="notes" rows="2" class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="Notes for staff (not visible to customer)...">{{ old('notes', $appointment->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Appointment
                        </button>
                        <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                        <button type="button" class="btn btn-outline-danger ms-auto" data-bs-toggle="modal" data-bs-target="#cancelModal">
                            <i class="bi bi-x-circle"></i> Cancel Appointment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Appointment Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel this appointment for <strong>{{ $appointment->customer->full_name }}</strong>?</p>
                <p class="text-muted">Scheduled for: {{ $appointment->appointment_date->format('M d, Y') }} at {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <form action="{{ route('appointments.destroy', $appointment) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Cancel Appointment</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
