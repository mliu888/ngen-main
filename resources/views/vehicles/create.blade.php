@extends('layouts.app')
@section('title', isset($vehicle) ? 'Edit Vehicle' : 'Register Vehicle')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-car-front me-2"></i>{{ isset($vehicle) ? 'Edit Vehicle' : 'Register New Vehicle' }}</h1>
</div>
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($vehicle) ? route('vehicles.update', $vehicle) : route('vehicles.store') }}" method="POST">
                    @csrf
                    @if(isset($vehicle)) @method('PUT') @endif
                    
                    <div class="mb-3">
                        <label class="form-label">Customer <span class="text-danger">*</span></label>
                        @if(isset($customer))
                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                            <input type="text" class="form-control" value="{{ $customer->full_name }}" readonly>
                        @else
                            <select name="customer_id" class="form-select" required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->id }}" {{ old('customer_id', $vehicle->customer_id ?? '') == $cust->id ? 'selected' : '' }}>
                                        {{ $cust->full_name }} - {{ $cust->phone }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">VIN (17 characters) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                            <input type="text" name="vin" id="vin" class="form-control text-uppercase" maxlength="17" value="{{ old('vin', $vehicle->vin ?? '') }}" placeholder="Enter 17-character VIN" required style="font-family: monospace; font-weight: bold;">
                            <button type="button" class="btn btn-primary" id="decodeVinBtn" style="background-color: var(--primary-color); border-color: var(--primary-color);">
                                <i class="bi bi-cpu"></i> Decode VIN
                            </button>
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> Enter the 17-character VIN and click "Decode VIN" to automatically populate vehicle details
                        </small>

                        <!-- VIN Decode Results Panel -->
                        <div id="vinDecodeResult" class="mt-3" style="display: none;">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <i class="bi bi-check-circle-fill me-2"></i>VIN Decoded Successfully
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <strong><i class="bi bi-info-circle text-primary me-1"></i> Manufacturer:</strong>
                                            <span id="decodedManufacturer" class="text-muted">-</span>
                                        </div>
                                        <div class="col-md-6">
                                            <strong><i class="bi bi-geo-alt text-primary me-1"></i> Plant Location:</strong>
                                            <span id="decodedPlant" class="text-muted">-</span>
                                        </div>
                                        <div class="col-md-6">
                                            <strong><i class="bi bi-ev-front text-primary me-1"></i> Engine:</strong>
                                            <span id="decodedEngine" class="text-muted">-</span>
                                        </div>
                                        <div class="col-md-6">
                                            <strong><i class="bi bi-fuel-pump text-primary me-1"></i> Fuel Type:</strong>
                                            <span id="decodedFuel" class="text-muted">-</span>
                                        </div>
                                        <div class="col-md-6">
                                            <strong><i class="bi bi-gear text-primary me-1"></i> Transmission:</strong>
                                            <span id="decodedTransmission" class="text-muted">-</span>
                                        </div>
                                        <div class="col-md-6">
                                            <strong><i class="bi bi-car-front-fill text-primary me-1"></i> Body Class:</strong>
                                            <span id="decodedBodyClass" class="text-muted">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Year <span class="text-danger">*</span></label>
                            <input type="number" name="year" id="vehicleYear" class="form-control" min="1900" max="{{ date('Y')+1 }}" value="{{ old('year', $vehicle->year ?? '') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Make <span class="text-danger">*</span></label>
                            <input list="makeList" name="make" id="vehicleMake" class="form-control" value="{{ old('make', $vehicle->make ?? '') }}" placeholder="Select or type make" required autocomplete="off">
                            <datalist id="makeList">
                                @foreach($makes as $make)
                                    <option value="{{ $make }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Model <span class="text-danger">*</span></label>
                            <input list="modelList" name="model" id="vehicleModel" class="form-control" value="{{ old('model', $vehicle->model ?? '') }}" placeholder="Select or type model" required autocomplete="off">
                            <datalist id="modelList">
                                @foreach($existingModels as $model)
                                    <option value="{{ $model }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Trim</label>
                            <input type="text" name="trim" class="form-control" value="{{ old('trim', $vehicle->trim ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Color</label>
                            <input type="text" name="color" class="form-control" value="{{ old('color', $vehicle->color ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">License Plate</label>
                            <input type="text" name="license_plate" class="form-control" value="{{ old('license_plate', $vehicle->license_plate ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Mileage <span class="text-danger">*</span></label>
                        <input type="number" name="mileage" class="form-control" value="{{ old('mileage', $vehicle->mileage ?? '') }}" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Front Tire Size</label>
                            <input type="text" name="tire_size_front" class="form-control" placeholder="e.g., 225/50R17" value="{{ old('tire_size_front', $vehicle->tire_size_front ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rear Tire Size</label>
                            <input type="text" name="tire_size_rear" class="form-control" placeholder="e.g., 225/50R17" value="{{ old('tire_size_rear', $vehicle->tire_size_rear ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $vehicle->notes ?? '') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            {{ isset($vehicle) ? 'Update Vehicle' : 'Register Vehicle' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* VIN Input Styling */
    #vin {
        letter-spacing: 2px;
        font-size: 1.1rem;
    }

    #vin:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        border-color: #0d6efd;
    }

    #vin.is-invalid {
        border-color: #dc3545;
        animation: shake 0.3s;
    }

    /* Decode Button Hover Effect */
    #decodeVinBtn {
        transition: all 0.3s ease;
    }

    #decodeVinBtn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    #decodeVinBtn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    /* VIN Decode Result Panel */
    #vinDecodeResult {
        display: none;
        animation: slideDown 0.3s ease-out;
    }

    #vinDecodeResult .card {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    #vinDecodeResult .card-header {
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    #vinDecodeResult .card-body strong {
        font-size: 0.9rem;
        display: inline-block;
        min-width: 140px;
    }

    #vinDecodeResult .card-body span {
        font-size: 0.95rem;
    }

    /* Auto-filled field highlight */
    .bg-success.bg-opacity-10 {
        transition: background-color 2s ease-out;
    }

    /* Alert animations */
    .alert {
        animation: slideInDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    /* Spinner color */
    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
        border-width: 0.15em;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-uppercase VIN as user types
    $('#vin').on('input', function() {
        this.value = this.value.toUpperCase();
        // Hide decode result if VIN changes
        $('#vinDecodeResult').slideUp();
    });

    // Decode VIN button click handler
    $('#decodeVinBtn').click(function() {
        const vin = $('#vin').val().trim();

        // Validate VIN length
        if (vin.length !== 17) {
            showNotification('VIN must be exactly 17 characters', 'warning');
            $('#vin').addClass('is-invalid');
            return;
        }

        // Validate VIN characters (no I, O, Q)
        if (!/^[A-HJ-NPR-Z0-9]{17}$/i.test(vin)) {
            showNotification('Invalid VIN format. VINs cannot contain I, O, or Q', 'warning');
            $('#vin').addClass('is-invalid');
            return;
        }

        $('#vin').removeClass('is-invalid');

        const btn = $(this);
        const originalHtml = btn.html();

        // Show loading state
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Decoding...');
        $('#vinDecodeResult').slideUp();

        // Make AJAX request
        $.ajax({
            url: '{{ route('vehicles.decode-vin') }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                vin: vin
            },
            success: function(data) {
                if (data.error) {
                    showNotification('VIN decode error: ' + data.error, 'danger');
                    return;
                }

                // Auto-fill form fields
                $('#vehicleYear').val(data.year !== 'N/A' ? data.year : '').addClass('bg-success bg-opacity-10');
                $('#vehicleMake').val(data.make !== 'N/A' ? data.make : '').addClass('bg-success bg-opacity-10');
                $('#vehicleModel').val(data.model !== 'N/A' ? data.model : '').addClass('bg-success bg-opacity-10');
                $('input[name="trim"]').val(data.trim !== 'N/A' ? data.trim : '');

                // Populate decoded info panel
                $('#decodedManufacturer').text(data.manufacturer || 'N/A');
                $('#decodedPlant').text(data.plant || 'N/A');
                $('#decodedEngine').text(data.engine || 'N/A');
                $('#decodedFuel').text(data.fuel_type || 'N/A');
                $('#decodedTransmission').text(data.transmission || 'N/A');
                $('#decodedBodyClass').text(data.body_class || 'N/A');

                // Show the results panel with animation
                $('#vinDecodeResult').slideDown('fast');

                // Flash the populated fields
                setTimeout(function() {
                    $('#vehicleYear, #vehicleMake, #vehicleModel').removeClass('bg-success bg-opacity-10');
                }, 2000);

                // Show success notification
                showNotification('VIN decoded successfully! Vehicle information has been auto-filled.', 'success');
            },
            error: function(xhr) {
                let errorMsg = 'Failed to decode VIN. Please verify the VIN is correct.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
                showNotification(errorMsg, 'danger');
            },
            complete: function() {
                btn.prop('disabled', false).html(originalHtml);
            }
        });
    });

    // Allow Enter key to trigger decode
    $('#vin').keypress(function(e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#decodeVinBtn').click();
        }
    });

    // Helper function to show notifications
    function showNotification(message, type) {
        const alertClass = `alert-${type}`;
        const iconClass = type === 'success' ? 'bi-check-circle-fill' :
                         type === 'warning' ? 'bi-exclamation-triangle-fill' :
                         'bi-x-circle-fill';

        const alert = $(`
            <div class="alert ${alertClass} alert-dismissible fade show mt-3" role="alert">
                <i class="bi ${iconClass} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);

        // Remove any existing alerts
        $('.alert').remove();

        // Insert after VIN input group
        $('#vin').closest('.mb-3').append(alert);

        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            alert.fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    }

    // Dependent dropdown: Update model options when make is selected
    $('#vehicleMake').on('input change', function() {
        const make = $(this).val().trim();

        // Clear the model field when make changes
        $('#vehicleModel').val('');

        if (!make) {
            // If no make selected, clear the model datalist
            $('#modelList').html('');
            return;
        }

        // Fetch models for the selected make
        $.ajax({
            url: '/api/vehicles/models-by-make',
            method: 'GET',
            data: { make: make },
            success: function(models) {
                // Clear and populate the model datalist
                const modelList = $('#modelList');
                modelList.html('');

                if (models.length > 0) {
                    models.forEach(function(model) {
                        modelList.append('<option value="' + model + '">');
                    });
                }
            },
            error: function(xhr) {
                console.error('Failed to fetch models:', xhr);
            }
        });
    });
});
</script>
@endpush
