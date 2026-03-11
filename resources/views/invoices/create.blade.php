@extends('layouts.app')
@section('content')
<div class="page-header">
    <h1>Create Invoice</h1>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Customer <span class="text-danger">*</span></label>
                @if(isset($customer))
                    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                    <input type="text" class="form-control" value="{{ $customer->full_name }}" readonly>
                @else
                    <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" id="invoiceCustomerSelect" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                                {{ $cust->full_name }} - {{ $cust->phone }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>
            <div class="mb-3">
                <label>Vehicle (Optional)</label>
                @if(isset($vehicle))
                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                    <input type="text" class="form-control" value="{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}" readonly>
                @else
                    <select name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" id="invoiceVehicleSelect">
                        <option value="">Select Vehicle</option>
                        @foreach($vehicles as $veh)
                            <option value="{{ $veh->id }}" data-customer-id="{{ $veh->customer_id }}" {{ old('vehicle_id') == $veh->id ? 'selected' : '' }}>
                                {{ $veh->year }} {{ $veh->make }} {{ $veh->model }} ({{ $veh->customer->full_name }})
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>
            <div class="mb-3">
                <label>Invoice Date <span class="text-danger">*</span></label>
                <input type="date" name="invoice_date" class="form-control @error('invoice_date') is-invalid @enderror" value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                @error('invoice_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Due Date</label>
                <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date') }}">
                @error('due_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Notes</label>
                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Create Invoice</button>
            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
