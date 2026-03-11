@extends('layouts.app')

@section('title', 'Customers - Russell Tire')

@section('content')
@include('partials.workflow-breadcrumb', ['currentStep' => 1])

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-people me-2"></i>Customers</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Customers</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Add New Customer
        </a>
    </div>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('customers.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="level" class="form-select">
                    <option value="all">All Levels</option>
                    <option value="regular" {{ request('level') == 'regular' ? 'selected' : '' }}>Regular</option>
                    <option value="preferred" {{ request('level') == 'preferred' ? 'selected' : '' }}>Preferred</option>
                    <option value="vip" {{ request('level') == 'vip' ? 'selected' : '' }}>VIP</option>
                    <option value="commercial" {{ request('level') == 'commercial' ? 'selected' : '' }}>Commercial</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="sort_by" class="form-select">
                    <option value="last_name">Sort by Last Name</option>
                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Sort by Date Added</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Search
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Customers Table -->
<div class="card">
    <div class="card-header">
        <strong>{{ $customers->total() }}</strong> customer(s) found
    </div>
    <div class="card-body">
        @if($customers->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Location</th>
                        <th>Level</th>
                        <th>Vehicles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr>
                        <td>
                            <strong>{{ $customer->full_name }}</strong>
                            @if($customer->customer_type == 'business')
                                <span class="badge bg-secondary ms-1">Business</span>
                            @endif
                        </td>
                        <td>
                            <div><i class="bi bi-telephone me-1"></i>{{ $customer->phone }}</div>
                            @if($customer->email)
                                <div class="text-muted small"><i class="bi bi-envelope me-1"></i>{{ $customer->email }}</div>
                            @endif
                        </td>
                        <td>{{ $customer->city }}, {{ $customer->state }}</td>
                        <td>
                            @php
                                $levelColors = [
                                    'regular' => 'secondary',
                                    'preferred' => 'info',
                                    'vip' => 'warning',
                                    'commercial' => 'success'
                                ];
                            @endphp
                            <span class="badge bg-{{ $levelColors[$customer->customer_level] ?? 'secondary' }}">
                                {{ ucfirst($customer->customer_level) }}
                            </span>
                        </td>
                        <td>{{ $customer->vehicles->count() }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('{{ route('customers.destroy', $customer) }}')" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $customers->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-people" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">No customers found.</p>
            <a href="{{ route('customers.create') }}" class="btn btn-primary">Add Your First Customer</a>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(url) {
    if (confirm('Are you sure you want to delete this customer? This action cannot be undone.')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        
        var csrfField = document.createElement('input');
        csrfField.type = 'hidden';
        csrfField.name = '_token';
        csrfField.value = '{{ csrf_token() }}';
        form.appendChild(csrfField);
        
        var methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
