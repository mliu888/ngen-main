@extends('layouts.app')

@section('title', 'Dashboard - Russell Tire')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div>

<!-- Revenue Statistics -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3>${{ number_format($revenueStats['today'], 2) }}</h3>
            <p><i class="bi bi-calendar-day me-1"></i>Today's Revenue</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="border-left-color: #28a745;">
            <h3>${{ number_format($revenueStats['this_week'], 2) }}</h3>
            <p><i class="bi bi-calendar-week me-1"></i>This Week</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="border-left-color: #17a2b8;">
            <h3>${{ number_format($revenueStats['this_month'], 2) }}</h3>
            <p><i class="bi bi-calendar-month me-1"></i>This Month</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card" style="border-left-color: #ffc107;">
            <h3>${{ number_format($revenueStats['this_year'], 2) }}</h3>
            <p><i class="bi bi-calendar-range me-1"></i>This Year</p>
        </div>
    </div>
</div>

{{-- ══════ WALK-IN QUEUE + PICKUP JOBS ALERT ROW ══════ --}}
<div class="row mb-4">
    {{-- Walk-In Queue --}}
    <div class="col-md-6 mb-3">
        <div class="card h-100" style="border-left:5px solid #FF4C1C;">
            <div class="card-header d-flex align-items-center justify-content-between"
                 style="background:#fff5f3;">
                <span style="font-weight:700;color:#FF4C1C;">
                    <i class="bi bi-person-walking"></i> Walk-In Queue
                    @if($walkInQueue->count() > 0)
                        <span class="badge ms-1" style="background:#FF4C1C;">{{ $walkInQueue->count() }}</span>
                    @endif
                </span>
                <a href="{{ route('service-requests.index', ['status'=>'queued']) }}"
                   class="btn btn-sm btn-outline-secondary">Manage</a>
            </div>
            <div class="card-body p-0">
                @if($walkInQueue->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Wait</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($walkInQueue->take(5) as $wi)
                        @php
                            $wait = $wi->checked_in_at ? (int)$wi->checked_in_at->diffInMinutes(now()) : 0;
                            $wc   = $wait >= 30 ? 'text-danger' : ($wait >= 15 ? 'text-warning' : 'text-muted');
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $wi->name }}</strong><br>
                                <small class="text-muted">{{ $wi->phone }}</small>
                            </td>
                            <td><span class="badge bg-secondary" style="font-size:.7rem;">{{ Str::limit($wi->service_type, 22) }}</span></td>
                            <td><small class="{{ $wc }}">{{ $wait }}m</small></td>
                            <td>
                                <form action="{{ route('service-requests.update-status', $wi) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="in_progress">
                                    <button type="submit" class="btn btn-xs btn-success py-0 px-2"
                                            style="font-size:.72rem;"
                                            onclick="return confirm('Claim {{ $wi->name }}?')">
                                        Claim
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @if($walkInQueue->count() > 5)
                    <div class="p-2 text-center">
                        <a href="{{ route('service-requests.index', ['status'=>'queued']) }}" style="font-size:.8rem;">
                            +{{ $walkInQueue->count() - 5 }} more waiting…
                        </a>
                    </div>
                @endif
                @else
                <div class="text-center py-4 text-muted" style="font-size:.85rem;">
                    <i class="bi bi-door-open d-block mb-1" style="font-size:1.5rem;"></i>
                    No walk-ins waiting
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Pickup Jobs --}}
    <div class="col-md-6 mb-3">
        <div class="card h-100" style="border-left:5px solid #17a2b8;">
            <div class="card-header d-flex align-items-center justify-content-between"
                 style="background:#f0fbff;">
                <span style="font-weight:700;color:#0c5460;">
                    <i class="bi bi-truck"></i> Pickup Jobs
                    @if($activePickups->count() > 0)
                        <span class="badge ms-1 bg-info">{{ $activePickups->count() }}</span>
                    @endif
                </span>
                <div class="d-flex gap-1">
                    <a href="{{ route('pickup-jobs.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus"></i> New
                    </a>
                    <a href="{{ route('pickup-jobs.index') }}" class="btn btn-sm btn-outline-secondary">All</a>
                </div>
            </div>
            <div class="card-body p-0">
                @if($activePickups->count() > 0)
                {{-- Status mini-badges --}}
                <div class="d-flex gap-2 px-3 py-2 border-bottom flex-wrap">
                    @foreach(['in_shop'=>['In Shop','success'],'picked_up'=>['Picked Up','primary'],'en_route'=>['En Route','info'],'dispatched'=>['Dispatched','warning'],'pending'=>['Pending','secondary']] as $s => [$l,$c])
                        @if($pickupCounts[$s] > 0)
                        <span class="badge bg-{{ $c }}">{{ $pickupCounts[$s] }} {{ $l }}</span>
                        @endif
                    @endforeach
                </div>
                <div class="list-group list-group-flush">
                    @foreach($activePickups->take(4) as $pj)
                    <a href="{{ route('pickup-jobs.show', $pj) }}"
                       class="list-group-item list-group-item-action px-3 py-2 text-decoration-none">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong style="font-size:.88rem;">{{ $pj->customer_name }}</strong><br>
                                <small class="text-muted">
                                    {{ $pj->vehicle_description }}
                                    @if($pj->rim_count) · {{ $pj->rim_count }}× rims @endif
                                </small>
                            </div>
                            <span class="badge bg-{{ $pj->status_color }}" style="font-size:.68rem;white-space:nowrap;">
                                {{ $pj->status_label }}
                            </span>
                        </div>
                        @if($pj->assignedDriver)
                        <small class="text-muted"><i class="bi bi-person"></i> {{ $pj->assignedDriver->name }}</small>
                        @endif
                    </a>
                    @endforeach
                </div>
                @if($activePickups->count() > 4)
                <div class="p-2 text-center">
                    <a href="{{ route('pickup-jobs.index') }}" style="font-size:.8rem;">
                        +{{ $activePickups->count() - 4 }} more jobs…
                    </a>
                </div>
                @endif
                @else
                <div class="text-center py-4 text-muted" style="font-size:.85rem;">
                    <i class="bi bi-truck d-block mb-1" style="font-size:1.5rem;"></i>
                    No active pickups
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Upcoming Appointments</h6>
                        <h3 class="mb-0">{{ $upcomingAppointments }}</h3>
                    </div>
                    <div class="text-primary" style="font-size: 2rem;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Customers</h6>
                        <h3 class="mb-0">{{ $totalCustomers }}</h3>
                        <small class="text-success">+{{ $newCustomersThisMonth }} this month</small>
                    </div>
                    <div class="text-success" style="font-size: 2rem;">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Vehicles</h6>
                        <h3 class="mb-0">{{ $totalVehicles }}</h3>
                    </div>
                    <div class="text-info" style="font-size: 2rem;">
                        <i class="bi bi-car-front"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alerts -->
<div class="row mb-4">
    @if($outstandingPayments > 0)
    <div class="col-md-6 mb-3">
        <div class="alert alert-warning">
            <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Outstanding Payments</h6>
            <p class="mb-0">Total unpaid invoices: <strong>${{ number_format($outstandingPayments, 2) }}</strong></p>
            @if($overduePayments > 0)
                <p class="mb-0 mt-1 text-danger">Overdue: <strong>${{ number_format($overduePayments, 2) }}</strong></p>
            @endif
            <a href="{{ route('invoices.index', ['status' => 'unpaid']) }}" class="btn btn-sm btn-warning mt-2">View Unpaid Invoices</a>
        </div>
    </div>
    @endif

    @if($lowStockItems > 0 || $outOfStockItems > 0)
    <div class="col-md-6 mb-3">
        <div class="alert alert-danger">
            <h6 class="alert-heading"><i class="bi bi-box-seam me-2"></i>Inventory Alerts</h6>
            @if($outOfStockItems > 0)
                <p class="mb-1"><strong>{{ $outOfStockItems }}</strong> item(s) out of stock</p>
            @endif
            @if($lowStockItems > 0)
                <p class="mb-0"><strong>{{ $lowStockItems }}</strong> item(s) low stock</p>
            @endif
            <a href="{{ route('inventory.reorder-report') }}" class="btn btn-sm btn-danger mt-2">View Reorder Report</a>
        </div>
    </div>
    @endif
</div>

<div class="row">
    <!-- Today's Appointments -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-day me-2"></i>Today's Appointments</span>
                <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                @if($todaysAppointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todaysAppointments as $appointment)
                                <tr>
                                    <td><strong>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</strong></td>
                                    <td>{{ $appointment->customer->full_name }}</td>
                                    <td>{{ $appointment->vehicle->full_description }}</td>
                                    <td>{{ $appointment->service_type }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $appointment->status }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No appointments scheduled for today</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Invoices -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt me-2"></i>Recent Invoices</span>
                <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                @if($recentInvoices->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentInvoices as $invoice)
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">{{ $invoice->invoice_number }}</h6>
                                    <small class="text-muted">{{ $invoice->customer->full_name }}</small>
                                </div>
                                <div class="text-end">
                                    <strong>${{ number_format($invoice->total, 2) }}</strong>
                                    <br>
                                    <span class="status-badge status-{{ $invoice->payment_status }}">
                                        {{ ucfirst($invoice->payment_status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-4">No recent invoices</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Popular Services -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-graph-up me-2"></i>Popular Services
            </div>
            <div class="card-body">
                @if($popularServices->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Service Type</th>
                                    <th class="text-end">Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($popularServices as $service)
                                <tr>
                                    <td>{{ ucwords(str_replace('_', ' ', $service->service_type)) }}</td>
                                    <td class="text-end"><strong>{{ $service->count }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No service data available</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Monthly Revenue Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart me-2"></i>Monthly Revenue (Last 6 Months)
            </div>
            <div class="card-body">
                <canvas id="revenueChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Monthly Revenue Chart
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const monthlyData = @json($monthlyRevenue);
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: monthlyData.map(item => item.month),
            datasets: [{
                label: 'Revenue',
                data: monthlyData.map(item => item.revenue),
                backgroundColor: '#FF4C1C',
                borderColor: '#FF4C1C',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '$' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
