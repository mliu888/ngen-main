<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRecord;
use App\Models\User;
use Illuminate\Http\Request;

class WorkOrderDisplayController extends Controller
{
    public function index()
    {
        $workOrders = MaintenanceRecord::with(['vehicle.customer', 'assignedTechnician'])
            ->whereIn('status', ['pending', 'in_progress', 'completed'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('status');

        $technicians = User::where('role', 'technician')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $stats = [
            'pending' => $workOrders->get('pending', collect())->count(),
            'in_progress' => $workOrders->get('in_progress', collect())->count(),
            'completed' => $workOrders->get('completed', collect())->count(),
        ];

        return view('kds.index', compact('workOrders', 'technicians', 'stats'));
    }

    public function updateStatus(Request $request, MaintenanceRecord $workOrder)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed,invoiced',
        ]);

        if ($validated['status'] === 'in_progress' && !$workOrder->started_at) {
            $workOrder->started_at = now();
        }

        if ($validated['status'] === 'completed' && !$workOrder->completed_at) {
            $workOrder->completed_at = now();
        }

        $workOrder->status = $validated['status'];
        $workOrder->save();

        return response()->json([
            'success' => true,
            'message' => 'Work order status updated',
            'workOrder' => $workOrder->load(['vehicle.customer', 'assignedTechnician'])
        ]);
    }

    public function assignTechnician(Request $request, MaintenanceRecord $workOrder)
    {
        $validated = $request->validate([
            'assigned_technician_id' => 'required|exists:users,id',
        ]);

        $workOrder->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Technician assigned successfully',
            'workOrder' => $workOrder->load(['vehicle.customer', 'assignedTechnician'])
        ]);
    }

    public function refresh()
    {
        $workOrders = MaintenanceRecord::with(['vehicle.customer', 'assignedTechnician'])
            ->whereIn('status', ['pending', 'in_progress', 'completed'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('status');

        return response()->json([
            'workOrders' => $workOrders,
            'stats' => [
                'pending' => $workOrders->get('pending', collect())->count(),
                'in_progress' => $workOrders->get('in_progress', collect())->count(),
                'completed' => $workOrders->get('completed', collect())->count(),
            ]
        ]);
    }
}
