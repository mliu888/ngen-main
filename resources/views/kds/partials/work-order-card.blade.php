<div class="work-order-card status-{{ $workOrder->status }}" onclick="window.location='{{ route('work-orders.show', $workOrder) }}'">
    <div class="work-order-id">WO-{{ str_pad($workOrder->id, 4, '0', STR_PAD_LEFT) }}</div>

    <div class="work-order-vehicle">
        <i class="bi bi-car-front"></i> {{ $workOrder->vehicle->year }} {{ $workOrder->vehicle->make }} {{ $workOrder->vehicle->model }}
    </div>

    <div class="work-order-customer">
        <i class="bi bi-person"></i> {{ $workOrder->vehicle->customer->full_name }}
    </div>

    <div class="work-order-service">
        {{ $workOrder->service_type }}
    </div>

    @if($workOrder->assignedTechnician)
        <div class="technician-badge">
            <i class="bi bi-wrench"></i> {{ $workOrder->assignedTechnician->name }}
        </div>
    @else
        <select class="assign-technician-dropdown" onchange="assignTechnician({{ $workOrder->id }}, this.value); event.stopPropagation();" onclick="event.stopPropagation();">
            <option value="">Assign Technician...</option>
            @foreach($technicians as $tech)
                <option value="{{ $tech->id }}">{{ $tech->name }}</option>
            @endforeach
        </select>
    @endif

    <div class="work-order-meta">
        <div><i class="bi bi-calendar"></i> {{ $workOrder->service_date->format('M d, Y') }}</div>
        @if($workOrder->started_at)
            <div><i class="bi bi-clock"></i> Started: {{ $workOrder->started_at->format('g:i A') }}</div>
        @endif
        @if($workOrder->completed_at)
            <div><i class="bi bi-check2"></i> Completed: {{ $workOrder->completed_at->format('g:i A') }}</div>
        @endif
    </div>

    <div class="status-actions" onclick="event.stopPropagation();">
        @if($workOrder->status === 'pending')
            <button class="status-btn btn-start" onclick="updateStatus({{ $workOrder->id }}, 'in_progress')">
                <i class="bi bi-play-fill"></i> Start
            </button>
        @endif

        @if($workOrder->status === 'in_progress')
            <button class="status-btn btn-complete" onclick="updateStatus({{ $workOrder->id }}, 'completed')">
                <i class="bi bi-check-lg"></i> Complete
            </button>
        @endif

        @if($workOrder->status === 'completed')
            <button class="status-btn btn-invoice" onclick="window.location='{{ route('invoices.create', ['customer_id' => $workOrder->vehicle->customer_id, 'vehicle_id' => $workOrder->vehicle_id]) }}'">
                <i class="bi bi-receipt"></i> Invoice
            </button>
        @endif
    </div>
</div>
