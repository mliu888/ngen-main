@extends('layouts.app')

@section('title', 'Appointment Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Appointment Details</h1>
        <p class="text-muted mb-0">{{ $appointment->appointment_date->format('F d, Y') }} at {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</p>
    </div>
    <div>
        @if($appointment->customer->vehicles->count() > 0)
            <a href="{{ route('work-orders.create', ['vehicle_id' => $appointment->customer->vehicles->first()->id, 'appointment_id' => $appointment->id]) }}" class="btn btn-success me-2">
                <i class="bi bi-tools"></i> Create Work Order
            </a>
        @endif
        <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-secondary me-2">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Appointment Information</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Customer:</dt>
                    <dd class="col-sm-8">
                        <a href="{{ route('customers.show', $appointment->customer) }}">{{ $appointment->customer->full_name }}</a>
                    </dd>

                    <dt class="col-sm-4">Service Type:</dt>
                    <dd class="col-sm-8"><strong>{{ $appointment->service_type }}</strong></dd>

                    <dt class="col-sm-4">Date:</dt>
                    <dd class="col-sm-8">{{ $appointment->appointment_date->format('F d, Y') }}</dd>

                    <dt class="col-sm-4">Time:</dt>
                    <dd class="col-sm-8">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</dd>

                    <dt class="col-sm-4">Status:</dt>
                    <dd class="col-sm-8">
                        <span class="status-badge status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span>
                    </dd>

                    @if($appointment->notes)
                        <dt class="col-sm-4 pt-3 border-top">Notes:</dt>
                        <dd class="col-sm-8 pt-3 border-top">{{ $appointment->notes }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-person"></i> Customer Details</h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><i class="bi bi-telephone me-2"></i>{{ $appointment->customer->phone }}</p>
                @if($appointment->customer->email)
                    <p class="mb-2"><i class="bi bi-envelope me-2"></i>{{ $appointment->customer->email }}</p>
                @endif
                @if($appointment->customer->address)
                    <p class="mb-0"><i class="bi bi-geo-alt me-2"></i>{{ $appointment->customer->address }}</p>
                @endif
            </div>
        </div>

        @if($appointment->customer->vehicles->count() > 0)
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-car-front"></i> Customer Vehicles</h5>
            </div>
            <div class="card-body">
                @foreach($appointment->customer->vehicles as $vehicle)
                    <div class="mb-2">
                        <a href="{{ route('vehicles.show', $vehicle) }}" class="text-decoration-none">
                            {{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}
                        </a>
                        <br>
                        <small class="text-muted">VIN: {{ $vehicle->vin }}</small>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
