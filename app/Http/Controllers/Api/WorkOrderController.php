<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecord;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    /**
     * Get work orders assigned to current technician
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $status = $request->input('status');

        $query = ServiceRequest::with(['vehicle.customer', 'assignedTechnician']);

        // Filter by technician if not manager/admin
        if (!$user->isManager()) {
            $query->where('assigned_technician_id', $user->id);
        }

        // Filter by status if provided
        if ($status) {
            $query->where('status', $status);
        }

        $workOrders = $query->orderBy('checked_in_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'work_orders' => $workOrders,
                'count' => $workOrders->count(),
            ],
        ]);
    }

    /**
     * Get a specific work order
     */
    public function show($id)
    {
        $workOrder = ServiceRequest::with([
            'vehicle.customer',
            'vehicle.photos',
            'vehicle.maintenanceRecords',
            'assignedTechnician',
            'checkedInBy'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'work_order' => $workOrder,
            ],
        ]);
    }

    /**
     * Update work order status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,assigned,in_progress,completed,cancelled',
        ]);

        $workOrder = ServiceRequest::findOrFail($id);
        $workOrder->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Work order status updated',
            'data' => [
                'work_order' => $workOrder->fresh(['vehicle.customer', 'assignedTechnician']),
            ],
        ]);
    }

    /**
     * Assign work order to technician
     */
    public function assign(Request $request, $id)
    {
        $request->validate([
            'technician_id' => 'required|exists:users,id',
        ]);

        $workOrder = ServiceRequest::findOrFail($id);
        $workOrder->update([
            'assigned_technician_id' => $request->technician_id,
            'status' => 'assigned',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Work order assigned successfully',
            'data' => [
                'work_order' => $workOrder->fresh(['assignedTechnician']),
            ],
        ]);
    }

    /**
     * Add maintenance record to work order
     */
    public function addMaintenanceRecord(Request $request, $id)
    {
        $workOrder = ServiceRequest::findOrFail($id);

        $request->validate([
            'service_type' => 'required|string',
            'description' => 'required|string',
            'cost' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $maintenanceRecord = MaintenanceRecord::create([
            'vehicle_id' => $workOrder->vehicle_id,
            'service_date' => now(),
            'mileage' => $workOrder->vehicle->mileage,
            'service_type' => $request->service_type,
            'description' => $request->description,
            'cost' => $request->cost,
            'technician' => $request->user()->name,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Maintenance record added successfully',
            'data' => [
                'maintenance_record' => $maintenanceRecord,
            ],
        ], 201);
    }

    /**
     * Get today's work orders
     */
    public function today(Request $request)
    {
        $user = $request->user();

        $query = ServiceRequest::with(['vehicle.customer', 'assignedTechnician'])
            ->whereDate('checked_in_at', today())
            ->whereIn('status', ['pending', 'assigned', 'in_progress']);

        // Filter by technician if not manager/admin
        if (!$user->isManager()) {
            $query->where('assigned_technician_id', $user->id);
        }

        $workOrders = $query->orderBy('checked_in_at', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'work_orders' => $workOrders,
                'count' => $workOrders->count(),
            ],
        ]);
    }
}
