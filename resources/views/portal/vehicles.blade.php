@extends('portal.layouts.app')

@section('title', 'My Vehicles - Customer Portal')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><i class="bi bi-car-front me-2"></i>My Vehicles</h4>
    </div>
    <div class="card-body">
        @if($vehicles->count() > 0)
            <div class="row">
                @foreach($vehicles as $vehicle)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $vehicle->full_description }}</h5>

                            <div class="mb-3">
                                <p class="mb-1"><strong>VIN:</strong> {{ $vehicle->vin }}</p>
                                <p class="mb-1"><strong>License Plate:</strong> {{ $vehicle->license_plate ?? 'Not provided' }}</p>
                                <p class="mb-1"><strong>Color:</strong> {{ $vehicle->color ?? 'Not specified' }}</p>
                                <p class="mb-1"><strong>Current Mileage:</strong> {{ number_format($vehicle->mileage) }} miles</p>
                            </div>

                            @if($vehicle->tire_size_front || $vehicle->tire_size_rear)
                            <div class="mb-3">
                                <h6>Tire Information:</h6>
                                @if($vehicle->tire_size_front)
                                <p class="mb-1"><strong>Front:</strong> {{ $vehicle->tire_size_front }}</p>
                                @endif
                                @if($vehicle->tire_size_rear)
                                <p class="mb-1"><strong>Rear:</strong> {{ $vehicle->tire_size_rear }}</p>
                                @endif
                            </div>
                            @endif

                            @if($vehicle->last_service_date)
                            <div class="mb-3">
                                <h6>Last Service:</h6>
                                <p class="mb-1">{{ $vehicle->last_service_date->format('F d, Y') }}</p>
                                <p class="mb-0"><small class="text-muted">{{ $vehicle->last_service_type }}</small></p>
                            </div>
                            @endif

                            @if($vehicle->appointments->count() > 0)
                            <div class="mt-3">
                                <h6>Upcoming Appointments:</h6>
                                @foreach($vehicle->appointments->where('appointment_date', '>=', now())->take(2) as $appointment)
                                <p class="mb-1">
                                    <i class="bi bi-calendar me-1"></i>
                                    {{ $appointment->appointment_date->format('M d, Y') }} -
                                    {{ $appointment->service_type }}
                                </p>
                                @endforeach
                            </div>
                            @endif

                            @if($vehicle->notes)
                            <div class="mt-3">
                                <h6>Notes:</h6>
                                <p class="small text-muted">{{ $vehicle->notes }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-car-front" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No vehicles registered yet</p>
                <p class="text-muted">Contact us at <strong>901-357-2348</strong> to add your vehicle</p>
            </div>
        @endif
    </div>
</div>
@endsection
