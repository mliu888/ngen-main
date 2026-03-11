@extends('layouts.app')

@section('title', 'Work Order Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Work Order</h1>
        <p class="text-muted">{{ $maintenance->service_date->format('F d, Y') }}</p>
    </div>
    <div>
        <a href="{{ route('invoices.create', ['customer_id' => $maintenance->vehicle->customer_id, 'vehicle_id' => $maintenance->vehicle_id]) }}" class="btn btn-success me-2">
            <i class="bi bi-receipt"></i> Generate Invoice
        </a>
        <a href="{{ route('work-orders.edit', $maintenance) }}" class="btn btn-primary me-2">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('work-orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <!-- Service Details -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-wrench"></i> Service Details</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Vehicle:</dt>
                    <dd class="col-sm-8">
                        <a href="{{ route('vehicles.show', $maintenance->vehicle) }}" class="text-decoration-none">
                            {{ $maintenance->vehicle->year }} {{ $maintenance->vehicle->make }} {{ $maintenance->vehicle->model }}
                        </a>
                        <br>
                        <small class="text-muted">VIN: {{ $maintenance->vehicle->vin }}</small>
                    </dd>

                    <dt class="col-sm-4">Service Type:</dt>
                    <dd class="col-sm-8"><strong>{{ $maintenance->service_type }}</strong></dd>

                    <dt class="col-sm-4">Status:</dt>
                    <dd class="col-sm-8">
                        @php
                            $statusColors = [
                                'draft' => 'secondary',
                                'estimate' => 'info',
                                'pending_approval' => 'warning',
                                'approved' => 'success',
                                'in_progress' => 'primary',
                                'completed' => 'success',
                                'invoiced' => 'dark'
                            ];
                            $statusColor = $statusColors[$maintenance->status ?? 'pending'] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $statusColor }} fs-6">
                            {{ ucfirst(str_replace('_', ' ', $maintenance->status ?? 'pending')) }}
                        </span>
                    </dd>

                    <dt class="col-sm-4">Service Date:</dt>
                    <dd class="col-sm-8">{{ $maintenance->service_date->format('F d, Y') }}</dd>

                    <dt class="col-sm-4">Mileage:</dt>
                    <dd class="col-sm-8">{{ number_format($maintenance->mileage) }} miles</dd>

                    <dt class="col-sm-4">Cost:</dt>
                    <dd class="col-sm-8 text-success fw-bold">${{ number_format($maintenance->cost, 2) }}</dd>

                    <dt class="col-sm-4">Technician:</dt>
                    <dd class="col-sm-8">{{ $maintenance->technician ?? 'Not specified' }}</dd>

                    @if($maintenance->next_service_date || $maintenance->next_service_mileage)
                        <dt class="col-sm-4 pt-3 border-top">Next Service:</dt>
                        <dd class="col-sm-8 pt-3 border-top">
                            @if($maintenance->next_service_date)
                                <i class="bi bi-calendar"></i> {{ $maintenance->next_service_date->format('M d, Y') }}
                                <br>
                            @endif
                            @if($maintenance->next_service_mileage)
                                <i class="bi bi-speedometer2"></i> {{ number_format($maintenance->next_service_mileage) }} miles
                            @endif
                        </dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <!-- Description and Notes -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-file-text"></i> Description & Notes</h5>
            </div>
            <div class="card-body">
                <h6>Description:</h6>
                <p>{{ $maintenance->description }}</p>

                @if($maintenance->notes)
                    <h6 class="mt-4">Additional Notes:</h6>
                    <p class="text-muted">{{ $maintenance->notes }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Estimate Line Items -->
@include('partials.estimate-line-items', ['workOrder' => $maintenance])

<!-- Inspection Photos -->
@php
    $photos = json_decode($maintenance->photos, true) ?? [];
@endphp

@if(count($photos) > 0)
<div class="card shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">
            <i class="bi bi-camera"></i> Inspection Photos ({{ count($photos) }})
        </h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($photos as $index => $photo)
                <div class="col-md-4">
                    <div class="card">
                        <img src="{{ Storage::url($photo) }}" class="card-img-top" alt="Inspection Photo {{ $index + 1 }}" style="cursor: pointer;" onclick="viewFullImage('{{ Storage::url($photo) }}')">
                        <div class="card-body p-2 text-center">
                            <small class="text-muted">Photo {{ $index + 1 }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Delete Button -->
<div class="mt-4">
    <form action="{{ route('work-orders.destroy', $maintenance) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this work order? This action cannot be undone.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash"></i> Delete Work Order
        </button>
    </form>
</div>

<!-- Full Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Inspection Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="fullImage" src="" class="img-fluid" alt="Full size photo">
            </div>
        </div>
    </div>
</div>

<script>
function viewFullImage(url) {
    document.getElementById('fullImage').src = url;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>
@endsection
