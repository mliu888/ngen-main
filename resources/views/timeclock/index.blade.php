@extends('layouts.app')

@section('title', 'Time Clock')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0"><i class="bi bi-clock-history"></i> Time Clock</h1>
                <p class="text-muted mb-0">{{ auth()->user()->name }} - {{ now()->format('l, F j, Y g:i A') }}</p>
            </div>
            <a href="{{ route('timeclock.history') }}" class="btn btn-outline-primary">
                <i class="bi bi-calendar3"></i> View History
            </a>
        </div>

        <!-- Clock In/Out Card -->
        <div class="card shadow-lg mb-4" style="border-top: 5px solid {{ $currentEntry ? '#0dcaf0' : '#6c757d' }};">
            <div class="card-body text-center py-5">
                @if($currentEntry)
                    <!-- Currently Clocked In -->
                    <div class="mb-4">
                        <div class="badge bg-info fs-5 mb-3">
                            <i class="bi bi-clock"></i> CLOCKED IN
                        </div>
                        <div class="text-muted mb-2">Clock In Time</div>
                        <div class="fs-4 fw-bold mb-3">{{ $currentEntry->clock_in->format('g:i A') }}</div>
                        <div class="fs-1 text-info" id="elapsed-time">
                            {{ $currentEntry->duration }}
                        </div>
                        @if($currentEntry->workOrder)
                            <div class="mt-3">
                                <span class="badge bg-primary">
                                    Working on: WO-{{ str_pad($currentEntry->workOrder->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('timeclock.clock-out') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="notes" class="form-control" rows="2" placeholder="End of shift notes (optional)"></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger btn-lg px-5">
                            <i class="bi bi-stop-circle"></i> Clock Out
                        </button>
                    </form>
                @else
                    <!-- Not Clocked In -->
                    <div class="mb-4">
                        <div class="badge bg-secondary fs-5 mb-3">
                            <i class="bi bi-clock"></i> NOT CLOCKED IN
                        </div>
                        <div class="fs-1 text-muted">Ready to start?</div>
                    </div>

                    <form action="{{ route('timeclock.clock-in') }}" method="POST">
                        @csrf
                        @if($activeWorkOrders->count() > 0)
                            <div class="mb-3">
                                <label class="form-label">Working on (optional)</label>
                                <select name="maintenance_record_id" class="form-select form-select-lg">
                                    <option value="">General Shop Time</option>
                                    @foreach($activeWorkOrders as $wo)
                                        <option value="{{ $wo->id }}">
                                            WO-{{ str_pad($wo->id, 4, '0', STR_PAD_LEFT) }} - {{ $wo->vehicle->year }} {{ $wo->vehicle->make }} {{ $wo->vehicle->model }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="mb-3">
                            <textarea name="notes" class="form-control" rows="2" placeholder="Start of shift notes (optional)"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            <i class="bi bi-play-circle"></i> Clock In
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">Hours Today</h6>
                        <h3 class="mb-0">{{ $stats['hours_today'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">Hours This Week</h6>
                        <h3 class="mb-0">{{ $stats['hours_this_week'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">Earnings This Week</h6>
                        <h3 class="mb-0 text-success">${{ number_format($stats['earnings_this_week'], 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Entries -->
        @if($recentEntries->count() > 0)
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Recent Time Entries</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Clock In</th>
                                <th>Clock Out</th>
                                <th>Duration</th>
                                <th>Earnings</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentEntries as $entry)
                            <tr>
                                <td>{{ $entry->clock_in->format('M d, Y') }}</td>
                                <td>{{ $entry->clock_in->format('g:i A') }}</td>
                                <td>
                                    @if($entry->clock_out)
                                        {{ $entry->clock_out->format('g:i A') }}
                                    @else
                                        <span class="badge bg-info">Active</span>
                                    @endif
                                </td>
                                <td>{{ $entry->duration }}</td>
                                <td class="text-success">${{ number_format($entry->pay_amount ?? 0, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@if($currentEntry)
<script>
// Update elapsed time every second
setInterval(function() {
    const clockIn = new Date('{{ $currentEntry->clock_in->toIso8601String() }}');
    const now = new Date();
    const diff = Math.floor((now - clockIn) / 1000); // seconds

    const hours = Math.floor(diff / 3600);
    const minutes = Math.floor((diff % 3600) / 60);

    document.getElementById('elapsed-time').textContent = hours + 'h ' + minutes + 'm';
}, 1000);
</script>
@endif
@endpush
