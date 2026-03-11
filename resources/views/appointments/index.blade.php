@extends('layouts.app')

@section('title', 'Appointments')

@section('content')
@include('partials.workflow-breadcrumb', ['currentStep' => 2])

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-calendar-check"></i> Appointments</h1>
            <p class="text-muted mb-0">Manage customer appointments and schedule</p>
        </div>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Appointment
        </a>
    </div>
</div>

<!-- Filter Tabs -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ request('filter') !== 'completed' && request('filter') !== 'cancelled' ? 'active' : '' }}" href="{{ route('appointments.index') }}">
            <i class="bi bi-calendar-event"></i> Upcoming & Active
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('filter') === 'completed' ? 'active' : '' }}" href="{{ route('appointments.index', ['filter' => 'completed']) }}">
            <i class="bi bi-check-circle"></i> Completed
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('filter') === 'cancelled' ? 'active' : '' }}" href="{{ route('appointments.index', ['filter' => 'cancelled']) }}">
            <i class="bi bi-x-circle"></i> Cancelled
        </a>
    </li>
</ul>

@if($appointments->count() > 0)
    <div class="row">
        @foreach($appointments as $appt)
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100 border-start border-5 border-{{ $appt->status === 'completed' ? 'success' : ($appt->status === 'cancelled' ? 'danger' : 'primary') }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title mb-1">
                                <i class="bi bi-calendar3"></i> {{ $appt->appointment_date->format('M d, Y') }}
                                <span class="badge bg-info ms-2">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('g:i A') }}</span>
                            </h5>
                            <p class="text-muted mb-0 small">
                                <i class="bi bi-clock"></i> {{ $appt->estimated_duration }} minutes
                            </p>
                        </div>
                        <span class="badge bg-{{ $appt->status === 'completed' ? 'success' : ($appt->status === 'cancelled' ? 'danger' : ($appt->status === 'confirmed' ? 'primary' : 'warning')) }} fs-6">
                            {{ ucfirst($appt->status) }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-person-fill text-primary me-2"></i>
                            <strong>Customer:</strong>
                            <a href="{{ route('customers.show', $appt->customer) }}" class="ms-2 text-decoration-none">
                                {{ $appt->customer->full_name }}
                            </a>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-telephone text-success me-2"></i>
                            <span>{{ $appt->customer->phone }}</span>
                        </div>
                        @if($appt->vehicle)
                            <div class="d-flex align-items-center">
                                <i class="bi bi-car-front text-info me-2"></i>
                                <a href="{{ route('vehicles.show', $appt->vehicle) }}" class="text-decoration-none">
                                    {{ $appt->vehicle->year }} {{ $appt->vehicle->make }} {{ $appt->vehicle->model }}
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="alert alert-light mb-3">
                        <strong>Service:</strong> {{ $appt->service_type }}
                        @if($appt->description)
                            <p class="mb-0 mt-2 small text-muted">{{ Str::limit($appt->description, 100) }}</p>
                        @endif
                    </div>

                    @if($appt->technician)
                        <div class="mb-3">
                            <span class="badge bg-secondary">
                                <i class="bi bi-wrench"></i> Assigned: {{ $appt->technician }}
                            </span>
                        </div>
                    @endif

                    <!-- Workflow Actions -->
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('appointments.show', $appt) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> View Details
                        </a>

                        @if($appt->status !== 'cancelled' && $appt->status !== 'completed')
                            <a href="{{ route('appointments.edit', $appt) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            @if($appt->vehicle)
                                <a href="{{ route('work-orders.create', ['vehicle_id' => $appt->vehicle->id, 'appointment_id' => $appt->id]) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-tools"></i> Create Work Order
                                </a>
                            @else
                                <a href="{{ route('vehicles.create', ['customer_id' => $appt->customer_id, 'appointment_id' => $appt->id]) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-car-front"></i> Add Vehicle First
                                </a>
                            @endif

                            <form action="{{ route('appointments.update-status', $appt) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Mark this appointment as completed?')">
                                    <i class="bi bi-check-circle"></i> Complete
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($appointments->hasPages())
        <div class="mt-4">
            {{ $appointments->links() }}
        </div>
    @endif
@else
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-calendar-x display-1 text-muted mb-3"></i>
            <h4>No Appointments Found</h4>
            <p class="text-muted">There are no appointments scheduled at this time.</p>
            <a href="{{ route('appointments.create') }}" class="btn btn-primary mt-3">
                <i class="bi bi-plus-circle"></i> Schedule First Appointment
            </a>
        </div>
    </div>
@endif
@endsection
