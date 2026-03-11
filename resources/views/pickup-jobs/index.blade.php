@extends('layouts.app')

@section('title', 'Pickup Jobs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-truck"></i> Pickup Jobs</h1>
        <p class="text-muted mb-0">Track vehicle &amp; rim pickups by drivers</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ url('/driver') }}" class="btn btn-outline-secondary" target="_blank">
            <i class="bi bi-phone"></i> Driver View
        </a>
        <a href="{{ route('pickup-jobs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Pickup Job
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Status Summary Cards --}}
<div class="row mb-4 g-2">
    @php
    $tabs = [
        ''          => ['label'=>'All',         'count'=>$counts['all'],        'color'=>'secondary'],
        'pending'   => ['label'=>'Pending',     'count'=>$counts['pending'],    'color'=>'secondary'],
        'dispatched'=> ['label'=>'Dispatched',  'count'=>$counts['dispatched'], 'color'=>'warning'],
        'en_route'  => ['label'=>'En Route',    'count'=>$counts['en_route'],   'color'=>'info'],
        'picked_up' => ['label'=>'Picked Up',   'count'=>$counts['picked_up'],  'color'=>'primary'],
        'in_shop'   => ['label'=>'In Shop',     'count'=>$counts['in_shop'],    'color'=>'success'],
        'completed' => ['label'=>'Completed',   'count'=>$counts['completed'],  'color'=>'dark'],
    ];
    $activeStatus = request('status', '');
    @endphp

    @foreach($tabs as $val => $tab)
    <div class="col-6 col-sm-4 col-md-2">
        <a href="{{ route('pickup-jobs.index', array_merge(request()->except('page'), ['status' => $val])) }}"
           class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 {{ $activeStatus === $val ? 'border border-2 border-'.$tab['color'] : '' }}"
                 style="{{ $activeStatus === $val ? 'background:#f8f9fa;' : '' }}">
                <div class="card-body text-center py-2">
                    <div class="text-{{ $tab['color'] }} fw-bold" style="font-size:1.4rem;">{{ $tab['count'] }}</div>
                    <div style="font-size:.72rem;color:#777;">{{ $tab['label'] }}</div>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

{{-- Filters --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('pickup-jobs.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search customer, vehicle, plate…"
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="driver" class="form-select">
                    <option value="">All Drivers</option>
                    @foreach($drivers as $d)
                    <option value="{{ $d->id }}" {{ request('driver') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <input type="hidden" name="status" value="{{ request('status') }}">
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('pickup-jobs.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>
</div>

{{-- Jobs Table --}}
<div class="card shadow-sm">
    <div class="card-body p-0">
        @if($jobs->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Rims</th>
                        <th>Service</th>
                        <th>Driver</th>
                        <th>Scheduled</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jobs as $job)
                    <tr>
                        <td><small class="text-muted">#{{ $job->id }}</small></td>
                        <td>
                            <strong>{{ $job->customer_name }}</strong><br>
                            <small><a href="tel:{{ $job->customer_phone }}" class="text-muted">
                                <i class="bi bi-telephone"></i> {{ $job->customer_phone }}
                            </a></small>
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $job->vehicle_description }}</span>
                            @if($job->vehicle_color)
                                <br><small class="text-muted">{{ $job->vehicle_color }}</small>
                            @endif
                            @if($job->vehicle_license_plate)
                                <br><code style="font-size:.75rem;">{{ $job->vehicle_license_plate }}</code>
                            @endif
                        </td>
                        <td>
                            @if($job->rim_count)
                                <span class="badge bg-light text-dark border">
                                    {{ $job->rim_count }}× {{ $job->rim_size ?: '?' }}
                                </span>
                                @if($job->rim_condition && $job->rim_condition !== 'unknown')
                                    <br><small class="text-muted">{{ ucfirst($job->rim_condition) }}</small>
                                @endif
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $job->service_type }}</span>
                        </td>
                        <td>
                            @if($job->assignedDriver)
                                <span class="badge bg-dark">
                                    <i class="bi bi-person-fill"></i> {{ $job->assignedDriver->name }}
                                </span>
                            @else
                                <span class="text-muted small">Unassigned</span>
                            @endif
                        </td>
                        <td>
                            @if($job->scheduled_pickup)
                                <small>{{ $job->scheduled_pickup->format('M j, g:i A') }}</small>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $job->status_color }}">{{ $job->status_label }}</span>
                            @if($job->actual_pickup_at && in_array($job->status, ['picked_up','in_shop','completed']))
                                <br><small class="text-muted">{{ $job->actual_pickup_at->diffForHumans() }}</small>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('pickup-jobs.show', $job) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($jobs->hasPages())
            <div class="p-3">{{ $jobs->withQueryString()->links() }}</div>
        @endif
        @else
        <div class="text-center py-5">
            <i class="bi bi-truck display-1 text-muted"></i>
            <h5 class="mt-3">No pickup jobs found</h5>
            <p class="text-muted">
                @if(request()->hasAny(['search','status','driver']))
                    Try clearing your filters.
                @else
                    <a href="{{ route('pickup-jobs.create') }}">Create the first pickup job</a>
                @endif
            </p>
        </div>
        @endif
    </div>
</div>

{{-- Auto-refresh every 60s --}}
<script>setTimeout(() => location.reload(), 60000);</script>
@endsection
