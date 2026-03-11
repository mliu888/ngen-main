@extends('layouts.app')

@section('title', 'Work Order Display System')

@push('styles')
<style>
    .kds-board {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 20px;
    }

    .kds-column {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        min-height: 600px;
    }

    .kds-column-header {
        font-weight: bold;
        font-size: 1.2rem;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 3px solid;
    }

    .kds-column-pending .kds-column-header {
        color: #ffc107;
        border-color: #ffc107;
    }

    .kds-column-in_progress .kds-column-header {
        color: #0dcaf0;
        border-color: #0dcaf0;
    }

    .kds-column-completed .kds-column-header {
        color: #198754;
        border-color: #198754;
    }

    .work-order-card {
        background: white;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        cursor: pointer;
        transition: all 0.3s;
        border-left: 5px solid;
    }

    .work-order-card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        transform: translateY(-2px);
    }

    .work-order-card.status-pending {
        border-left-color: #ffc107;
    }

    .work-order-card.status-in_progress {
        border-left-color: #0dcaf0;
    }

    .work-order-card.status-completed {
        border-left-color: #198754;
    }

    .work-order-id {
        font-size: 1.3rem;
        font-weight: bold;
        color: #1a1a1a;
    }

    .work-order-vehicle {
        font-size: 1.1rem;
        color: #333;
        margin: 5px 0;
    }

    .work-order-customer {
        font-size: 0.9rem;
        color: #666;
    }

    .work-order-service {
        background: #e9ecef;
        padding: 8px 12px;
        border-radius: 5px;
        margin: 10px 0;
        font-weight: 500;
    }

    .work-order-meta {
        font-size: 0.85rem;
        color: #888;
        margin-top: 10px;
    }

    .technician-badge {
        display: inline-block;
        background: #667eea;
        color: white;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 0.85rem;
        margin-top: 8px;
    }

    .assign-technician-dropdown {
        width: 100%;
        margin-top: 10px;
        padding: 5px;
        border-radius: 5px;
        border: 1px solid #ddd;
    }

    .status-actions {
        display: flex;
        gap: 5px;
        margin-top: 10px;
    }

    .status-btn {
        flex: 1;
        padding: 6px;
        border: none;
        border-radius: 5px;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .status-btn:hover {
        opacity: 0.8;
        transform: scale(1.05);
    }

    .btn-start {
        background: #0dcaf0;
        color: white;
    }

    .btn-complete {
        background: #198754;
        color: white;
    }

    .btn-invoice {
        background: #6f42c1;
        color: white;
    }

    @media (max-width: 1200px) {
        .kds-board {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-tv"></i> Work Order Display System</h1>
        <p class="text-muted mb-0">Live shop board - Auto-refreshes every 30 seconds</p>
    </div>
    <div>
        <span class="badge bg-warning fs-6 me-2">Pending: {{ $stats['pending'] }}</span>
        <span class="badge bg-info fs-6 me-2">In Progress: {{ $stats['in_progress'] }}</span>
        <span class="badge bg-success fs-6 me-2">Completed: {{ $stats['completed'] }}</span>
        <button class="btn btn-outline-primary ms-3" onclick="refreshBoard()">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
    </div>
</div>

<div class="kds-board">
    <!-- Pending Column -->
    <div class="kds-column kds-column-pending">
        <div class="kds-column-header">
            <i class="bi bi-clock-history"></i> PENDING ({{ $stats['pending'] }})
        </div>
        @foreach($workOrders->get('pending', collect()) as $wo)
            @include('kds.partials.work-order-card', ['workOrder' => $wo])
        @endforeach
    </div>

    <!-- In Progress Column -->
    <div class="kds-column kds-column-in_progress">
        <div class="kds-column-header">
            <i class="bi bi-tools"></i> IN PROGRESS ({{ $stats['in_progress'] }})
        </div>
        @foreach($workOrders->get('in_progress', collect()) as $wo)
            @include('kds.partials.work-order-card', ['workOrder' => $wo])
        @endforeach
    </div>

    <!-- Completed Column -->
    <div class="kds-column kds-column-completed">
        <div class="kds-column-header">
            <i class="bi bi-check-circle"></i> COMPLETED ({{ $stats['completed'] }})
        </div>
        @foreach($workOrders->get('completed', collect()) as $wo)
            @include('kds.partials.work-order-card', ['workOrder' => $wo])
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-refresh every 30 seconds
let refreshInterval = setInterval(refreshBoard, 30000);

function refreshBoard() {
    fetch('{{ route('kds.refresh') }}')
        .then(response => response.json())
        .then(data => {
            // Update stats
            document.querySelector('.badge.bg-warning').textContent = 'Pending: ' + data.stats.pending;
            document.querySelector('.badge.bg-info').textContent = 'In Progress: ' + data.stats.in_progress;
            document.querySelector('.badge.bg-success').textContent = 'Completed: ' + data.stats.completed;

            // Full page reload for simplicity - could be optimized with dynamic updates
            location.reload();
        });
}

function updateStatus(workOrderId, status) {
    fetch(`/kds/work-orders/${workOrderId}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function assignTechnician(workOrderId, technicianId) {
    fetch(`/kds/work-orders/${workOrderId}/assign`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ assigned_technician_id: technicianId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endpush
