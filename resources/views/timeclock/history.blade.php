@extends('layouts.app')

@section('title', 'Time Clock History')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-calendar3"></i> Time Clock History</h1>
        <p class="text-muted mb-0">{{ auth()->user()->name }} - Complete work history</p>
    </div>
    <a href="{{ route('timeclock.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-clock"></i> Back to Time Clock
    </a>
</div>

<!-- Filter Form -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('timeclock.history') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" name="start_date" id="start_date" class="form-control"
                       value="{{ request('start_date') }}">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" name="end_date" id="end_date" class="form-control"
                       value="{{ request('end_date') }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('timeclock.history') }}" class="btn btn-outline-secondary">
                    Clear
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-start border-5 border-primary">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Hours</h6>
                <h2 class="mb-0">{{ $totals['total_hours'] }} <small class="text-muted fs-6">hours</small></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-start border-5 border-success">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Earnings</h6>
                <h2 class="mb-0 text-success">${{ number_format($totals['total_pay'], 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Time Entries Table -->
<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Time Entries</h5>
    </div>
    <div class="card-body p-0">
        @if($entries->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Duration</th>
                            <th>Earnings</th>
                            <th>Work Order</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entries as $entry)
                        <tr>
                            <td>
                                <strong>{{ $entry->clock_in->format('M d, Y') }}</strong>
                                <br>
                                <small class="text-muted">{{ $entry->clock_in->format('l') }}</small>
                            </td>
                            <td>
                                <i class="bi bi-clock text-success"></i>
                                {{ $entry->clock_in->format('g:i A') }}
                            </td>
                            <td>
                                @if($entry->clock_out)
                                    <i class="bi bi-clock text-danger"></i>
                                    {{ $entry->clock_out->format('g:i A') }}
                                @else
                                    <span class="badge bg-info">
                                        <i class="bi bi-arrow-clockwise"></i> Active
                                    </span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $entry->duration }}</strong>
                                @if($entry->total_minutes)
                                    <br>
                                    <small class="text-muted">({{ $entry->total_minutes }} min)</small>
                                @endif
                            </td>
                            <td>
                                @if($entry->pay_amount)
                                    <strong class="text-success">${{ number_format($entry->pay_amount, 2) }}</strong>
                                    @if($entry->user && $entry->user->hourly_rate)
                                        <br>
                                        <small class="text-muted">@ ${{ number_format($entry->user->hourly_rate, 2) }}/hr</small>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($entry->workOrder)
                                    <a href="{{ route('work-orders.show', $entry->workOrder) }}" class="text-decoration-none">
                                        <i class="bi bi-wrench"></i>
                                        WO-{{ str_pad($entry->workOrder->id, 4, '0', STR_PAD_LEFT) }}
                                    </a>
                                    <br>
                                    <small class="text-muted">{{ $entry->workOrder->vehicle->year }} {{ $entry->workOrder->vehicle->make }}</small>
                                @else
                                    <span class="text-muted">General Time</span>
                                @endif
                            </td>
                            <td>
                                @if($entry->notes)
                                    <small>{{ Str::limit($entry->notes, 50) }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end"><strong>Totals:</strong></td>
                            <td><strong>{{ $totals['total_hours'] }} hours</strong></td>
                            <td><strong class="text-success">${{ number_format($totals['total_pay'], 2) }}</strong></td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($entries->hasPages())
                <div class="p-3">
                    {{ $entries->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5">
                <i class="bi bi-clock-history display-1 text-muted"></i>
                <h4 class="mt-3">No Time Entries Found</h4>
                <p class="text-muted">
                    @if(request('start_date') || request('end_date'))
                        Try adjusting your date filters
                    @else
                        You haven't clocked in yet
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Set default date range to current week if none specified
document.addEventListener('DOMContentLoaded', function() {
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');

    if (!startDate.value && !endDate.value) {
        // Auto-fill with current week
        const today = new Date();
        const firstDay = new Date(today.setDate(today.getDate() - today.getDay()));
        const lastDay = new Date(today.setDate(today.getDate() - today.getDay() + 6));

        startDate.value = firstDay.toISOString().split('T')[0];
        endDate.value = lastDay.toISOString().split('T')[0];
    }
});
</script>
@endpush
