@extends('layouts.app')

@section('title', 'Service Request Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-clipboard-check"></i> Service Request #{{ $serviceRequest->id }}</h1>
        <p class="text-muted mb-0">Submitted {{ $serviceRequest->created_at->format('M d, Y \a\t g:i A') }}</p>
    </div>
    <div>
        <a href="{{ route('service-requests.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <!-- Main Details Column -->
    <div class="col-lg-8">
        <!-- Customer Information -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person"></i> Customer Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="text-muted small">Name</label>
                        <p class="mb-0"><strong>{{ $serviceRequest->name }}</strong></p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-muted small">Email</label>
                        <p class="mb-0">
                            <a href="mailto:{{ $serviceRequest->email }}">{{ $serviceRequest->email }}</a>
                        </p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-muted small">Phone</label>
                        <p class="mb-0">
                            <a href="tel:{{ $serviceRequest->phone }}">{{ $serviceRequest->phone }}</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Information -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-car-front"></i> Vehicle Information</h5>
            </div>
            <div class="card-body">
                @if($serviceRequest->vehicle_year || $serviceRequest->vehicle_make || $serviceRequest->vehicle_model)
                    <div class="row">
                        <div class="col-md-4">
                            <label class="text-muted small">Year</label>
                            <p class="mb-0"><strong>{{ $serviceRequest->vehicle_year ?? 'N/A' }}</strong></p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">Make</label>
                            <p class="mb-0"><strong>{{ $serviceRequest->vehicle_make ?? 'N/A' }}</strong></p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">Model</label>
                            <p class="mb-0"><strong>{{ $serviceRequest->vehicle_model ?? 'N/A' }}</strong></p>
                        </div>
                    </div>
                @else
                    <p class="text-muted mb-0">No vehicle information provided</p>
                @endif
            </div>
        </div>

        <!-- Service Details -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-tools"></i> Service Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Service Type</label>
                        <p class="mb-0">
                            <span class="badge bg-secondary fs-6">{{ $serviceRequest->service_type }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Preferred Date</label>
                        <p class="mb-0">
                            @if($serviceRequest->preferred_date)
                                <strong>{{ $serviceRequest->preferred_date->format('l, M d, Y') }}</strong>
                            @else
                                <span class="text-muted">Not specified</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($serviceRequest->message)
                    <div class="mt-3">
                        <label class="text-muted small">Customer Message</label>
                        <div class="border rounded p-3 bg-light">
                            {{ $serviceRequest->message }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Admin Notes -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Admin Notes</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('service-requests.update-notes', $serviceRequest) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <textarea name="admin_notes" rows="5" class="form-control mb-3"
                              placeholder="Add internal notes about this service request...">{{ old('admin_notes', $serviceRequest->admin_notes) }}</textarea>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Notes
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar Column -->
    <div class="col-lg-4">
        <!-- Status Management -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-flag"></i> Status</h5>
            </div>
            <div class="card-body">
                @php
                    $statusColors = [
                        'queued'      => 'danger',
                        'pending'     => 'warning',
                        'contacted'   => 'info',
                        'scheduled'   => 'primary',
                        'assigned'    => 'dark',
                        'in_progress' => 'primary',
                        'completed'   => 'success',
                        'cancelled'   => 'secondary',
                    ];
                    $color = $statusColors[$serviceRequest->status] ?? 'secondary';
                    $label = $serviceRequest->status === 'queued'
                        ? 'Walk-In / Queued'
                        : ucfirst(str_replace('_', ' ', $serviceRequest->status));
                @endphp
                <div class="mb-3">
                    <label class="text-muted small">Current Status</label>
                    <div>
                        <span class="badge bg-{{ $color }} fs-6">{{ $label }}</span>
                    </div>
                    @if($serviceRequest->source === 'self_checkin')
                        <div class="mt-1">
                            <span class="badge" style="background:#fff0eb;color:#FF4C1C;border:1px solid #ffd0c0;">
                                <i class="bi bi-phone"></i> Walk-In Check-In
                            </span>
                        </div>
                        @if($serviceRequest->checked_in_at)
                        <small class="text-muted">Checked in {{ $serviceRequest->checked_in_at->diffForHumans() }}</small>
                        @endif
                    @endif
                </div>

                <form action="{{ route('service-requests.update-status', $serviceRequest) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <label class="form-label">Update Status</label>
                    <select name="status" class="form-select mb-3" required>
                        <option value="queued"      {{ $serviceRequest->status == 'queued'      ? 'selected' : '' }}>Walk-In / Queued</option>
                        <option value="pending"     {{ $serviceRequest->status == 'pending'     ? 'selected' : '' }}>Pending</option>
                        <option value="contacted"   {{ $serviceRequest->status == 'contacted'   ? 'selected' : '' }}>Contacted</option>
                        <option value="scheduled"   {{ $serviceRequest->status == 'scheduled'   ? 'selected' : '' }}>Scheduled</option>
                        <option value="assigned"    {{ $serviceRequest->status == 'assigned'    ? 'selected' : '' }}>Assigned</option>
                        <option value="in_progress" {{ $serviceRequest->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed"   {{ $serviceRequest->status == 'completed'   ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled"   {{ $serviceRequest->status == 'cancelled'   ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle"></i> Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="mailto:{{ $serviceRequest->email }}" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-envelope"></i> Send Email
                </a>
                <a href="tel:{{ $serviceRequest->phone }}" class="btn btn-outline-success w-100 mb-2">
                    <i class="bi bi-telephone"></i> Call Customer
                </a>
                @if($serviceRequest->vehicle_year && $serviceRequest->vehicle_make && $serviceRequest->vehicle_model)
                    <a href="{{ route('appointments.create', [
                        'name' => $serviceRequest->name,
                        'email' => $serviceRequest->email,
                        'phone' => $serviceRequest->phone,
                        'vehicle_year' => $serviceRequest->vehicle_year,
                        'vehicle_make' => $serviceRequest->vehicle_make,
                        'vehicle_model' => $serviceRequest->vehicle_model,
                        'service_type' => $serviceRequest->service_type,
                        'date' => $serviceRequest->preferred_date?->format('Y-m-d')
                    ]) }}" class="btn btn-outline-info w-100 mb-2">
                        <i class="bi bi-calendar-plus"></i> Create Appointment
                    </a>
                @endif
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="card shadow-sm border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Danger Zone</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-2">Permanently delete this service request</p>
                <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="bi bi-trash"></i> Delete Request
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this service request?</p>
                <p class="text-muted mb-0">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('service-requests.destroy', $serviceRequest) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Request</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
