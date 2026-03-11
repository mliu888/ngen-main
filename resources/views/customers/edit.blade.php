@extends('layouts.app')

@section('title', isset($customer) ? 'Edit Customer' : 'Add New Customer')

@section('content')
<div class="page-header">
    <h1>
        <i class="bi bi-person-plus me-2"></i>
        {{ isset($customer) ? 'Edit Customer' : 'Add New Customer' }}
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Customers</a></li>
            <li class="breadcrumb-item active">{{ isset($customer) ? 'Edit' : 'Create' }}</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <strong>Customer Information</strong>
            </div>
            <div class="card-body">
                <form action="{{ isset($customer) ? route('customers.update', $customer) : route('customers.store') }}" method="POST">
                    @csrf
                    @if(isset($customer))
                        @method('PUT')
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                   id="first_name" name="first_name" 
                                   value="{{ old('first_name', $customer->first_name ?? '') }}" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                   id="last_name" name="last_name" 
                                   value="{{ old('last_name', $customer->last_name ?? '') }}" required>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" 
                                   value="{{ old('email', $customer->email ?? '') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" 
                                   value="{{ old('phone', $customer->phone ?? '') }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="tel" class="form-control @error('mobile') is-invalid @enderror" 
                                   id="mobile" name="mobile" 
                                   value="{{ old('mobile', $customer->mobile ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" 
                               id="address" name="address" 
                               value="{{ old('address', $customer->address ?? '') }}">
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                   id="city" name="city" 
                                   value="{{ old('city', $customer->city ?? 'Memphis') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="state" class="form-label">State</label>
                            <input type="text" class="form-control @error('state') is-invalid @enderror" 
                                   id="state" name="state" maxlength="2"
                                   value="{{ old('state', $customer->state ?? 'TN') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="zip_code" class="form-label">ZIP Code</label>
                            <input type="text" class="form-control @error('zip_code') is-invalid @enderror" 
                                   id="zip_code" name="zip_code" 
                                   value="{{ old('zip_code', $customer->zip_code ?? '') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="customer_type" class="form-label">Customer Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('customer_type') is-invalid @enderror" id="customer_type" name="customer_type" required>
                                <option value="individual" {{ old('customer_type', $customer->customer_type ?? 'individual') == 'individual' ? 'selected' : '' }}>Individual</option>
                                <option value="business" {{ old('customer_type', $customer->customer_type ?? '') == 'business' ? 'selected' : '' }}>Business</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="customer_level" class="form-label">Customer Level <span class="text-danger">*</span></label>
                            <select class="form-select @error('customer_level') is-invalid @enderror" id="customer_level" name="customer_level" required>
                                <option value="regular" {{ old('customer_level', $customer->customer_level ?? 'regular') == 'regular' ? 'selected' : '' }}>Regular</option>
                                <option value="preferred" {{ old('customer_level', $customer->customer_level ?? '') == 'preferred' ? 'selected' : '' }}>Preferred (5% discount)</option>
                                <option value="vip" {{ old('customer_level', $customer->customer_level ?? '') == 'vip' ? 'selected' : '' }}>VIP (10% discount)</option>
                                <option value="commercial" {{ old('customer_level', $customer->customer_level ?? '') == 'commercial' ? 'selected' : '' }}>Commercial (15% discount)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="preferred_contact_method" class="form-label">Preferred Contact Method</label>
                            <select class="form-select" id="preferred_contact_method" name="preferred_contact_method">
                                <option value="phone" {{ old('preferred_contact_method', $customer->preferred_contact_method ?? 'phone') == 'phone' ? 'selected' : '' }}>Phone</option>
                                <option value="mobile" {{ old('preferred_contact_method', $customer->preferred_contact_method ?? '') == 'mobile' ? 'selected' : '' }}>Mobile</option>
                                <option value="email" {{ old('preferred_contact_method', $customer->preferred_contact_method ?? '') == 'email' ? 'selected' : '' }}>Email</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="marketing_consent" name="marketing_consent" value="1"
                                       {{ old('marketing_consent', $customer->marketing_consent ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="marketing_consent">
                                    Marketing consent (email/SMS notifications)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $customer->notes ?? '') }}</textarea>
                        <small class="text-muted">Internal notes about this customer</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>{{ isset($customer) ? 'Update Customer' : 'Create Customer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
