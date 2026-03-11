@extends('layouts.app')
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between">
        <h1><i class="bi bi-box-seam me-2"></i>Inventory</h1>
        <a href="{{ route('inventory.create') }}" class="btn btn-primary">Add Item</a>
    </div>
</div>
<div class="row mb-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Low Stock Items</h6>
                <h3 class="text-warning">{{ $stats['low_stock_count'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Out of Stock</h6>
                <h3 class="text-danger">{{ $stats['out_of_stock_count'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Total Value</h6>
                <h3 class="text-success">${{ number_format($stats['total_value'], 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Supplier Finder Tool -->
<div class="card mb-3" style="border-left: 4px solid #198754;">
    <div class="card-header bg-success bg-opacity-10">
        <h5 class="mb-0">
            <i class="bi bi-geo-alt me-2"></i>Find Nearby Suppliers
            <span class="badge bg-success">NEW</span>
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <label class="form-label">Search for auto parts, tires, or specialty supplies</label>
                <input type="text" id="supplierQuery" class="form-control" placeholder="e.g., auto parts store, tire wholesale, brake parts supplier">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-success w-100" id="findSuppliersBtn">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </div>
        <div id="supplierResults" class="mt-3" style="display: none;"></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($items->count() > 0)
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Item #</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr class="{{ $item->quantity == 0 ? 'table-danger' : ($item->quantity <= $item->reorder_point ? 'table-warning' : '') }}">
                    <td>{{ $item->item_number }}</td>
                    <td>
                        <strong>{{ $item->name }}</strong><br>
                        <small class="text-muted">{{ $item->brand }}</small>
                    </td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->sell_price, 2) }}</td>
                    <td>
                        <a href="{{ route('inventory.show', $item) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $items->links() }}
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Find Suppliers
    $('#findSuppliersBtn').click(function() {
        const query = $('#supplierQuery').val().trim();

        if (!query) {
            alert('Please enter a search query');
            return;
        }

        const btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Searching...');

        // Get user's location
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                searchSuppliers(position.coords.latitude, position.coords.longitude, query, btn);
            }, function(error) {
                // Default to Memphis, TN if geolocation fails
                searchSuppliers(35.1495, -90.0490, query, btn);
            });
        } else {
            // Default to Memphis, TN if geolocation not supported
            searchSuppliers(35.1495, -90.0490, query, btn);
        }
    });

    // Allow Enter key to trigger search
    $('#supplierQuery').keypress(function(e) {
        if (e.which === 13) {
            $('#findSuppliersBtn').click();
        }
    });
});

function searchSuppliers(lat, lng, query, btn) {
    $.ajax({
        url: '{{ route('inventory.find-suppliers') }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            lat: lat,
            lng: lng,
            query: query
        },
        success: function(data) {
            if (data.error) {
                $('#supplierResults').html(`
                    <div class="alert alert-warning">
                        <strong>Error:</strong> ${data.error}
                    </div>
                `).slideDown();
            } else if (data.shops && data.shops.length > 0) {
                let html = `
                    <div class="alert alert-success">
                        <strong><i class="bi bi-check-circle me-2"></i>Found ${data.count} nearby locations for "${data.query}"</strong>
                    </div>
                    <div class="list-group">`;

                data.shops.forEach(function(shop, index) {
                    html += `
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">
                                    <i class="bi bi-shop me-2"></i>${shop.name}
                                </h6>
                                <small class="text-muted">${shop.distance} miles away</small>
                            </div>
                            <p class="mb-1"><small class="text-muted">${shop.address}</small></p>
                            <small>
                                <a href="https://www.google.com/maps/dir/?api=1&destination=${shop.lat},${shop.lon}" target="_blank" class="text-primary">
                                    <i class="bi bi-map"></i> Get Directions
                                </a>
                            </small>
                        </div>`;
                });

                html += `</div>`;
                $('#supplierResults').html(html).slideDown();
            } else {
                $('#supplierResults').html(`
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>No suppliers found nearby. Try a different search term.
                    </div>
                `).slideDown();
            }
        },
        error: function() {
            $('#supplierResults').html(`
                <div class="alert alert-danger">
                    Failed to search for suppliers. Please try again.
                </div>
            `).slideDown();
        },
        complete: function() {
            btn.prop('disabled', false).html('<i class="bi bi-search"></i> Search');
        }
    });
}
</script>
@endpush
