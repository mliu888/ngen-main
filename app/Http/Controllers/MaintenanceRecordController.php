<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRecord;
use App\Models\WorkOrderItem;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\EstimateSent;

class MaintenanceRecordController extends Controller
{
    public function index()
    {
        $records = MaintenanceRecord::with('vehicle')->latest()->paginate(15);
        return view('maintenance.index', compact('records'));
    }

    public function create(Request $request)
    {
        $vehicleId = $request->get('vehicle_id');
        $vehicle = $vehicleId ? Vehicle::findOrFail($vehicleId) : null;
        $vehicles = Vehicle::orderBy('year', 'desc')->get();

        return view('maintenance.create', compact('vehicles', 'vehicle'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_date' => 'required|date',
            'mileage' => 'required|integer|min:0',
            'service_type' => 'required|string|max:255',
            'description' => 'required|string',
            'cost' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:draft,estimate,pending_approval,approved,in_progress,completed,invoiced',
            'next_service_date' => 'nullable|date',
            'next_service_mileage' => 'nullable|integer|min:0',
            'technician' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'photos' => 'nullable|array',
            'photos.*' => 'string' // Base64 encoded images
        ]);

        // Default to draft status if not provided
        if (!isset($validated['status'])) {
            $validated['status'] = 'draft';
        }

        // Default cost to 0 if not provided
        if (!isset($validated['cost'])) {
            $validated['cost'] = 0;
        }

        // Store photos if provided
        if (!empty($validated['photos'])) {
            $photoPaths = [];
            foreach ($validated['photos'] as $index => $photoData) {
                // Extract base64 image data
                if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
                    $photoData = substr($photoData, strpos($photoData, ',') + 1);
                    $type = strtolower($type[1]);

                    $photoData = base64_decode($photoData);
                    $fileName = 'maintenance_' . time() . '_' . $index . '.' . $type;

                    Storage::disk('public')->put('maintenance_photos/' . $fileName, $photoData);
                    $photoPaths[] = 'maintenance_photos/' . $fileName;
                }
            }
            $validated['photos'] = json_encode($photoPaths);
        } else {
            $validated['photos'] = json_encode([]);
        }

        $record = MaintenanceRecord::create($validated);

        return redirect()->route('work-orders.show', $record)
            ->with('success', 'Work order created successfully.');
    }

    public function show(MaintenanceRecord $workOrder)
    {
        $workOrder->load(['vehicle.customer', 'items', 'invoice']);
        return view('maintenance.show', ['maintenance' => $workOrder]);
    }

    public function edit(MaintenanceRecord $workOrder)
    {
        $vehicles = Vehicle::orderBy('year', 'desc')->get();
        return view('maintenance.edit', ['maintenance' => $workOrder, 'vehicles' => $vehicles]);
    }

    public function update(Request $request, MaintenanceRecord $workOrder)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_date' => 'required|date',
            'mileage' => 'required|integer|min:0',
            'service_type' => 'required|string|max:255',
            'description' => 'required|string',
            'cost' => 'required|numeric|min:0',
            'next_service_date' => 'nullable|date',
            'next_service_mileage' => 'nullable|integer|min:0',
            'technician' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'photos' => 'nullable|array',
            'photos.*' => 'string'
        ]);

        // Handle photo updates
        if (isset($validated['photos'])) {
            $photoPaths = [];
            foreach ($validated['photos'] as $index => $photoData) {
                if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
                    $photoData = substr($photoData, strpos($photoData, ',') + 1);
                    $type = strtolower($type[1]);

                    $photoData = base64_decode($photoData);
                    $fileName = 'maintenance_' . time() . '_' . $index . '.' . $type;

                    Storage::disk('public')->put('maintenance_photos/' . $fileName, $photoData);
                    $photoPaths[] = 'maintenance_photos/' . $fileName;
                }
            }
            $validated['photos'] = json_encode($photoPaths);
        }

        $workOrder->update($validated);

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Work order updated successfully.');
    }

    public function destroy(MaintenanceRecord $workOrder)
    {
        // Delete associated photos
        $photos = json_decode($workOrder->photos, true) ?? [];
        foreach ($photos as $photo) {
            Storage::disk('public')->delete($photo);
        }

        $workOrder->delete();

        return redirect()->route('work-orders.index')
            ->with('success', 'Work order deleted successfully.');
    }

    /**
     * Add line item to work order
     */
    public function addItem(Request $request, MaintenanceRecord $workOrder)
    {
        $validated = $request->validate([
            'type' => 'required|in:labor,part,service,other',
            'description' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.01',
            'unit_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $workOrder->items()->create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'items' => $workOrder->fresh()->items,
                'total' => $workOrder->fresh()->estimate_total
            ]);
        }

        return redirect()->back()->with('success', 'Line item added successfully.');
    }

    /**
     * Update line item
     */
    public function updateItem(Request $request, MaintenanceRecord $workOrder, WorkOrderItem $item)
    {
        $validated = $request->validate([
            'type' => 'required|in:labor,part,service,other',
            'description' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.01',
            'unit_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $item->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'items' => $workOrder->fresh()->items,
                'total' => $workOrder->fresh()->estimate_total
            ]);
        }

        return redirect()->back()->with('success', 'Line item updated successfully.');
    }

    /**
     * Remove line item from work order
     */
    public function removeItem(Request $request, MaintenanceRecord $workOrder, WorkOrderItem $item)
    {
        $item->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'items' => $workOrder->fresh()->items,
                'total' => $workOrder->fresh()->estimate_total
            ]);
        }

        return redirect()->back()->with('success', 'Line item removed successfully.');
    }

    /**
     * Send estimate to customer for approval
     */
    public function sendEstimate(Request $request, MaintenanceRecord $workOrder)
    {
        // Generate approval token
        $workOrder->generateApprovalToken();

        // Update status
        $workOrder->status = 'estimate';
        $workOrder->estimate_sent_at = now();
        $workOrder->save();

        // Send email to customer
        try {
            Mail::to($workOrder->vehicle->customer->email)
                ->send(new EstimateSent($workOrder));

            return redirect()->back()->with('success', 'Estimate sent to customer successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to send estimate email: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to send estimate email. Please try again.');
        }
    }

    /**
     * Show estimate to customer (public page)
     */
    public function showEstimate($token)
    {
        $workOrder = MaintenanceRecord::where('approval_token', $token)
            ->with(['vehicle.customer', 'items'])
            ->firstOrFail();

        return view('estimates.show', compact('workOrder'));
    }

    /**
     * Customer approves estimate
     */
    public function approveEstimate(Request $request, $token)
    {
        $workOrder = MaintenanceRecord::where('approval_token', $token)->firstOrFail();

        $validated = $request->validate([
            'approved_by' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $workOrder->estimate_approved_at = now();
        $workOrder->estimate_approved_by = $validated['approved_by'];
        $workOrder->estimate_notes = $validated['notes'] ?? null;
        $workOrder->status = 'approved';
        $workOrder->save();

        return view('estimates.approved', compact('workOrder'));
    }

    /**
     * Convert work order to invoice
     */
    public function convertToInvoice(MaintenanceRecord $workOrder)
    {
        if ($workOrder->status !== 'approved' && $workOrder->status !== 'completed') {
            return redirect()->back()->with('error', 'Only approved or completed work orders can be converted to invoices.');
        }

        $invoice = $workOrder->convertToInvoice();

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Work order converted to invoice successfully.');
    }
}
