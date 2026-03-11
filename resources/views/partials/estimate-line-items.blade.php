<!-- Estimate Line Items Management -->
@if(isset($workOrder) && $workOrder->id)
<div class="card border-success shadow-sm mb-4" id="estimateCard">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">
            <i class="bi bi-cart-check-fill me-2"></i>Estimate Line Items
            <span class="badge bg-light text-success ms-2" id="itemCount">{{ $workOrder->items->count() }} items</span>
        </h5>
    </div>
    <div class="card-body">
        <!-- Add Line Item Form -->
        <div class="bg-light p-3 rounded mb-3">
            <h6 class="mb-3"><i class="bi bi-plus-circle"></i> Add Line Item</h6>
            <form id="addLineItemForm">
                @csrf
                <div class="row">
                    <div class="col-md-2">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type" id="itemType" required>
                            <option value="labor">Labor</option>
                            <option value="part">Part</option>
                            <option value="service">Service</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control" name="description" id="itemDescription" required placeholder="e.g., Front brake pads">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" id="itemQuantity" step="0.01" min="0.01" value="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Unit Price</label>
                        <input type="number" class="form-control" name="unit_price" id="itemUnitPrice" step="0.01" min="0" required placeholder="0.00">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-plus"></i> Add
                        </button>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <input type="text" class="form-control form-control-sm" name="notes" id="itemNotes" placeholder="Notes (optional)">
                    </div>
                </div>
            </form>
        </div>

        <!-- Line Items List -->
        <div id="lineItemsList">
            @if(isset($workOrder) && $workOrder->items->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 15%;">Type</th>
                                <th style="width: 35%;">Description</th>
                                <th style="width: 10%;" class="text-center">Qty</th>
                                <th style="width: 15%;" class="text-end">Unit Price</th>
                                <th style="width: 15%;" class="text-end">Total</th>
                                <th style="width: 10%;" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="itemsTableBody">
                            @foreach($workOrder->items as $item)
                            <tr data-item-id="{{ $item->id }}">
                                <td><span class="badge bg-secondary text-uppercase">{{ $item->type }}</span></td>
                                <td>
                                    <strong>{{ $item->description }}</strong>
                                    @if($item->notes)
                                    <br><small class="text-muted">{{ $item->notes }}</small>
                                    @endif
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end"><strong>${{ number_format($item->total, 2) }}</strong></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-danger remove-item" data-item-id="{{ $item->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-success fw-bold">
                                <td colspan="4" class="text-end">Estimate Total:</td>
                                <td class="text-end" id="estimateTotal">${{ number_format($workOrder->estimate_total, 2) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> No line items yet. Add items above to build your estimate.
                </div>
            @endif
        </div>

        <!-- Actions -->
        @if(isset($workOrder) && $workOrder->items->count() > 0)
        <div class="mt-3 d-flex gap-2 justify-content-end">
            @if($workOrder->status === 'draft')
            <button type="button" class="btn btn-primary" id="sendEstimateBtn">
                <i class="bi bi-send-fill"></i> Send Estimate to Customer
            </button>
            @elseif($workOrder->status === 'estimate')
            <div class="alert alert-warning mb-0">
                <i class="bi bi-clock-fill"></i> Estimate sent on {{ $workOrder->estimate_sent_at->format('M j, Y \a\t g:i A') }} - Awaiting customer approval
            </div>
            @elseif($workOrder->status === 'approved' || $workOrder->status === 'completed')
            <button type="button" class="btn btn-success" id="convertToInvoiceBtn">
                <i class="bi bi-file-earmark-text-fill"></i> Convert to Invoice
            </button>
            @endif
        </div>
        @endif
    </div>
</div>

<!-- JavaScript for Line Items Management -->
<script>
@php
    $workOrderIdForJs = isset($workOrder) && $workOrder->id ? $workOrder->id : 'null';
@endphp
document.addEventListener('DOMContentLoaded', function() {
    const workOrderId = {{ $workOrderIdForJs }};

    if (!workOrderId) {
        const card = document.getElementById('estimateCard');
        if (card) card.style.display = 'none';
        return; // Hide estimate card on create page
    }

    const addForm = document.getElementById('addLineItemForm');
    const itemsList = document.getElementById('lineItemsList');

    // Add line item
    addForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = {
            type: document.getElementById('itemType').value,
            description: document.getElementById('itemDescription').value,
            quantity: document.getElementById('itemQuantity').value,
            unit_price: document.getElementById('itemUnitPrice').value,
            notes: document.getElementById('itemNotes').value,
        };

        try {
            const response = await fetch(`/work-orders/${workOrderId}/items`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if (data.success) {
                // Reset form
                addForm.reset();
                document.getElementById('itemQuantity').value = '1';

                // Reload page to show new items
                location.reload();
            }
        } catch (error) {
            alert('Error adding line item: ' + error.message);
        }
    });

    // Remove line item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', async function() {
            if (!confirm('Remove this line item?')) return;

            const itemId = this.dataset.itemId;

            try {
                const response = await fetch(`/work-orders/${workOrderId}/items/${itemId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    location.reload();
                }
            } catch (error) {
                alert('Error removing line item: ' + error.message);
            }
        });
    });

    // Send estimate
    const sendEstimateBtn = document.getElementById('sendEstimateBtn');
    if (sendEstimateBtn) {
        sendEstimateBtn.addEventListener('click', async function() {
            if (!confirm('Send this estimate to the customer for approval?')) return;

            try {
                const response = await fetch(`/work-orders/${workOrderId}/send-estimate`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                if (response.ok) {
                    alert('Estimate sent successfully!');
                    location.reload();
                } else {
                    alert('Error sending estimate. Please try again.');
                }
            } catch (error) {
                alert('Error sending estimate: ' + error.message);
            }
        });
    }

    // Convert to invoice
    const convertBtn = document.getElementById('convertToInvoiceBtn');
    if (convertBtn) {
        convertBtn.addEventListener('click', async function() {
            if (!confirm('Convert this work order to an invoice?')) return;

            try {
                const response = await fetch(`/work-orders/${workOrderId}/convert-to-invoice`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                if (response.ok) {
                    window.location.href = response.url;
                } else {
                    alert('Error converting to invoice. Please try again.');
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        });
    }
});
</script>
@else
<!-- Work order not yet saved - estimate features available after saving -->
@endif
