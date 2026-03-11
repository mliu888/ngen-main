@extends('layouts.app')
@section('title', 'Vehicle Diagnostics')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-wrench-adjustable-circle me-2"></i>Diagnostics</h1>
    <p class="text-muted mb-0">
        {{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}
        <span class="badge bg-secondary">VIN: {{ $vehicle->vin }}</span>
    </p>
</div>

<div class="row">
    <div class="col-md-12">
        <!-- OBD-II Code Analyzer -->
        <div class="card mb-4" style="border-left: 4px solid #dc3545;">
            <div class="card-header bg-danger bg-opacity-10">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>OBD-II Diagnostic Code Analyzer</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <label class="form-label">Enter Diagnostic Trouble Code (DTC)</label>
                        <input type="text" id="dtcCode" class="form-control" placeholder="e.g., P0300, P0420, P0171, P0455" style="text-transform: uppercase;">
                        <small class="text-muted">Supports P (Powertrain), C (Chassis), B (Body), U (Network) codes</small>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" class="btn btn-danger w-100" id="analyzeDtcBtn">
                            <i class="bi bi-search"></i> Analyze Code
                        </button>
                    </div>
                </div>
                <div id="dtcResult" class="mt-4" style="display: none;"></div>
            </div>
        </div>

        <!-- Vehicle Service History -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Service History</h5>
            </div>
            <div class="card-body">
                @if($vehicle->services && $vehicle->services->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Service Type</th>
                                    <th>Description</th>
                                    <th>Cost</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vehicle->services as $service)
                                <tr>
                                    <td>{{ $service->created_at->format('M d, Y') }}</td>
                                    <td>{{ $service->service_type }}</td>
                                    <td>{{ $service->description }}</td>
                                    <td>${{ number_format($service->total_cost, 2) }}</td>
                                    <td><span class="badge bg-{{ $service->status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($service->status) }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No service history available.</p>
                @endif
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Vehicle
            </a>
            <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-list"></i> All Vehicles
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Make DTC input uppercase
    $('#dtcCode').on('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Analyze DTC Code
    $('#analyzeDtcBtn').click(function() {
        const code = $('#dtcCode').val().trim();

        if (!code) {
            alert('Please enter a diagnostic code');
            return;
        }

        const btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Analyzing...');

        $.ajax({
            url: '{{ route('vehicles.analyze-dtc', $vehicle) }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                code: code
            },
            success: function(data) {
                if (data.error) {
                    $('#dtcResult').html(`
                        <div class="alert alert-warning">
                            <strong>Error:</strong> ${data.error}
                        </div>
                    `).slideDown();
                } else {
                    let severityColor = 'warning';
                    if (data.severity === 'High') severityColor = 'danger';
                    if (data.severity === 'Medium') severityColor = 'warning';
                    if (data.severity === 'Low') severityColor = 'info';

                    let html = `
                        <div class="alert alert-light border">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5><span class="badge bg-dark">${data.code}</span> ${data.description}</h5>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong><i class="bi bi-gear me-2"></i>System:</strong> ${data.system}<br>
                                    <strong><i class="bi bi-exclamation-circle me-2"></i>Severity:</strong>
                                    <span class="badge bg-${severityColor}">${data.severity}</span>
                                </div>
                                <div class="col-md-6">
                                    ${data.type ? `<strong>Type:</strong> ${data.type}<br>` : ''}
                                </div>
                            </div>
                            <hr>
                            <strong><i class="bi bi-list-ul me-2"></i>Common Causes:</strong>
                            <ol class="mb-2 mt-2">`;

                    data.common_causes.forEach(function(cause) {
                        html += `<li>${cause}</li>`;
                    });

                    html += `</ol><hr><strong><i class="bi bi-clipboard-check me-2"></i>Diagnostic Steps:</strong><ol class="mb-2 mt-2">`;

                    data.diagnosis_steps.forEach(function(step) {
                        html += `<li>${step}</li>`;
                    });

                    html += `</ol>`;

                    if (data.notes) {
                        html += `<hr><div class="alert alert-info mb-0"><small><strong><i class="bi bi-info-circle me-2"></i>Notes:</strong> ${data.notes}</small></div>`;
                    }

                    html += `</div>`;

                    $('#dtcResult').html(html).slideDown();
                }
            },
            error: function() {
                alert('Failed to analyze code. Please try again.');
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-search"></i> Analyze Code');
            }
        });
    });

    // Allow Enter key to trigger analysis
    $('#dtcCode').keypress(function(e) {
        if (e.which === 13) {
            $('#analyzeDtcBtn').click();
        }
    });
});
</script>
@endpush
