@extends('layouts.app')

@section('title', 'New Work Order')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">New Work Order</h1>
        <p class="text-muted mb-0">Document service work with photo annotations and AI assistance</p>
    </div>
    <a href="{{ route('work-orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Work Orders
    </a>
</div>

<!-- Customer & Vehicle Reference Card -->
<div class="alert alert-primary border-0 shadow-sm mb-4" style="border-left: 5px solid #0d6efd !important;">
    <div class="d-flex align-items-center mb-2">
        <h5 class="mb-0 me-3">
            <i class="bi bi-person-vcard-fill me-2"></i>Customer & Vehicle Reference
        </h5>
        <span class="badge bg-success">
            <i class="bi bi-bookmark-check-fill"></i> Service History Record
        </span>
    </div>
    <p class="mb-3 small text-muted">
        <i class="bi bi-info-circle-fill me-1"></i>
        This record will be permanently saved to the customer's service history for future reference and warranty tracking.
    </p>

    <div class="row">
        <!-- Vehicle Selection -->
        <div class="col-md-6 mb-3">
            <label for="vehicle_id" class="form-label fw-bold">
                <i class="bi bi-car-front-fill me-1"></i>Vehicle <span class="text-danger">*</span>
            </label>
            <select name="vehicle_id" id="vehicle_id" class="form-select form-select-lg @error('vehicle_id') is-invalid @enderror" required form="maintenanceForm">
                <option value="">Select Vehicle</option>
                @foreach($vehicles as $v)
                    <option value="{{ $v->id }}"
                            data-customer="{{ $v->customer->full_name ?? '' }}"
                            data-phone="{{ $v->customer->phone ?? '' }}"
                            data-email="{{ $v->customer->email ?? '' }}"
                            {{ (old('vehicle_id') ?? optional($vehicle)->id) == $v->id ? 'selected' : '' }}>
                        {{ $v->year }} {{ $v->make }} {{ $v->model }} - {{ $v->vin }}
                    </option>
                @endforeach
            </select>
            @error('vehicle_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div id="vehicleInfo" class="mt-2 p-2 bg-white rounded border" style="display: none;">
                <small class="d-block"><strong>VIN:</strong> <span id="displayVin"></span></small>
            </div>
        </div>

        <!-- Customer Information Display -->
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">
                <i class="bi bi-person-fill me-1"></i>Customer Information
            </label>
            <div id="customerInfo" class="p-3 bg-white rounded border">
                <p class="mb-1 text-muted small">Select a vehicle to view customer details</p>
            </div>
        </div>
    </div>
</div>

<!-- AI Tools Widget -->
@include('partials.ai-tools-widget')

<!-- Service Details Form -->
<form action="{{ route('work-orders.store') }}" method="POST" id="maintenanceForm">
    @csrf

<div class="row">
    <!-- Left Column: Form Fields -->
    <div class="col-lg-6">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="bi bi-tools me-2"></i>Service Details
                </h5>

                    <!-- Service Date -->
                    <div class="mb-3">
                        <label for="service_date" class="form-label">Service Date <span class="text-danger">*</span></label>
                        <input type="date" name="service_date" id="service_date" class="form-control @error('service_date') is-invalid @enderror" value="{{ old('service_date', date('Y-m-d')) }}" required>
                        @error('service_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Mileage -->
                    <div class="mb-3">
                        <label for="mileage" class="form-label">Mileage <span class="text-danger">*</span></label>
                        <input type="number" name="mileage" id="mileage" class="form-control @error('mileage') is-invalid @enderror" value="{{ old('mileage') }}" required>
                        @error('mileage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Service Type -->
                    <div class="mb-3">
                        <label for="service_type" class="form-label">Service Type <span class="text-danger">*</span></label>
                        <select name="service_type" id="service_type" class="form-select @error('service_type') is-invalid @enderror" required>
                            <option value="">Select Service Type</option>
                            @foreach(config('service_types') as $category => $services)
                                <optgroup label="{{ $category }}">
                                    @foreach($services as $service)
                                        <option value="{{ $service }}" {{ old('service_type') == $service ? 'selected' : '' }}>
                                            {{ $service }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <small class="text-muted">
                            <i class="bi bi-lightbulb"></i> Or use AI Labor & Parts tool above to get detailed service information
                        </small>
                        @error('service_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label for="status" class="form-label">Work Order Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="invoiced" {{ old('status') == 'invoiced' ? 'selected' : '' }}>Invoiced</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Assigned Technician -->
                    <div class="mb-3">
                        <label for="assigned_technician_id" class="form-label">Assign Technician</label>
                        <select name="assigned_technician_id" id="assigned_technician_id" class="form-select @error('assigned_technician_id') is-invalid @enderror">
                            <option value="">Select Technician...</option>
                            @foreach(\App\Models\User::where('role', 'technician')->where('is_active', true)->orderBy('name')->get() as $tech)
                                <option value="{{ $tech->id }}" {{ old('assigned_technician_id') == $tech->id ? 'selected' : '' }}>
                                    {{ $tech->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_technician_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Cost -->
                    <div class="mb-3">
                        <label for="cost" class="form-label">Cost <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="cost" id="cost" class="form-control @error('cost') is-invalid @enderror" value="{{ old('cost') }}" required>
                        </div>
                        @error('cost')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Technician -->
                    <div class="mb-3">
                        <label for="technician" class="form-label">Technician</label>
                        <input type="text" name="technician" id="technician" class="form-control @error('technician') is-invalid @enderror" value="{{ old('technician') }}">
                        @error('technician')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Next Service -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="next_service_date" class="form-label">Next Service Date</label>
                            <input type="date" name="next_service_date" id="next_service_date" class="form-control @error('next_service_date') is-invalid @enderror" value="{{ old('next_service_date') }}">
                            @error('next_service_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="next_service_mileage" class="form-label">Next Service Mileage</label>
                            <input type="number" name="next_service_mileage" id="next_service_mileage" class="form-control @error('next_service_mileage') is-invalid @enderror" value="{{ old('next_service_mileage') }}">
                            @error('next_service_mileage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="mb-3">
                        <label for="notes" class="form-label">Additional Notes</label>
                        <textarea name="notes" id="notes" rows="2" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save"></i> Save Maintenance Record
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Photo Annotation Tool -->
        <div class="col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-camera"></i> Visual Inspection Photos
                    </h5>

                    <!-- Quick Actions Toolbar -->
                    <div class="btn-group mb-3 w-100" role="group">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="uploadPhoto()">
                            <i class="bi bi-upload"></i> Upload
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="drawCircle()" id="circleBtn" disabled>
                            <i class="bi bi-circle"></i> Circle Issue
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="drawArrow()" id="arrowBtn" disabled>
                            <i class="bi bi-arrow-up-right"></i> Add Arrow
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-info" onclick="addText()" id="textBtn" disabled>
                            <i class="bi bi-fonts"></i> Add Label
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearCanvas()" id="clearBtn" disabled>
                            <i class="bi bi-eraser"></i> Clear
                        </button>
                    </div>

                    <!-- Canvas Container -->
                    <div class="border rounded mb-3" style="min-height: 400px; background: #f8f9fa;">
                        <canvas id="photoCanvas"></canvas>
                    </div>

                    <!-- Photo Management -->
                    <div class="d-flex gap-2 mb-3">
                        <button type="button" class="btn btn-success btn-sm" onclick="saveAnnotatedPhoto()" id="savePhotoBtn" disabled>
                            <i class="bi bi-check-circle"></i> Save Annotated Photo
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="undoAnnotation()" id="undoBtn" disabled>
                            <i class="bi bi-arrow-counterclockwise"></i> Undo
                        </button>
                    </div>

                    <!-- Saved Photos Preview -->
                    <div id="savedPhotos" class="row g-2"></div>

                    <!-- Hidden file input -->
                    <input type="file" id="photoInput" accept="image/*" style="display: none;" onchange="loadPhoto(event)">

                    <!-- Hidden inputs for photos -->
                    <div id="photoInputs"></div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Fabric.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.0/fabric.min.js"></script>

<script>
let canvas;
let currentImage = null;
let savedPhotos = [];
let historyStack = [];

// Initialize canvas
document.addEventListener('DOMContentLoaded', function() {
    canvas = new fabric.Canvas('photoCanvas', {
        width: 600,
        height: 400,
        backgroundColor: '#f8f9fa'
    });
});

function uploadPhoto() {
    document.getElementById('photoInput').click();
}

function loadPhoto(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            fabric.Image.fromURL(e.target.result, function(img) {
                canvas.clear();
                historyStack = [];

                // Scale image to fit canvas
                const scale = Math.min(
                    canvas.width / img.width,
                    canvas.height / img.height
                );

                img.scale(scale);
                img.set({
                    left: (canvas.width - img.width * scale) / 2,
                    top: (canvas.height - img.height * scale) / 2,
                    selectable: false
                });

                canvas.add(img);
                canvas.sendToBack(img);
                currentImage = img;

                // Enable buttons
                enableButtons();
                saveHistory();
            });
        };
        reader.readAsDataURL(file);
    }
}

function drawCircle() {
    if (!currentImage) return;

    const circle = new fabric.Circle({
        radius: 40,
        fill: 'transparent',
        stroke: 'red',
        strokeWidth: 3,
        left: canvas.width / 2 - 40,
        top: canvas.height / 2 - 40
    });

    canvas.add(circle);
    canvas.setActiveObject(circle);
    saveHistory();
}

function drawArrow() {
    if (!currentImage) return;

    const arrow = new fabric.Path('M 0 0 L 60 0 L 60 -10 L 80 10 L 60 30 L 60 20 L 0 20 Z', {
        fill: 'red',
        left: canvas.width / 2 - 40,
        top: canvas.height / 2 - 10,
        angle: 45
    });

    canvas.add(arrow);
    canvas.setActiveObject(arrow);
    saveHistory();
}

function addText() {
    if (!currentImage) return;

    const text = new fabric.IText('ISSUE', {
        left: canvas.width / 2,
        top: canvas.height / 2,
        fontSize: 20,
        fill: 'red',
        fontWeight: 'bold',
        backgroundColor: 'rgba(255, 255, 255, 0.8)',
        padding: 5
    });

    canvas.add(text);
    canvas.setActiveObject(text);
    saveHistory();
}

function clearCanvas() {
    if (!currentImage) return;

    if (confirm('Clear all annotations? This will keep the photo but remove all markings.')) {
        canvas.getObjects().forEach(obj => {
            if (obj !== currentImage) {
                canvas.remove(obj);
            }
        });
        saveHistory();
    }
}

function saveHistory() {
    historyStack.push(canvas.toJSON());
    document.getElementById('undoBtn').disabled = historyStack.length <= 1;
}

function undoAnnotation() {
    if (historyStack.length > 1) {
        historyStack.pop();
        const previousState = historyStack[historyStack.length - 1];
        canvas.loadFromJSON(previousState, function() {
            canvas.renderAll();
            currentImage = canvas.getObjects()[0];
        });
    }
}

function saveAnnotatedPhoto() {
    if (!currentImage) return;

    const dataURL = canvas.toDataURL({
        format: 'png',
        quality: 0.9
    });

    savedPhotos.push(dataURL);
    updateSavedPhotosDisplay();
    updatePhotoInputs();

    // Clear canvas for next photo
    canvas.clear();
    canvas.backgroundColor = '#f8f9fa';
    currentImage = null;
    historyStack = [];
    disableButtons();

    // Reset file input
    document.getElementById('photoInput').value = '';
}

function updateSavedPhotosDisplay() {
    const container = document.getElementById('savedPhotos');
    container.innerHTML = '';

    savedPhotos.forEach((photo, index) => {
        const col = document.createElement('div');
        col.className = 'col-md-4';
        col.innerHTML = `
            <div class="card">
                <img src="${photo}" class="card-img-top" alt="Photo ${index + 1}">
                <div class="card-body p-2">
                    <button type="button" class="btn btn-sm btn-danger w-100" onclick="removePhoto(${index})">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>
            </div>
        `;
        container.appendChild(col);
    });
}

function updatePhotoInputs() {
    const container = document.getElementById('photoInputs');
    container.innerHTML = '';

    savedPhotos.forEach((photo, index) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = `photos[${index}]`;
        input.value = photo;
        container.appendChild(input);
    });
}

function removePhoto(index) {
    if (confirm('Remove this photo?')) {
        savedPhotos.splice(index, 1);
        updateSavedPhotosDisplay();
        updatePhotoInputs();
    }
}

function enableButtons() {
    document.getElementById('circleBtn').disabled = false;
    document.getElementById('arrowBtn').disabled = false;
    document.getElementById('textBtn').disabled = false;
    document.getElementById('clearBtn').disabled = false;
    document.getElementById('savePhotoBtn').disabled = false;
}

function disableButtons() {
    document.getElementById('circleBtn').disabled = true;
    document.getElementById('arrowBtn').disabled = true;
    document.getElementById('textBtn').disabled = true;
    document.getElementById('clearBtn').disabled = true;
    document.getElementById('savePhotoBtn').disabled = true;
    document.getElementById('undoBtn').disabled = true;
}

// Customer & Vehicle Information Display
document.addEventListener('DOMContentLoaded', function() {
    const vehicleSelect = document.getElementById('vehicle_id');
    const customerInfoDiv = document.getElementById('customerInfo');
    const vehicleInfoDiv = document.getElementById('vehicleInfo');
    const displayVinSpan = document.getElementById('displayVin');

    function updateCustomerInfo() {
        const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];

        if (selectedOption && selectedOption.value) {
            const customerName = selectedOption.dataset.customer || 'N/A';
            const customerPhone = selectedOption.dataset.phone || 'N/A';
            const customerEmail = selectedOption.dataset.email || 'N/A';
            const vehicleText = selectedOption.text;
            const vinMatch = vehicleText.match(/- ([A-Z0-9]{17})$/);
            const vin = vinMatch ? vinMatch[1] : 'N/A';

            // Update customer info
            customerInfoDiv.innerHTML = `
                <div class="mb-2">
                    <i class="bi bi-person-fill text-primary me-2"></i>
                    <strong>Name:</strong> ${customerName}
                </div>
                <div class="mb-2">
                    <i class="bi bi-telephone-fill text-success me-2"></i>
                    <strong>Phone:</strong> <a href="tel:${customerPhone}">${customerPhone}</a>
                </div>
                <div>
                    <i class="bi bi-envelope-fill text-info me-2"></i>
                    <strong>Email:</strong> <a href="mailto:${customerEmail}">${customerEmail}</a>
                </div>
            `;

            // Update vehicle VIN
            if (vin !== 'N/A') {
                displayVinSpan.textContent = vin;
                vehicleInfoDiv.style.display = 'block';
            } else {
                vehicleInfoDiv.style.display = 'none';
            }
        } else {
            customerInfoDiv.innerHTML = '<p class="mb-1 text-muted small">Select a vehicle to view customer details</p>';
            vehicleInfoDiv.style.display = 'none';
        }
    }

    // Update on page load if vehicle is preselected
    if (vehicleSelect && vehicleSelect.value) {
        updateCustomerInfo();
    }

    // Update on vehicle change
    if (vehicleSelect) {
        vehicleSelect.addEventListener('change', updateCustomerInfo);
    }
});
</script>

<style>
.canvas-container {
    margin: 0 auto !important;
}
</style>
@endsection
