<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use App\Services\MechanicToolsService;
use App\Mail\ServiceRequestReceived;
use App\Mail\ServiceRequestConfirmation;
use Illuminate\Support\Facades\Mail;

class ServiceRequestController extends Controller
{
    /**
     * Store a new service request from the public form
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'vehicle_year' => 'nullable|string|max:4',
            'vehicle_make' => 'nullable|string|max:100',
            'vehicle_model' => 'nullable|string|max:100',
            'service_type' => 'required|string|max:255',
            'preferred_date' => 'nullable|date|after_or_equal:today',
            'message' => 'nullable|string|max:1000',
        ]);

        $serviceRequest = ServiceRequest::create($validated);

        // Send email notification to admin/staff
        $notificationEmail = env('SERVICE_REQUEST_EMAIL', env('MAIL_FROM_ADDRESS', 'admin@example.com'));

        try {
            Mail::to($notificationEmail)->send(new ServiceRequestReceived($serviceRequest));
        } catch (\Exception $e) {
            // Log the error but don't fail the request
            \Log::error('Failed to send service request notification: ' . $e->getMessage());
        }

        // Send confirmation email to customer
        try {
            Mail::to($serviceRequest->email)->send(new ServiceRequestConfirmation($serviceRequest));
        } catch (\Exception $e) {
            // Log the error but don't fail the request
            \Log::error('Failed to send customer confirmation email: ' . $e->getMessage());
        }

        return redirect()->route('home')->with('success', 'Service request submitted successfully! Check your email for confirmation.');
    }

    /**
     * Display all service requests for admin
     */
    public function index(Request $request)
    {
        $query = ServiceRequest::query()->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search by name, email, or phone
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $requests = $query->paginate(20);

        // Get status counts
        $statusCounts = [
            'all' => ServiceRequest::count(),
            'queued' => ServiceRequest::where('status', 'queued')->count(),
            'pending' => ServiceRequest::where('status', 'pending')->count(),
            'contacted' => ServiceRequest::where('status', 'contacted')->count(),
            'scheduled' => ServiceRequest::where('status', 'scheduled')->count(),
            'completed' => ServiceRequest::where('status', 'completed')->count(),
            'cancelled' => ServiceRequest::where('status', 'cancelled')->count(),
        ];

        $queuedRequests = ServiceRequest::where('status', 'queued')
            ->orderBy('checked_in_at', 'asc')
            ->get();

        return view('service-requests.index', compact('requests', 'statusCounts', 'queuedRequests'));
    }

    /**
     * Show a specific service request
     */
    public function show(ServiceRequest $serviceRequest)
    {
        return view('service-requests.show', compact('serviceRequest'));
    }

    /**
     * Update the status of a service request
     */
    public function updateStatus(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:queued,pending,contacted,scheduled,assigned,in_progress,completed,cancelled',
        ]);

        $serviceRequest->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Status updated successfully!');
    }

    /**
     * Update admin notes
     */
    public function updateNotes(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $serviceRequest->update(['admin_notes' => $validated['admin_notes']]);

        return redirect()->back()->with('success', 'Notes updated successfully!');
    }

    /**
     * Delete a service request
     */
    public function destroy(ServiceRequest $serviceRequest)
    {
        $serviceRequest->delete();

        return redirect()->route('service-requests.index')->with('success', 'Service request deleted successfully!');
    }

    /**
     * Lookup tire sizes by vehicle information
     */
    public function tireLookup(Request $request, MechanicToolsService $tools)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
        ]);

        // Use MechanicToolsService for tire size lookup
        $tireSizes = $tools->getTireSizes(
            $validated['year'],
            $validated['make'],
            $validated['model']
        );

        return response()->json([
            'success' => true,
            'vehicle' => $validated,
            'tire_sizes' => $tireSizes
        ]);
    }

    /**
     * Decode VIN using NHTSA API (same as admin)
     */
    public function decodeVin(Request $request, MechanicToolsService $tools)
    {
        $validated = $request->validate([
            'vin' => 'required|string|size:17',
        ]);

        // Use MechanicToolsService for VIN decoding (same as admin)
        $decoded = $tools->decodeVIN($validated['vin']);

        return response()->json([
            'success' => !isset($decoded['error']),
            'data' => $decoded
        ]);
    }

    /**
     * Get vehicle makes from NHTSA API
     */
    public function getVehicleMakes(MechanicToolsService $tools)
    {
        $makes = $tools->getVehicleMakes();

        return response()->json([
            'success' => true,
            'makes' => $makes
        ]);
    }

    /**
     * Get vehicle models by make and year from NHTSA API
     */
    public function getVehicleModels(Request $request, MechanicToolsService $tools)
    {
        $validated = $request->validate([
            'make' => 'required|string|max:100',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
        ]);

        $models = $tools->getVehicleModels($validated['make'], $validated['year']);

        return response()->json([
            'success' => true,
            'models' => $models
        ]);
    }

}
