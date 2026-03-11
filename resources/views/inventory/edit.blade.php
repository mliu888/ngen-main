@extends('layouts.app')

@section('title', 'Edit Inventory Item')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-box-seam me-2"></i>Edit Inventory Item</h1>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('inventory.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Item Number <span class="text-danger">*</span></label>
                            <input type="text" name="item_number" class="form-control @error('item_number') is-invalid @enderror"
                                   value="{{ old('item_number', $item->item_number) }}" placeholder="e.g., PART-001" required>
                            @error('item_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $item->name) }}" placeholder="e.g., Oil Filter" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="2">{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <input list="categoryList" name="category" class="form-control @error('category') is-invalid @enderror"
                                   value="{{ old('category', $item->category) }}" placeholder="Select or type category" required>
                            <datalist id="categoryList">
                                <option value="Oil & Fluids">
                                <option value="Filters">
                                <option value="Brakes">
                                <option value="Tires">
                                <option value="Batteries">
                                <option value="Belts & Hoses">
                                <option value="Spark Plugs">
                                <option value="Wipers">
                                <option value="Lights & Bulbs">
                                <option value="Tools">
                            </datalist>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror"
                                   value="{{ old('brand', $item->brand) }}" placeholder="e.g., Mobil 1, Bosch">
                            @error('brand')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Current Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity', $item->quantity) }}" min="0" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Reorder Point <span class="text-danger">*</span></label>
                            <input type="number" name="reorder_point" class="form-control @error('reorder_point') is-invalid @enderror"
                                   value="{{ old('reorder_point', $item->reorder_point) }}" min="0" required>
                            <small class="text-muted">Alert when stock drops below this</small>
                            @error('reorder_point')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                                   value="{{ old('location', $item->location) }}" placeholder="e.g., Shelf A-3">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Cost Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" name="cost_price" class="form-control @error('cost_price') is-invalid @enderror"
                                       value="{{ old('cost_price', $item->cost_price) }}" min="0" required>
                            </div>
                            <small class="text-muted">What you pay</small>
                            @error('cost_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sell Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" name="sell_price" class="form-control @error('sell_price') is-invalid @enderror"
                                       value="{{ old('sell_price', $item->sell_price) }}" min="0" required>
                            </div>
                            <small class="text-muted">What you charge</small>
                            @error('sell_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Supplier</label>
                            <input type="text" name="supplier" class="form-control @error('supplier') is-invalid @enderror"
                                   value="{{ old('supplier', $item->supplier) }}" placeholder="e.g., AutoZone, NAPA">
                            @error('supplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier Part Number</label>
                            <input type="text" name="supplier_part_number" class="form-control @error('supplier_part_number') is-invalid @enderror"
                                   value="{{ old('supplier_part_number', $item->supplier_part_number) }}" placeholder="Supplier's part #">
                            @error('supplier_part_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('inventory.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Inventory Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
