@extends('layouts.app')

@section('title', 'Technicians')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-people"></i> Technicians</h1>
        <p class="text-muted mb-0">Manage shop staff and technicians</p>
    </div>
    <a href="{{ route('technicians.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Technician
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Hourly Rate</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($technicians as $tech)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-primary text-white me-2" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                    {{ strtoupper(substr($tech->name, 0, 1)) }}
                                </div>
                                <strong>{{ $tech->name }}</strong>
                            </div>
                        </td>
                        <td>
                            @php
                                $roleColors = [
                                    'admin' => 'danger',
                                    'manager' => 'primary',
                                    'technician' => 'info',
                                    'service_advisor' => 'warning'
                                ];
                                $color = $roleColors[$tech->role] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">
                                {{ ucwords(str_replace('_', ' ', $tech->role)) }}
                            </span>
                        </td>
                        <td>{{ $tech->email }}</td>
                        <td>{{ $tech->phone ?? 'N/A' }}</td>
                        <td>${{ number_format($tech->hourly_rate ?? 0, 2) }}/hr</td>
                        <td>
                            @if($tech->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('technicians.show', $tech) }}" class="btn btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('technicians.edit', $tech) }}" class="btn btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-people display-4 d-block mb-3"></i>
                            No technicians found.
                            <br>
                            <a href="{{ route('technicians.create') }}" class="btn btn-primary mt-3">
                                <i class="bi bi-plus-circle"></i> Add First Technician
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($technicians->hasPages())
            <div class="mt-4">
                {{ $technicians->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
