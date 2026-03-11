@extends('layouts.app')

@section('title', 'Work Orders')

@section('content')
@include('partials.workflow-breadcrumb', ['currentStep' => 4])

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Work Orders</h1>
        <p class="text-muted">Service history with photo documentation</p>
    </div>
    <a href="{{ route('work-orders.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> New Work Order
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Vehicle</th>
                        <th>Service Type</th>
                        <th>Status</th>
                        <th>Mileage</th>
                        <th>Cost</th>
                        <th>Technician</th>
                        <th>Photos</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                        <tr>
                            <td>{{ $record->service_date->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('vehicles.show', $record->vehicle) }}" class="text-decoration-none">
                                    {{ $record->vehicle->year }} {{ $record->vehicle->make }} {{ $record->vehicle->model }}
                                </a>
                                <br>
                                <small class="text-muted">{{ $record->vehicle->vin }}</small>
                            </td>
                            <td>
                                <strong>{{ $record->service_type }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($record->description, 50) }}</small>
                            </td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'in_progress' => 'info',
                                        'completed' => 'success',
                                        'invoiced' => 'primary'
                                    ];
                                    $statusColor = $statusColors[$record->status ?? 'pending'] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $statusColor }}">
                                    {{ ucfirst(str_replace('_', ' ', $record->status ?? 'pending')) }}
                                </span>
                            </td>
                            <td>{{ number_format($record->mileage) }} mi</td>
                            <td>${{ number_format($record->cost, 2) }}</td>
                            <td>{{ $record->technician ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $photos = json_decode($record->photos, true) ?? [];
                                @endphp
                                @if(count($photos) > 0)
                                    <span class="badge bg-info">
                                        <i class="bi bi-camera"></i> {{ count($photos) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('work-orders.show', $record) }}" class="btn btn-outline-primary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('work-orders.edit', $record) }}" class="btn btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('work-orders.destroy', $record) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this work order?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                No work orders found.
                                <br>
                                <a href="{{ route('work-orders.create') }}" class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-circle"></i> Create First Work Order
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
            <div class="mt-4">
                {{ $records->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
