@extends('layouts.app')
@section('title', 'Vehicle Details')
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="bi bi-car-front me-2"></i>{{ $vehicle->full_description }}</h1>
            <p class="text-muted mb-0">Owner: {{ $vehicle->customer->full_name }}</p>
        </div>
        <div>
            <a href="{{ route('vehicles.diagnostics', $vehicle) }}" class="btn btn-danger me-2">
                <i class="bi bi-wrench-adjustable-circle"></i> Diagnostics
            </a>
            <a href="{{ route('work-orders.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-success me-2">
                <i class="bi bi-tools"></i> New Work Order
            </a>
            <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-secondary">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Vehicle Information</div>
            <div class="card-body">
                <p><strong>VIN:</strong> {{ $vehicle->vin }}</p>
                <p><strong>Year:</strong> {{ $vehicle->year }}</p>
                <p><strong>Make:</strong> {{ $vehicle->make }}</p>
                <p><strong>Model:</strong> {{ $vehicle->model }}</p>
                <p><strong>Trim:</strong> {{ $vehicle->trim ?? 'N/A' }}</p>
                <p><strong>Color:</strong> {{ $vehicle->color ?? 'N/A' }}</p>
                <p><strong>License Plate:</strong> {{ $vehicle->license_plate ?? 'N/A' }}</p>
                <p><strong>Mileage:</strong> {{ number_format($vehicle->mileage) }} mi</p>
                <p><strong>Front Tires:</strong> {{ $vehicle->tire_size_front ?? 'N/A' }}</p>
                <p><strong>Rear Tires:</strong> {{ $vehicle->tire_size_rear ?? 'N/A' }}</p>
            </div>
        </div>

        @if(!empty($maintenanceSchedule))
        <div class="card">
            <div class="card-header">Maintenance Due</div>
            <div class="card-body">
                @foreach($maintenanceSchedule as $item)
                <div class="mb-2">
                    <strong>{{ $item['service'] }}</strong>
                    <span class="badge bg-{{ $item['priority'] == 'high' ? 'danger' : 'warning' }}">
                        {{ ucfirst($item['priority']) }}
                    </span>
                    <p class="small text-muted mb-0">Next due: {{ number_format($item['next_due']) }} mi</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Service History</div>
            <div class="card-body">
                @if($vehicle->maintenanceRecords->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Service</th>
                                <th>Mileage</th>
                                <th>Cost</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vehicle->maintenanceRecords as $record)
                            <tr>
                                <td>{{ $record->service_date->format('M d, Y') }}</td>
                                <td>{{ $record->service_type }}</td>
                                <td>{{ number_format($record->mileage) }}</td>
                                <td>${{ number_format($record->cost, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center py-4">No service history available</p>
                @endif
            </div>
        </div>
    </div>
</div>
{{-- NHTSA Recalls & Safety --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-shield-exclamation me-2"></i>NHTSA Recalls &amp; Safety</span>
                <button class="btn btn-sm btn-outline-secondary" id="nhtsaRefreshBtn" onclick="loadNhtsa(true)">
                    <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                </button>
            </div>
            <div class="card-body" id="nhtsaBody">
                <div class="text-center py-4 text-muted" id="nhtsaLoading">
                    <div class="spinner-border spinner-border-sm me-2"></div>Loading NHTSA data…
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function starsHtml(n) {
    if (!n || n === 'N/A' || n === 'Not Rated') return '<span class="text-muted">Not rated</span>';
    const count = parseInt(n);
    let s = '';
    for (let i = 0; i < 5; i++) s += `<i class="bi bi-star${i < count ? '-fill text-warning' : ' text-secondary'}"></i>`;
    return s + ` <small>(${count}/5)</small>`;
}

function loadNhtsa(force) {
    const body = document.getElementById('nhtsaBody');
    body.innerHTML = '<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm me-2"></div>Loading NHTSA data…</div>';

    fetch('{{ route('vehicles.nhtsa', $vehicle) }}' + (force ? '?fresh=1' : ''))
        .then(r => r.json())
        .then(data => {
            const recalls    = data.recalls    || {};
            const complaints = data.complaints || {};
            const safety     = data.safety     || {};
            const ratings    = safety.ratings  || {};

            let html = '<div class="row g-4">';

            // ── Safety Ratings ──
            html += `<div class="col-lg-4">
                <h6 class="text-uppercase text-muted mb-3" style="font-size:.75rem;letter-spacing:.5px;">
                    <i class="bi bi-award me-1"></i>Safety Ratings
                </h6>`;
            if (Object.keys(ratings).length && ratings.overall !== 'N/A') {
                html += `<div class="mb-2"><strong>Overall:</strong> ${starsHtml(ratings.overall)}</div>
                         <div class="mb-2"><strong>Front Crash:</strong> ${starsHtml(ratings.front_crash)}</div>
                         <div class="mb-2"><strong>Side Crash:</strong> ${starsHtml(ratings.side_crash)}</div>
                         <div class="mb-2"><strong>Rollover:</strong> ${starsHtml(ratings.rollover)}</div>`;
            } else {
                html += `<p class="text-muted small">No safety rating data available for this vehicle.</p>`;
            }
            html += '</div>';

            // ── Recalls ──
            html += `<div class="col-lg-4">
                <h6 class="text-uppercase text-muted mb-3" style="font-size:.75rem;letter-spacing:.5px;">
                    <i class="bi bi-exclamation-triangle me-1"></i>Recalls
                    ${recalls.count > 0 ? `<span class="badge bg-danger ms-1">${recalls.count}</span>` : '<span class="badge bg-success ms-1">0</span>'}
                </h6>`;
            if (recalls.count > 0) {
                recalls.results.forEach(r => {
                    html += `<div class="border rounded p-2 mb-2" style="font-size:.82rem;">
                        <div class="d-flex justify-content-between">
                            <strong>${r.component}</strong>
                            <span class="text-muted">${r.campaign}</span>
                        </div>
                        <p class="mb-1 mt-1">${r.summary.substring(0, 200)}${r.summary.length > 200 ? '…' : ''}</p>
                        ${r.remedy ? `<div class="text-success"><i class="bi bi-wrench me-1"></i>${r.remedy.substring(0, 120)}${r.remedy.length > 120 ? '…' : ''}</div>` : ''}
                    </div>`;
                });
            } else {
                html += `<p class="text-success small"><i class="bi bi-check-circle me-1"></i>No open recalls found.</p>`;
            }
            html += '</div>';

            // ── Complaints ──
            html += `<div class="col-lg-4">
                <h6 class="text-uppercase text-muted mb-3" style="font-size:.75rem;letter-spacing:.5px;">
                    <i class="bi bi-chat-left-text me-1"></i>Owner Complaints
                    ${complaints.count > 0 ? `<span class="badge bg-warning text-dark ms-1">${complaints.count}</span>` : '<span class="badge bg-success ms-1">0</span>'}
                </h6>`;
            if (complaints.count > 0) {
                html += `<p class="text-muted small mb-2">Top reported issues:</p>`;
                Object.entries(complaints.grouped || {}).forEach(([component, count]) => {
                    const pct = Math.round((count / complaints.count) * 100);
                    html += `<div class="mb-2">
                        <div class="d-flex justify-content-between small"><span>${component}</span><span>${count}</span></div>
                        <div class="progress" style="height:4px;">
                            <div class="progress-bar bg-warning" style="width:${pct}%"></div>
                        </div>
                    </div>`;
                });
            } else {
                html += `<p class="text-success small"><i class="bi bi-check-circle me-1"></i>No complaints found.</p>`;
            }
            html += '</div>';

            html += '</div>';
            html += `<p class="text-muted mt-2 mb-0" style="font-size:.7rem;">
                Data from NHTSA (nhtsa.gov) — cached 24h.
                <a href="https://www.nhtsa.gov/vehicle/${encodeURIComponent('{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}')}" target="_blank" class="ms-1">View on NHTSA <i class="bi bi-box-arrow-up-right" style="font-size:.65rem;"></i></a>
            </p>`;

            document.getElementById('nhtsaBody').innerHTML = html;
        })
        .catch(() => {
            document.getElementById('nhtsaBody').innerHTML = '<p class="text-danger">Failed to load NHTSA data. Check your internet connection.</p>';
        });
}

document.addEventListener('DOMContentLoaded', () => loadNhtsa(false));
</script>
@endsection
