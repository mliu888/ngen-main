@extends('layouts.app')

@section('title', 'Service Requests')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-clipboard-check"></i> Service Requests</h1>
        <p class="text-muted mb-0">Manage customer service requests from the website</p>
    </div>
    <div>
        <a href="{{ route('self-checkin.show') }}" class="btn btn-outline-secondary" target="_blank">
            <i class="bi bi-phone"></i> Open Check-In Kiosk
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ═══════════════════════════════════════════════════════ --}}
{{-- WALK-IN QUEUE                                          --}}
{{-- ═══════════════════════════════════════════════════════ --}}
@if($queuedRequests->count() > 0)
<div class="card shadow-sm mb-4" style="border-left: 5px solid #FF4C1C;">
    <div class="card-header d-flex align-items-center justify-content-between"
         style="background: #fff5f3; border-bottom: 2px solid #ffd0c0;">
        <div>
            <h5 class="mb-0" style="color:#FF4C1C;">
                <i class="bi bi-person-walking"></i>
                Walk-In Queue
                <span class="badge ms-2" style="background:#FF4C1C; font-size:.75rem;">
                    {{ $queuedRequests->count() }} waiting
                </span>
            </h5>
            <small class="text-muted">These customers checked in at the kiosk and are physically in the shop</small>
        </div>
        <span class="badge bg-warning text-dark py-2 px-3" style="font-size:.8rem;">
            <i class="bi bi-clock-fill"></i> Live
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:50px;">#</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Vehicle</th>
                        <th>Service</th>
                        <th>Waited</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($queuedRequests as $q)
                    @php
                        $waitMinutes = $q->checked_in_at ? (int)$q->checked_in_at->diffInMinutes(now()) : 0;
                        $waitClass = $waitMinutes >= 30 ? 'text-danger fw-bold'
                                   : ($waitMinutes >= 15 ? 'text-warning fw-semibold' : 'text-muted');
                    @endphp
                    <tr>
                        <td><span class="badge bg-secondary">{{ $loop->iteration }}</span></td>
                        <td>
                            <strong>{{ $q->name }}</strong>
                        </td>
                        <td>
                            <a href="tel:{{ $q->phone }}" class="text-decoration-none">
                                <i class="bi bi-telephone"></i> {{ $q->phone }}
                            </a>
                        </td>
                        <td>
                            @if($q->vehicle_year || $q->vehicle_make || $q->vehicle_model)
                                <small>{{ trim($q->vehicle_year . ' ' . $q->vehicle_make . ' ' . $q->vehicle_model) }}</small>
                            @else
                                <span class="text-muted small">Not specified</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge" style="background:#FF4C1C;">{{ $q->service_type }}</span>
                        </td>
                        <td>
                            <span class="{{ $waitClass }}">
                                @if($waitMinutes >= 60)
                                    {{ floor($waitMinutes / 60) }}h {{ $waitMinutes % 60 }}m
                                @else
                                    {{ $waitMinutes }}m
                                @endif
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">{{ $q->customer_notes ? Str::limit($q->customer_notes, 40) : '—' }}</small>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('service-requests.show', $q) }}"
                                   class="btn btn-sm btn-outline-primary" title="View details">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('service-requests.update-status', $q) }}" method="POST"
                                      class="d-inline" title="Mark as In Progress">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="in_progress">
                                    <button type="submit" class="btn btn-sm btn-success"
                                            onclick="return confirm('Mark {{ $q->name }} as In Progress?')">
                                        <i class="bi bi-play-fill"></i> Claim
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@else
<div class="alert alert-light border mb-4 d-flex align-items-center gap-3">
    <i class="bi bi-door-open display-6 text-muted"></i>
    <div>
        <strong>Walk-In Queue is Empty</strong>
        <div class="text-muted small">No walk-in customers are currently waiting. Share the kiosk URL with customers:</div>
        <code class="small">{{ url('/check-in') }}</code>
    </div>
</div>
@endif

{{-- ═══════════════════════════════════════════════════════ --}}
{{-- Stats Cards                                            --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<div class="row mb-4">
    <div class="col-6 col-md-2 mb-2">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-3">
                <h6 class="text-muted mb-1" style="font-size:.75rem;">Total</h6>
                <h3 class="mb-0">{{ $statusCounts['all'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2 mb-2">
        <div class="card border-0 shadow-sm border-start border-5" style="border-color:#FF4C1C !important;">
            <div class="card-body text-center py-3">
                <h6 class="mb-1" style="font-size:.75rem;color:#FF4C1C;">Walk-In</h6>
                <h3 class="mb-0" style="color:#FF4C1C;">{{ $statusCounts['queued'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2 mb-2">
        <div class="card border-0 shadow-sm border-start border-5 border-warning">
            <div class="card-body text-center py-3">
                <h6 class="text-muted mb-1" style="font-size:.75rem;">Pending</h6>
                <h3 class="mb-0 text-warning">{{ $statusCounts['pending'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2 mb-2">
        <div class="card border-0 shadow-sm border-start border-5 border-info">
            <div class="card-body text-center py-3">
                <h6 class="text-muted mb-1" style="font-size:.75rem;">Contacted</h6>
                <h3 class="mb-0 text-info">{{ $statusCounts['contacted'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2 mb-2">
        <div class="card border-0 shadow-sm border-start border-5 border-primary">
            <div class="card-body text-center py-3">
                <h6 class="text-muted mb-1" style="font-size:.75rem;">Scheduled</h6>
                <h3 class="mb-0 text-primary">{{ $statusCounts['scheduled'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2 mb-2">
        <div class="card border-0 shadow-sm border-start border-5 border-success">
            <div class="card-body text-center py-3">
                <h6 class="text-muted mb-1" style="font-size:.75rem;">Completed</h6>
                <h3 class="mb-0 text-success">{{ $statusCounts['completed'] }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('service-requests.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <input type="text" name="search" id="search" class="form-control"
                       placeholder="Name, email, or phone..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="queued"      {{ request('status') == 'queued'      ? 'selected' : '' }}>Walk-In / Queued</option>
                    <option value="pending"     {{ request('status') == 'pending'     ? 'selected' : '' }}>Pending</option>
                    <option value="contacted"   {{ request('status') == 'contacted'   ? 'selected' : '' }}>Contacted</option>
                    <option value="scheduled"   {{ request('status') == 'scheduled'   ? 'selected' : '' }}>Scheduled</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed"   {{ request('status') == 'completed'   ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled"   {{ request('status') == 'cancelled'   ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('service-requests.index') }}" class="btn btn-outline-secondary">
                    Clear
                </a>
            </div>
        </form>
    </div>
</div>

<!-- All Service Requests List -->
<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">All Service Requests</h5>
    </div>
    <div class="card-body p-0">
        @if($requests->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Submitted</th>
                            <th>Source</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Vehicle</th>
                            <th>Service Type</th>
                            <th>Preferred Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                        <tr>
                            <td>
                                <small class="text-muted">
                                    {{ $request->created_at->format('M d, Y') }}<br>
                                    {{ $request->created_at->format('g:i A') }}
                                </small>
                            </td>
                            <td>
                                @if($request->source === 'self_checkin')
                                    <span class="badge" style="background:#fff0eb;color:#FF4C1C;border:1px solid #ffd0c0;">
                                        <i class="bi bi-phone"></i> Walk-In
                                    </span>
                                @else
                                    <span class="badge bg-light text-secondary border">
                                        <i class="bi bi-globe"></i> Web
                                    </span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $request->name }}</strong>
                            </td>
                            <td>
                                <small>
                                    @if($request->email)
                                    <i class="bi bi-envelope"></i> {{ $request->email }}<br>
                                    @endif
                                    <i class="bi bi-telephone"></i> {{ $request->phone }}
                                </small>
                            </td>
                            <td>
                                @if($request->vehicle_year || $request->vehicle_make || $request->vehicle_model)
                                    <small>
                                        {{ $request->vehicle_year }} {{ $request->vehicle_make }}<br>
                                        {{ $request->vehicle_model }}
                                    </small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $request->service_type }}</span>
                            </td>
                            <td>
                                @if($request->preferred_date)
                                    {{ $request->preferred_date->format('M d, Y') }}
                                @else
                                    <span class="text-muted">Not specified</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusColors = [
                                        'queued'      => 'danger',
                                        'pending'     => 'warning',
                                        'contacted'   => 'info',
                                        'scheduled'   => 'primary',
                                        'assigned'    => 'dark',
                                        'in_progress' => 'primary',
                                        'completed'   => 'success',
                                        'cancelled'   => 'secondary',
                                    ];
                                    $color = $statusColors[$request->status] ?? 'secondary';
                                    $label = $request->status === 'queued' ? 'Walk-In' : ucfirst(str_replace('_', ' ', $request->status));
                                @endphp
                                <span class="badge bg-{{ $color }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('service-requests.show', $request) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="p-3">
                    {{ $requests->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5">
                <i class="bi bi-clipboard-x display-1 text-muted"></i>
                <h4 class="mt-3">No Service Requests Found</h4>
                <p class="text-muted">
                    @if(request('search') || request('status'))
                        Try adjusting your filters
                    @else
                        No service requests have been submitted yet
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>

{{-- Auto-refresh the walk-in queue every 60 seconds --}}
<script>
    setTimeout(function() { window.location.reload(); }, 60000);
</script>

@endsection
