{{-- FILE: vehicles/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Vehicles')

@section('content')
@include('partials.workflow-breadcrumb', ['currentStep' => 3])

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-car-front me-2"></i>Vehicles</h1>
        </div>
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Register New Vehicle
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('vehicles.index') }}" method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by VIN, plate, make, or model" value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <input type="text" name="customer_id" class="form-control" placeholder="Customer ID" value="{{ request('customer_id') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">{{ $vehicles->total() }} vehicle(s) found</div>
    <div class="card-body">
        @if($vehicles->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Vehicle</th>
                        <th>VIN</th>
                        <th>Owner</th>
                        <th>Mileage</th>
                        <th>License Plate</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vehicles as $vehicle)
                    <tr>
                        <td><strong>{{ $vehicle->full_description }}</strong></td>
                        <td><small>{{ $vehicle->vin }}</small></td>
                        <td>{{ $vehicle->customer->full_name }}</td>
                        <td>{{ number_format($vehicle->mileage) }} mi</td>
                        <td>{{ $vehicle->license_plate ?? 'N/A' }}</td>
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
        {{ $vehicles->links() }}
        @else
        <p class="text-center text-muted py-5">No vehicles found</p>
        @endif
    </div>
</div>
@endsection
