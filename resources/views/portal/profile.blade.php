@extends('portal.layouts.app')

@section('title', 'Profile Settings - Customer Portal')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Profile Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person me-2"></i>Profile Information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('portal.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name', $customer->first_name) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name', $customer->last_name) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $customer->email) }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="tel" class="form-control" id="mobile" name="mobile" value="{{ old('mobile', $customer->mobile) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $customer->address) }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city" value="{{ old('city', $customer->city) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="state" class="form-label">State</label>
                            <input type="text" class="form-control" id="state" name="state" value="{{ old('state', $customer->state) }}" maxlength="2">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="zip_code" class="form-label">ZIP Code</label>
                            <input type="text" class="form-control" id="zip_code" name="zip_code" value="{{ old('zip_code', $customer->zip_code) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="preferred_contact_method" class="form-label">Preferred Contact Method</label>
                        <select class="form-select" id="preferred_contact_method" name="preferred_contact_method" required>
                            <option value="phone" {{ $customer->preferred_contact_method == 'phone' ? 'selected' : '' }}>Phone</option>
                            <option value="mobile" {{ $customer->preferred_contact_method == 'mobile' ? 'selected' : '' }}>Mobile</option>
                            <option value="email" {{ $customer->preferred_contact_method == 'email' ? 'selected' : '' }}>Email</option>
                        </select>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="marketing_consent" name="marketing_consent" {{ $customer->marketing_consent ? 'checked' : '' }}>
                        <label class="form-check-label" for="marketing_consent">
                            I agree to receive promotional emails and service reminders
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Update Profile
                    </button>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Change Password</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('portal.profile.change-password') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-shield-check me-2"></i>Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Account Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Customer Level:</strong> <span class="badge bg-warning">{{ ucfirst($customer->customer_level) }}</span></p>
                <p><strong>Member Since:</strong> {{ $customer->created_at->format('M d, Y') }}</p>
                <p class="mb-0"><strong>Customer ID:</strong> #{{ str_pad($customer->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
