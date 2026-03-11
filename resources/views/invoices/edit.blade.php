@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-receipt me-2"></i>Edit Invoice {{ $invoice->invoice_number }}</h1>
        <p class="text-muted mb-0">
            Customer: {{ $invoice->customer->full_name }} |
            @if($invoice->vehicle)
                Vehicle: {{ $invoice->vehicle->year }} {{ $invoice->vehicle->make }} {{ $invoice->vehicle->model }}
            @endif
        </p>
    </div>
</div>

<!-- AI Tools Widget -->
@include('partials.ai-tools-widget')

<!-- AI-Powered Labor Estimator Tool -->
@if($invoice->vehicle)
<div class="card mb-4 border-0 shadow-sm" style="border-left: 5px solid #0d6efd !important;">
    <div class="card-header bg-primary bg-gradient text-white">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-cpu-fill me-2"></i>AI Labor Hour Estimator
                <span class="badge bg-light text-primary ms-2">SMART</span>
            </h5>
            <small class="opacity-75">
                <i class="bi bi-info-circle me-1"></i>Powered by automotive database
            </small>
        </div>
    </div>
    <div class="card-body bg-light">
        <!-- Vehicle Info Bar -->
        <div class="alert alert-primary border-0 mb-3" style="background-color: rgba(13, 110, 253, 0.1);">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <strong><i class="bi bi-car-front-fill me-2"></i>Target Vehicle:</strong>
                    <span class="ms-2">{{ $invoice->vehicle->year }} {{ $invoice->vehicle->make }} {{ $invoice->vehicle->model }}</span>
                    @if($invoice->vehicle->trim)
                        <span class="text-muted">- {{ $invoice->vehicle->trim }}</span>
                    @endif
                </div>
                <div class="col-md-4 text-end">
                    <small class="text-muted">
                        <i class="bi bi-speedometer2 me-1"></i>{{ number_format($invoice->vehicle->mileage) }} miles
                    </small>
                </div>
            </div>
        </div>

        <!-- Labor Rate Configuration -->
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="form-label fw-bold">
                    <i class="bi bi-tools me-1"></i>Service Task Description
                </label>
                <input type="text" id="laborTask" class="form-control form-control-lg"
                       placeholder="e.g., Oil Change, Front Brake Pads & Rotors, Timing Belt Replacement, etc.">
                <small class="text-muted">
                    <i class="bi bi-lightbulb me-1"></i>Try: "brake pads", "oil change", "transmission fluid", "spark plugs"
                </small>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">
                    <i class="bi bi-currency-dollar me-1"></i>Shop Labor Rate
                </label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text">$</span>
                    <input type="number" id="laborRate" class="form-control" value="95" min="50" max="200" step="5">
                    <span class="input-group-text">/hr</span>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="d-grid gap-2">
            <button type="button" class="btn btn-primary btn-lg" id="estimateLaborBtn">
                <i class="bi bi-calculator-fill me-2"></i>Calculate Labor Estimate
                <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </div>

        <!-- Results Panel -->
        <div id="laborEstimateResult" class="mt-4" style="display: none;"></div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">Add Items</div>
    <div class="card-body">
        <form action="{{ route('invoices.add-item', $invoice) }}" method="POST" id="addItemForm">
            @csrf
            <div class="mb-3">
                <label class="form-label">Quick Select from Inventory</label>
                <select class="form-select" id="inventoryQuickSelect">
                    <option value="">-- Select from inventory to auto-fill --</option>
                    @foreach($inventoryItems as $item)
                        <option value="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-price="{{ $item->price }}"
                                data-category="{{ $item->category }}"
                                data-stock="{{ $item->quantity }}">
                            {{ $item->name }} - ${{ number_format($item->price, 2) }} (Stock: {{ $item->quantity }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select name="item_type" id="itemType" class="form-select">
                        <option value="service">Service</option>
                        <option value="part">Part</option>
                        <option value="tire">Tire</option>
                        <option value="labor">Labor</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" id="itemDescription" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Qty</label>
                    <input type="number" name="quantity" id="itemQuantity" class="form-control" value="1" min="1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="unit_price" id="itemPrice" class="form-control" min="0" required>
                </div>
            </div>
            <input type="hidden" name="inventory_item_id" id="inventoryItemId">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Item
            </button>
        </form>
    </div>
</div>
<div class="card mt-3">
    <div class="card-header">Current Items</div>
    <div class="card-body">
        @if($invoice->items->count() > 0)
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr>
                    <td><span class="badge bg-secondary">{{ ucfirst($item->item_type) }}</span></td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td>${{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="4" class="text-end">Subtotal:</th>
                    <th>${{ number_format($invoice->subtotal, 2) }}</th>
                </tr>
                <tr class="table-light">
                    <th colspan="4" class="text-end">Tax:</th>
                    <th>${{ number_format($invoice->tax, 2) }}</th>
                </tr>
                <tr class="table-primary">
                    <th colspan="4" class="text-end">Total:</th>
                    <th>${{ number_format($invoice->total, 2) }}</th>
                </tr>
            </tfoot>
        </table>
        @else
        <p class="text-muted">No items added yet.</p>
        @endif
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary">
        <i class="bi bi-eye"></i> View Invoice
    </a>
    <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Invoices
    </a>
</div>
@endsection

@push('styles')
<style>
    /* Slide Down Animation for Results */
    .animate-slide-down {
        animation: slideDown 0.5s ease-out;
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

    /* Card Hover Effects */
    .card.border-success {
        transition: all 0.3s ease;
    }

    .card.border-success:hover {
        box-shadow: 0 8px 20px rgba(25, 135, 84, 0.2) !important;
    }

    /* Metric Cards Hover */
    .bg-primary.bg-opacity-10,
    .bg-success.bg-opacity-10,
    .bg-warning.bg-opacity-10 {
        transition: all 0.3s ease;
        cursor: default;
    }

    .bg-primary.bg-opacity-10:hover {
        background-color: rgba(13, 110, 253, 0.15) !important;
        transform: translateY(-2px);
    }

    .bg-success.bg-opacity-10:hover {
        background-color: rgba(25, 135, 84, 0.15) !important;
        transform: translateY(-2px);
    }

    .bg-warning.bg-opacity-10:hover {
        background-color: rgba(255, 193, 7, 0.15) !important;
        transform: translateY(-2px);
    }

    /* Button Transitions */
    #estimateLaborBtn {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    #estimateLaborBtn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.3);
    }

    #estimateLaborBtn:active:not(:disabled) {
        transform: translateY(0);
    }

    #estimateLaborBtn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    #estimateLaborBtn:hover::before {
        width: 300px;
        height: 300px;
    }

    /* Loading State */
    #estimateLaborBtn:disabled {
        cursor: not-allowed;
        opacity: 0.7;
    }

    /* Input Focus States */
    #laborTask:focus,
    #laborRate:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        border-color: #0d6efd;
    }

    /* Part Cards */
    .card.border-0.bg-light {
        transition: all 0.2s ease;
    }

    .card.border-0.bg-light:hover {
        background-color: #f8f9fa !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    /* Badge Animations */
    .badge {
        transition: all 0.2s ease;
    }

    .badge.bg-light.text-primary:hover {
        transform: scale(1.05);
    }

    /* Alert Fade In */
    .alert.position-fixed {
        animation: slideInTop 0.4s ease-out;
    }

    @keyframes slideInTop {
        from {
            transform: translate(-50%, -100%);
            opacity: 0;
        }
        to {
            transform: translate(-50%, 0);
            opacity: 1;
        }
    }

    /* Form Flash Effect */
    #addItemForm {
        transition: background-color 0.5s ease;
    }

    /* Spinner Animation */
    .spinner-border {
        animation: spinner-border 0.75s linear infinite;
    }

    /* Number Input Arrows */
    #laborRate::-webkit-inner-spin-button,
    #laborRate::-webkit-outer-spin-button {
        opacity: 1;
        cursor: pointer;
    }

    /* Smooth Scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Custom Badge Pulse */
    .badge.bg-info {
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }

    /* Part Quick Add Button Hover */
    .btn-outline-primary {
        transition: all 0.2s ease;
    }

    .btn-outline-primary:hover {
        transform: scale(1.05);
    }

    /* Vehicle Info Bar */
    .alert.alert-primary {
        transition: all 0.3s ease;
    }

    .alert.alert-primary:hover {
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.1);
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Save labor rate to localStorage
    $('#laborRate').on('change', function() {
        localStorage.setItem('shopLaborRate', $(this).val());
    });

    // Load saved labor rate
    const savedRate = localStorage.getItem('shopLaborRate');
    if (savedRate) {
        $('#laborRate').val(savedRate);
    }

    // Enter key support
    $('#laborTask').keypress(function(e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#estimateLaborBtn').click();
        }
    });

    // Labor Estimator
    $('#estimateLaborBtn').click(function() {
        const task = $('#laborTask').val().trim();
        const vehicleId = {{ $invoice->vehicle ? $invoice->vehicle->id : 'null' }};
        const laborRate = parseFloat($('#laborRate').val()) || 95;

        if (!task) {
            showNotification('Please enter a service task description', 'warning');
            $('#laborTask').focus();
            return;
        }

        if (!vehicleId) {
            showNotification('No vehicle assigned to this invoice', 'danger');
            return;
        }

        const btn = $(this);
        const originalHtml = btn.html();

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Calculating estimate...');
        $('#laborEstimateResult').slideUp('fast');

        $.ajax({
            url: '{{ route('invoices.labor-estimate') }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                vehicle_id: vehicleId,
                task: task
            },
            success: function(data) {
                displayLaborEstimate(data, laborRate);
                showNotification('Labor estimate calculated successfully!', 'success');
            },
            error: function(xhr) {
                const errorMsg = xhr.responseJSON?.error || 'Failed to get labor estimate. Please try again.';
                showNotification(errorMsg, 'danger');
            },
            complete: function() {
                btn.prop('disabled', false).html(originalHtml);
            }
        });
    });
});

function displayLaborEstimate(data, laborRate) {
    const typicalCost = (data.labor_hours_typical * laborRate).toFixed(2);
    const minCost = (data.labor_hours_min * laborRate).toFixed(2);
    const maxCost = (data.labor_hours_max * laborRate).toFixed(2);

    let html = `
    <div class="card border-success shadow-sm animate-slide-down">
        <div class="card-header bg-success text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-check-circle-fill me-2"></i>Estimate Ready: ${data.task}
                </h6>
                <span class="badge bg-light text-success">${data.vehicle}</span>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-4 mb-3">
                <!-- Labor Hours -->
                <div class="col-md-4">
                    <div class="text-center p-3 bg-primary bg-opacity-10 rounded">
                        <div class="text-muted small mb-1">
                            <i class="bi bi-clock-history me-1"></i>LABOR HOURS
                        </div>
                        <div class="fs-3 fw-bold text-primary">${data.labor_hours_typical}</div>
                        <div class="small text-muted">Range: ${data.labor_hours_min} - ${data.labor_hours_max} hrs</div>
                    </div>
                </div>

                <!-- Cost Estimate -->
                <div class="col-md-4">
                    <div class="text-center p-3 bg-success bg-opacity-10 rounded">
                        <div class="text-muted small mb-1">
                            <i class="bi bi-currency-dollar me-1"></i>LABOR COST
                        </div>
                        <div class="fs-3 fw-bold text-success">$${typicalCost}</div>
                        <div class="small text-muted">Range: $${minCost} - $${maxCost}</div>
                    </div>
                </div>

                <!-- Quick Add -->
                <div class="col-md-4">
                    <div class="text-center p-3 bg-warning bg-opacity-10 rounded h-100 d-flex flex-column justify-content-center">
                        <button type="button" class="btn btn-primary btn-lg mb-2" onclick="addLaborToInvoice('${escapeHtml(data.task)}', ${data.labor_hours_typical}, ${typicalCost}, ${laborRate})">
                            <i class="bi bi-plus-circle-fill me-2"></i>Add Labor
                        </button>
                        <small class="text-muted">${data.labor_hours_typical} hrs @ $${laborRate}/hr</small>
                    </div>
                </div>
            </div>`;

    // Common Parts Section
    if (data.common_parts && data.common_parts.length > 0) {
        html += `
            <div class="border-top pt-3 mt-3">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-box-seam me-2 text-info"></i>Commonly Required Parts
                    <span class="badge bg-info ms-2">${data.common_parts.length}</span>
                </h6>
                <div class="row g-2">`;

        data.common_parts.forEach(function(part, index) {
            const partTypeIcon = getPartIcon(part.type);
            const partTypeColor = getPartColor(part.type);

            html += `
                <div class="col-md-6">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body p-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <span class="badge bg-${partTypeColor} me-2">
                                        <i class="bi bi-${partTypeIcon}"></i>
                                    </span>
                                    <strong>${part.name}</strong>
                                    <div class="small text-muted">Qty: ${part.qty}</div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addPartToForm('${escapeHtml(part.name)}', '${part.qty}', '${part.type}')">
                                    <i class="bi bi-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>`;
        });

        html += `
                </div>
            </div>`;
    }

    // Technical Notes
    if (data.notes) {
        html += `
            <div class="alert alert-warning border-0 mt-3 mb-0">
                <h6 class="alert-heading">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Technical Notes
                </h6>
                <small>${data.notes}</small>
            </div>`;
    }

    html += `
        </div>
    </div>`;

    $('#laborEstimateResult').html(html).slideDown('fast');
}

function addLaborToInvoice(description, hours, totalCost, ratePerHour) {
    $('#itemType').val('labor');
    $('#itemDescription').val(description);
    $('#itemQuantity').val(hours);
    $('#itemPrice').val(ratePerHour);

    // Smooth scroll to form
    $('html, body').animate({
        scrollTop: $("#addItemForm").offset().top - 100
    }, 500);

    // Flash the form
    $('#addItemForm').addClass('bg-warning bg-opacity-10');
    setTimeout(function() {
        $('#addItemForm').removeClass('bg-warning bg-opacity-10');
    }, 1500);

    showNotification('Labor item ready to add! Review and click "Add Item"', 'info');
}

function addPartToForm(name, qty, type) {
    $('#itemType').val('part');
    $('#itemDescription').val(name);
    $('#itemQuantity').val(qty.replace(/[^0-9]/g, '') || 1);
    $('#itemPrice').val('').focus();

    $('html, body').animate({
        scrollTop: $("#addItemForm").offset().top - 100
    }, 500);

    showNotification('Part added to form. Enter price and click "Add Item"', 'info');
}

function getPartIcon(type) {
    const icons = {
        'part': 'gear-fill',
        'fluid': 'droplet-fill',
        'chemical': 'beaker',
        'hardware': 'nut-fill',
        'filter': 'funnel-fill'
    };
    return icons[type] || 'box';
}

function getPartColor(type) {
    const colors = {
        'part': 'primary',
        'fluid': 'info',
        'chemical': 'warning',
        'hardware': 'secondary',
        'filter': 'success'
    };
    return colors[type] || 'secondary';
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}

function showNotification(message, type) {
    const alertClass = `alert-${type}`;
    const iconClass = type === 'success' ? 'bi-check-circle-fill' :
                     type === 'warning' ? 'bi-exclamation-triangle-fill' :
                     type === 'info' ? 'bi-info-circle-fill' :
                     'bi-x-circle-fill';

    const alert = $(`
        <div class="alert ${alertClass} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3"
             style="z-index: 9999; min-width: 400px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);" role="alert">
            <i class="bi ${iconClass} me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);

    $('body').append(alert);

    setTimeout(function() {
        alert.fadeOut('slow', function() {
            $(this).remove();
        });
    }, 5000);
}

// Inventory Quick Select
$('#inventoryQuickSelect').change(function() {
    const selected = $(this).find(':selected');
    if (selected.val()) {
        $('#inventoryItemId').val(selected.val());
        $('#itemDescription').val(selected.data('name'));
        $('#itemPrice').val(selected.data('price'));
        $('#itemQuantity').val(1).attr('max', selected.data('stock'));

        // Set type based on category
        const category = selected.data('category');
        if (category === 'tire' || category === 'tires') {
            $('#itemType').val('tire');
        } else {
            $('#itemType').val('part');
        }

        $('#itemDescription').focus();
    }
});
</script>
@endpush
