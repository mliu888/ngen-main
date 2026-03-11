@extends('layouts.app')

@section('title', 'Edit Technician')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-pencil"></i> Edit Technician</h1>
        <p class="text-muted mb-0">Update {{ $technician->name }}'s information</p>
    </div>
    <div>
        <a href="{{ route('technicians.show', $technician) }}" class="btn btn-outline-primary me-2">
            <i class="bi bi-eye"></i> View Profile
        </a>
        <a href="{{ route('technicians.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('technicians.update', $technician) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Personal Information -->
                    <h5 class="mb-3 pb-2 border-bottom">
                        <i class="bi bi-person-badge"></i> Personal Information
                    </h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $technician->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $technician->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $technician->phone) }}" placeholder="901-555-0123">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                            <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="">Select Role...</option>
                                <option value="technician" {{ old('role', $technician->role) == 'technician' ? 'selected' : '' }}>Technician</option>
                                <option value="service_advisor" {{ old('role', $technician->role) == 'service_advisor' ? 'selected' : '' }}>Service Advisor</option>
                                <option value="manager" {{ old('role', $technician->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                                <option value="admin" {{ old('role', $technician->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Security -->
                    <h5 class="mb-3 pb-2 border-bottom mt-4">
                        <i class="bi bi-shield-lock"></i> Security
                    </h5>

                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> Leave password fields empty to keep current password
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                                   minlength="8">
                            <small class="text-muted">Minimum 8 characters</small>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                                   minlength="8">
                        </div>
                    </div>

                    <!-- Payroll -->
                    <h5 class="mb-3 pb-2 border-bottom mt-4">
                        <i class="bi bi-cash-stack"></i> Payroll Information
                    </h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="hourly_rate" class="form-label">Hourly Rate</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" name="hourly_rate" id="hourly_rate"
                                       class="form-control @error('hourly_rate') is-invalid @enderror"
                                       value="{{ old('hourly_rate', $technician->hourly_rate) }}" placeholder="25.00">
                                <span class="input-group-text">/hr</span>
                            </div>
                            @error('hourly_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="is_active" class="form-label">Account Status</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                       {{ old('is_active', $technician->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active (can login and work)
                                </label>
                            </div>
                            @if(!$technician->is_active)
                                <small class="text-danger">This account is currently inactive</small>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Technician
                        </button>
                        <a href="{{ route('technicians.show', $technician) }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                        <button type="button" class="btn btn-outline-danger ms-auto" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Technician</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong>{{ $technician->name }}</strong>?</p>
                <p class="text-danger">This action cannot be undone. All time clock entries and work order assignments will be affected.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('technicians.destroy', $technician) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Technician</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
