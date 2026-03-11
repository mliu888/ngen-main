@extends('layouts.app')

@section('title', 'Customer Details - ' . $customer->full_name)

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-person me-2"></i>{{ $customer->full_name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Customers</a></li>
                    <li class="breadcrumb-item active">{{ $customer->full_name }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-secondary me-2">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <a href="{{ route('vehicles.create', ['customer_id' => $customer->id]) }}" class="btn btn-primary me-2">
                <i class="bi bi-plus-circle me-1"></i>Add Vehicle
            </a>
            <a href="{{ route('appointments.create', ['customer_id' => $customer->id]) }}" class="btn btn-success">
                <i class="bi bi-calendar-plus me-1"></i>New Appointment
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Customer Info -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <strong>Customer Information</strong>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Contact</h6>
                    <p class="mb-1"><i class="bi bi-telephone me-2"></i>{{ $customer->phone }}</p>
                    @if($customer->mobile)
                        <p class="mb-1"><i class="bi bi-phone me-2"></i>{{ $customer->mobile }}</p>
                    @endif
                    @if($customer->email)
                        <p class="mb-1"><i class="bi bi-envelope me-2"></i>{{ $customer->email }}</p>
                    @endif
                </div>

                @if($customer->address)
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Address</h6>
                    <p class="mb-0">
                        {{ $customer->address }}<br>
                        {{ $customer->city }}, {{ $customer->state }} {{ $customer->zip_code }}
                    </p>
                </div>
                @endif

                <div class="mb-3">
                    <h6 class="text-muted mb-1">Customer Type</h6>
                    <span class="badge bg-secondary">{{ ucfirst($customer->customer_type) }}</span>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted mb-1">Customer Level</h6>
                    <span class="badge bg-warning">{{ ucfirst($customer->customer_level) }}</span>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted mb-1">Preferred Contact</h6>
                    <p>{{ ucfirst($customer->preferred_contact_method) }}</p>
                </div>

                @if($customer->notes)
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Notes</h6>
                    <p class="small">{{ $customer->notes }}</p>
                </div>
                @endif

                <div class="mb-0">
                    <h6 class="text-muted mb-1">Customer Since</h6>
                    <p>{{ $customer->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Customer Stats -->
        <div class="card mt-3">
            <div class="card-header">
                <strong>Statistics</strong>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Total Spent</h6>
                    <h4 class="mb-0">${{ number_format($totalSpent, 2) }}</h4>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Total Visits</h6>
                    <h4 class="mb-0">{{ $visitCount }}</h4>
                </div>
                @if($lastVisit)
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Last Visit</h6>
                    <p class="mb-0">{{ $lastVisit->format('M d, Y') }}</p>
                </div>
                @endif
                <div class="mb-0">
                    <h6 class="text-muted mb-1">Lifetime Value</h6>
                    <h4 class="mb-0 text-success">${{ number_format($lifetimeValue['estimated_lifetime_value'], 2) }}</h4>
                    <small class="text-muted">Estimated</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Vehicles and Activity -->
    <div class="col-lg-8">
        <!-- Vehicles -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-car-front me-2"></i>Vehicles ({{ $customer->vehicles->count() }})</strong>
                <a href="{{ route('vehicles.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Add Vehicle
                </a>
            </div>
            <div class="card-body">
                @if($customer->vehicles->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Vehicle</th>
                                    <th>VIN</th>
                                    <th>Mileage</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customer->vehicles as $vehicle)
                                <tr>
                                    <td>
                                        <strong>{{ $vehicle->full_description }}</strong><br>
                                        <small class="text-muted">{{ $vehicle->license_plate ?? 'No plate' }}</small>
                                    </td>
                                    <td><small>{{ $vehicle->vin }}</small></td>
                                    <td>{{ number_format($vehicle->mileage) }} mi</td>
                                    <td>
                                        <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No vehicles registered</p>
                @endif
            </div>
        </div>

        <!-- Recent Invoices -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-receipt me-2"></i>Recent Invoices</strong>
                <a href="{{ route('invoices.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>New Invoice
                </a>
            </div>
            <div class="card-body">
                @if($customer->invoices->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customer->invoices->take(10) as $invoice)
                                <tr>
                                    <td><strong>{{ $invoice->invoice_number }}</strong></td>
                                    <td>{{ $invoice->invoice_date->format('M d, Y') }}</td>
                                    <td>{{ $invoice->vehicle->full_description ?? 'N/A' }}</td>
                                    <td>${{ number_format($invoice->total, 2) }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $invoice->payment_status }}">
                                            {{ ucfirst($invoice->payment_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No invoices yet</p>
                @endif
            </div>
        </div>

        <!-- Upcoming Appointments -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-calendar-check me-2"></i>Upcoming Appointments</strong>
                <a href="{{ route('appointments.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle me-1"></i>Schedule
                </a>
            </div>
            <div class="card-body">
                @if($customer->appointments->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($customer->appointments as $appointment)
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="mb-1">{{ $appointment->service_type }}</h6>
                                    <p class="mb-1 text-muted small">
                                        {{ $appointment->vehicle->full_description ?? 'No vehicle' }}
                                    </p>
                                    <p class="mb-0 text-muted small">
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ $appointment->appointment_date->format('M d, Y') }} at 
                                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                                    </p>
                                </div>
                                <div>
                                    <span class="status-badge status-{{ $appointment->status }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-4">No upcoming appointments</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
