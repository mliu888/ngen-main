@extends('layouts.app')

@section('title', 'Technician Profile')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="bi bi-person-badge"></i> {{ $technician->name }}
        </h1>
        <p class="text-muted mb-0">
            <span class="badge bg-{{ $technician->is_active ? 'success' : 'secondary' }}">
                {{ $technician->is_active ? 'Active' : 'Inactive' }}
            </span>
            <span class="badge bg-primary ms-2">{{ ucwords(str_replace('_', ' ', $technician->role)) }}</span>
        </p>
    </div>
    <div>
        <a href="{{ route('technicians.edit', $technician) }}" class="btn btn-primary me-2">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('technicians.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-5 border-primary">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Work Orders</h6>
                <h3 class="mb-0">{{ $stats['total_work_orders'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-5 border-warning">
            <div class="card-body">
                <h6 class="text-muted mb-2">Active Work Orders</h6>
                <h3 class="mb-0">{{ $stats['active_work_orders'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-5 border-success">
            <div class="card-body">
                <h6 class="text-muted mb-2">Completed Today</h6>
                <h3 class="mb-0">{{ $stats['completed_today'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-5 border-info">
            <div class="card-body">
                <h6 class="text-muted mb-2">Hours This Week</h6>
                <h3 class="mb-0">{{ $stats['hours_this_week'] }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Personal Information -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person"></i> Personal Information</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Email:</dt>
                    <dd class="col-sm-7">{{ $technician->email }}</dd>

                    <dt class="col-sm-5">Phone:</dt>
                    <dd class="col-sm-7">{{ $technician->phone ?? 'N/A' }}</dd>

                    <dt class="col-sm-5">Role:</dt>
                    <dd class="col-sm-7">
                        <span class="badge bg-primary">{{ ucwords(str_replace('_', ' ', $technician->role)) }}</span>
                    </dd>

                    <dt class="col-sm-5">Hourly Rate:</dt>
                    <dd class="col-sm-7">
                        @if($technician->hourly_rate)
                            <strong>${{ number_format($technician->hourly_rate, 2) }}/hr</strong>
                        @else
                            N/A
                        @endif
                    </dd>

                    <dt class="col-sm-5">Status:</dt>
                    <dd class="col-sm-7">
                        @if($technician->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </dd>

                    <dt class="col-sm-5">Member Since:</dt>
                    <dd class="col-sm-7">{{ $technician->created_at->format('M d, Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <!-- This Week Summary -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-calendar-week"></i> This Week Summary</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h6 class="text-muted mb-2">Hours Worked</h6>
                            <h2 class="mb-0">{{ $stats['hours_this_week'] }} <small class="text-muted fs-6">hours</small></h2>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h6 class="text-muted mb-2">Earnings</h6>
                            <h2 class="mb-0 text-success">${{ number_format($stats['earnings_this_week'], 2) }}</h2>
                        </div>
                    </div>
                </div>

                @if($technician->isClockedIn())
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-clock"></i> Currently clocked in since {{ $technician->currentClockEntry->clock_in->format('g:i A') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Assigned Work Orders -->
<div class="card shadow-sm mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-tools"></i> Assigned Work Orders</h5>
    </div>
    <div class="card-body">
        @if($technician->assignedWorkOrders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>WO#</th>
                            <th>Vehicle</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($technician->assignedWorkOrders->take(10) as $wo)
                        <tr>
                            <td><strong>WO-{{ str_pad($wo->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $wo->vehicle->year }} {{ $wo->vehicle->make }} {{ $wo->vehicle->model }}</td>
                            <td>{{ $wo->vehicle->customer->full_name }}</td>
                            <td>{{ $wo->service_type }}</td>
                            <td>
                                @php
                                    $statusColors = ['pending' => 'warning', 'in_progress' => 'info', 'completed' => 'success', 'invoiced' => 'primary'];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$wo->status] ?? 'secondary' }}">
                                    {{ ucfirst(str_replace('_', ' ', $wo->status)) }}
                                </span>
                            </td>
                            <td>{{ $wo->service_date->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('work-orders.show', $wo) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($technician->assignedWorkOrders->count() > 10)
                <p class="text-muted text-center mb-0">Showing 10 of {{ $technician->assignedWorkOrders->count() }} work orders</p>
            @endif
        @else
            <p class="text-muted text-center mb-0">No work orders assigned yet</p>
        @endif
    </div>
</div>

<!-- Recent Time Clock Entries -->
<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Time Clock Entries</h5>
    </div>
    <div class="card-body">
        @if($technician->timeClockEntries->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Duration</th>
                            <th>Earnings</th>
                            <th>Work Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($technician->timeClockEntries as $entry)
                        <tr>
                            <td>{{ $entry->clock_in->format('M d, Y') }}</td>
                            <td>{{ $entry->clock_in->format('g:i A') }}</td>
                            <td>
                                @if($entry->clock_out)
                                    {{ $entry->clock_out->format('g:i A') }}
                                @else
                                    <span class="badge bg-info">Active</span>
                                @endif
                            </td>
                            <td>{{ $entry->duration }}</td>
                            <td class="text-success">${{ number_format($entry->pay_amount ?? 0, 2) }}</td>
                            <td>
                                @if($entry->workOrder)
                                    <a href="{{ route('work-orders.show', $entry->workOrder) }}" class="text-decoration-none">
                                        WO-{{ str_pad($entry->workOrder->id, 4, '0', STR_PAD_LEFT) }}
                                    </a>
                                @else
                                    <span class="text-muted">General</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center mb-0">No time clock entries yet</p>
        @endif
    </div>
</div>
@endsection
