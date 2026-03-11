@extends('portal.layouts.app')

@section('title', 'Dashboard - Customer Portal')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="mb-1">Welcome back, {{ $customer->first_name }}!</h1>
        <p class="text-muted">Here's an overview of your account</p>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3 class="mb-0">{{ $vehicles->count() }}</h3>
            <p class="mb-0 text-muted"><i class="bi bi-car-front me-1"></i>Vehicles</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="border-left-color: #28a745;">
            <h3 class="mb-0">{{ $upcomingAppointments->count() }}</h3>
            <p class="mb-0 text-muted"><i class="bi bi-calendar-check me-1"></i>Upcoming</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="border-left-color: #17a2b8;">
            <h3 class="mb-0">{{ $visitCount }}</h3>
            <p class="mb-0 text-muted"><i class="bi bi-clock-history me-1"></i>Total Visits</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="border-left-color: #ffc107;">
            <h3 class="mb-0">${{ number_format($totalSpent, 2) }}</h3>
            <p class="mb-0 text-muted"><i class="bi bi-wallet2 me-1"></i>Total Spent</p>
        </div>
    </div>
</div>

<!-- Unpaid Invoices Alert -->
@if($unpaidInvoices->count() > 0)
<div class="alert alert-warning">
    <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Outstanding Balance</h6>
    <p class="mb-0">You have {{ $unpaidInvoices->count() }} unpaid invoice(s) totaling <strong>${{ number_format($unpaidInvoices->sum('total') - $unpaidInvoices->sum('paid'), 2) }}</strong></p>
    <a href="{{ route('portal.invoices') }}" class="btn btn-sm btn-warning mt-2">View Invoices</a>
</div>
@endif

<div class="row">
    <!-- Upcoming Appointments -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-check me-2"></i>Upcoming Appointments</span>
                <a href="{{ route('portal.book-appointment') }}" class="btn btn-sm btn-primary">Book New</a>
            </div>
            <div class="card-body">
                @if($upcomingAppointments->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($upcomingAppointments as $appointment)
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">{{ $appointment->service_type }}</h6>
                                    <p class="mb-1 text-muted small">{{ $appointment->vehicle->full_description ?? 'No vehicle' }}</p>
                                    <p class="mb-0 text-muted small">
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ $appointment->appointment_date->format('M d, Y') }} at
                                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                                    </p>
                                </div>
                                <span class="status-badge status-{{ $appointment->status }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-4">No upcoming appointments</p>
                    <div class="text-center">
                        <a href="{{ route('portal.book-appointment') }}" class="btn btn-primary">
                            <i class="bi bi-calendar-plus me-2"></i>Book Your First Appointment
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Invoices -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt me-2"></i>Recent Invoices</span>
                <a href="{{ route('portal.invoices') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                @if($recentInvoices->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentInvoices as $invoice)
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">{{ $invoice->invoice_number }}</h6>
                                    <small class="text-muted">{{ $invoice->invoice_date->format('M d, Y') }}</small>
                                </div>
                                <div class="text-end">
                                    <strong>${{ number_format($invoice->total, 2) }}</strong><br>
                                    <span class="status-badge status-{{ $invoice->payment_status }}">
                                        {{ ucfirst($invoice->payment_status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-4">No invoices yet</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- My Vehicles -->
@if($vehicles->count() > 0)
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-car-front me-2"></i>My Vehicles</span>
        <a href="{{ route('portal.vehicles') }}" class="btn btn-sm btn-primary">View All</a>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach($vehicles->take(3) as $vehicle)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $vehicle->full_description }}</h5>
                        <p class="card-text mb-1"><small class="text-muted">VIN: {{ $vehicle->vin }}</small></p>
                        <p class="card-text mb-1"><small class="text-muted">Mileage: {{ number_format($vehicle->mileage) }} mi</small></p>
                        @if($vehicle->license_plate)
                        <p class="card-text mb-0"><small class="text-muted">Plate: {{ $vehicle->license_plate }}</small></p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
