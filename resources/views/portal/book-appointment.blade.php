@extends('portal.layouts.app')

@section('title', 'Book Appointment - Customer Portal')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Book an Appointment</h4>
            </div>
            <div class="card-body">
                @if($vehicles->count() == 0)
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>You need to have a vehicle registered to book an appointment. Please contact us at <strong>901-357-2348</strong> to add your vehicle.
                    </div>
                @else
                <form action="{{ route('portal.book-appointment.submit') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="vehicle_id" class="form-label">Select Vehicle *</label>
                        <select class="form-select" id="vehicle_id" name="vehicle_id" required>
                            <option value="">Choose a vehicle...</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->full_description }} - {{ $vehicle->license_plate ?? 'No plate' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="service_type" class="form-label">Service Type *</label>
                        <select class="form-select" id="service_type" name="service_type" required>
                            <option value="">Choose a service...</option>
                            <option value="Oil Change">Oil Change</option>
                            <option value="Tire Rotation">Tire Rotation</option>
                            <option value="Tire Replacement">Tire Replacement</option>
                            <option value="Brake Service">Brake Service</option>
                            <option value="Wheel Alignment">Wheel Alignment</option>
                            <option value="Suspension">Suspension</option>
                            <option value="Battery Service">Battery Service</option>
                            <option value="Diagnostic">Diagnostic</option>
                            <option value="General Service">General Service</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="appointment_date" class="form-label">Preferred Date *</label>
                        <input type="date" class="form-control" id="appointment_date" name="appointment_date"
                               min="{{ now()->addDay()->format('Y-m-d') }}"
                               max="{{ now()->addDays(30)->format('Y-m-d') }}"
                               value="{{ old('appointment_date') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="appointment_time" class="form-label">Preferred Time *</label>
                        <select class="form-select" id="appointment_time" name="appointment_time" required>
                            <option value="">Choose a time...</option>
                            <option value="08:00">8:00 AM</option>
                            <option value="09:00">9:00 AM</option>
                            <option value="10:00">10:00 AM</option>
                            <option value="11:00">11:00 AM</option>
                            <option value="12:00">12:00 PM</option>
                            <option value="13:00">1:00 PM</option>
                            <option value="14:00">2:00 PM</option>
                            <option value="15:00">3:00 PM</option>
                            <option value="16:00">4:00 PM</option>
                        </select>
                        <small class="form-text text-muted">We will confirm your appointment time based on availability.</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description/Notes</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Please describe any issues or specific requests...">{{ old('description') }}</textarea>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note:</strong> This is a booking request. We will contact you to confirm the appointment time and provide an estimated service time.
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-calendar-check me-2"></i>Submit Appointment Request
                        </button>
                        <a href="{{ route('portal.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
