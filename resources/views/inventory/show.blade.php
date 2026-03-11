@extends('layouts.app')

@section('title', 'Inventory Item Details')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-box-seam me-2"></i>Inventory Item Details</h1>
    <div>
        <a href="{{ route('inventory.edit', $item->id) }}" class="btn btn-primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('inventory.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Inventory
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <strong>Item Information</strong>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Item Number</h6>
                        <p class="mb-0">{{ $item->item_number }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Name</h6>
                        <p class="mb-0">{{ $item->name }}</p>
                    </div>
                </div>

                @if($item->description)
                <div class="row mb-3">
                    <div class="col-12">
                        <h6 class="text-muted">Description</h6>
                        <p class="mb-0">{{ $item->description }}</p>
                    </div>
                </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Category</h6>
                        <p class="mb-0">{{ $item->category }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Brand</h6>
                        <p class="mb-0">{{ $item->brand ?: 'N/A' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Supplier</h6>
                        <p class="mb-0">{{ $item->supplier ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Supplier Part Number</h6>
                        <p class="mb-0">{{ $item->supplier_part_number ?: 'N/A' }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Location</h6>
                        <p class="mb-0">{{ $item->location ?: 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Stock Information -->
        <div class="card mb-4">
            <div class="card-header">
                <strong>Stock Information</strong>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted">Current Quantity</h6>
                    <h3 class="mb-0">{{ $item->quantity }}</h3>
                    <span class="badge bg-{{ $stockStatus['class'] }}">{{ $stockStatus['message'] }}</span>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Reorder Point</h6>
                    <p class="mb-0">{{ $item->reorder_point }}</p>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Cost Price</h6>
                    <p class="mb-0">${{ number_format($item->cost_price, 2) }}</p>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Sell Price</h6>
                    <p class="mb-0">${{ number_format($item->sell_price, 2) }}</p>
                </div>

                <div>
                    <h6 class="text-muted">Profit Margin</h6>
                    <p class="mb-0">{{ $item->cost_price > 0 ? number_format((($item->sell_price - $item->cost_price) / $item->cost_price) * 100, 1) : 0 }}%</p>
                </div>
            </div>
        </div>

        <!-- Adjust Stock -->
        <div class="card">
            <div class="card-header">
                <strong>Adjust Stock</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('inventory.adjust-stock', $item->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Adjustment</label>
                        <input type="number" name="adjustment" class="form-control @error('adjustment') is-invalid @enderror"
                               placeholder="Enter +/- amount" required>
                        <small class="text-muted">Use negative numbers to decrease stock</small>
                        @error('adjustment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <input type="text" name="reason" class="form-control @error('reason') is-invalid @enderror"
                               placeholder="e.g., Received shipment, Damaged" required>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-repeat"></i> Adjust Stock
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
