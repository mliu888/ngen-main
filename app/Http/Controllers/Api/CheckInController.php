<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CustomerResource;
use App\Http\Resources\Api\VehicleResource;
use App\Http\Resources\Api\VehiclePhotoResource;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\VehiclePhoto;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CheckInController extends Controller
{
    /**
     * Search customer by phone, email, or name
     */
    public function searchCustomer(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
        ]);

        $query = $request->input('query');

        $customers = Customer::where(function ($q) use ($query) {
            $q->where('phone', 'like', "%{$query}%")
              ->orWhere('email', 'like', "%{$query}%")
              ->orWhere('mobile', 'like', "%{$query}%")
              ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$query}%"]);
        })
        ->with('vehicles')
        ->limit(10)
        ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'customers' => CustomerResource::collection($customers),
            ],
        ]);
    }

    /**
     * Get customer vehicles
     */
    public function getCustomerVehicles($customerId)
    {
        $customer = Customer::findOrFail($customerId);
        $vehicles = $customer->vehicles()->with('photos')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'vehicles' => VehicleResource::collection($vehicles),
            ],
        ]);
    }

    /**
     * Find vehicle by VIN or License Plate
     */
    public function findVehicle(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'type' => 'required|in:vin,license_plate',
        ]);

        $vehicle = null;

        if ($request->type === 'vin') {
            $vehicle = Vehicle::with(['customer', 'photos'])
                ->where('vin', $request->identifier)
                ->first();
        } else {
            $vehicle = Vehicle::with(['customer', 'photos'])
                ->where('license_plate', $request->identifier)
                ->first();
        }

        if (!$vehicle) {
            return response()->json([
                'success' => false,
                'message' => 'Vehicle not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'vehicle' => new VehicleResource($vehicle),
            ],
        ]);
    }

    /**
     * Create check-in (Update mileage, add photos, create service request)
     */
    public function checkIn(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'current_mileage' => 'required|integer|min:0',
            'service_type' => 'required|string',
            'description' => 'nullable|string',
            'customer_notes' => 'nullable|string',
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);

        // Update mileage
        $vehicle->updateMileage($request->current_mileage);

        // Create service request
        $serviceRequest = ServiceRequest::create([
            'vehicle_id' => $vehicle->id,
            'customer_id' => $vehicle->customer_id,
            'service_type' => $request->service_type,
            'description' => $request->description,
            'customer_notes' => $request->customer_notes,
            'status' => 'pending',
            'checked_in_at' => now(),
            'checked_in_by' => auth()->id(),
            'assigned_technician_id' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle checked in successfully',
            'data' => [
                'service_request' => [
                    'id' => $serviceRequest->id,
                    'vehicle_id' => $serviceRequest->vehicle_id,
                    'customer_id' => $serviceRequest->customer_id,
                    'service_type' => $serviceRequest->service_type,
                    'status' => $serviceRequest->status,
                    'checked_in_at' => $serviceRequest->checked_in_at->toIso8601String(),
                ],
                'vehicle' => new VehicleResource($vehicle->fresh()),
            ],
        ], 201);
    }

    /**
     * Upload vehicle photo during check-in
     */
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'photo' => 'required|image|max:10240',
            'photo_type' => 'required|in:exterior_front,exterior_rear,exterior_driver,exterior_passenger,tire_front_left,tire_front_right,tire_rear_left,tire_rear_right,damage,odometer,vin_plate,under_hood,inspection,other',
            'notes' => 'nullable|string',
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        $photo = $request->file('photo');

        // Generate unique filename
        $filename = time() . '_' . $vehicle->id . '_' . $request->photo_type . '.' . $photo->getClientOriginalExtension();

        // Store photo
        $path = $photo->storeAs('vehicle_photos', $filename, 'public');

        // Create photo record
        $vehiclePhoto = VehiclePhoto::create([
            'vehicle_id' => $vehicle->id,
            'uploaded_by' => auth()->id(),
            'photo_type' => $request->photo_type,
            'file_path' => $path,
            'file_name' => $filename,
            'mime_type' => $photo->getMimeType(),
            'file_size' => $photo->getSize(),
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Photo uploaded successfully',
            'data' => [
                'photo' => new VehiclePhotoResource($vehiclePhoto),
            ],
        ], 201);
    }

    /**
     * Decode VIN
     */
    public function decodeVin(Request $request)
    {
        $request->validate([
            'vin' => 'required|string|size:17',
        ]);

        $vinData = \App\Library\AutoMechanicsLibrary::decodeVIN($request->vin);

        return response()->json([
            'success' => true,
            'data' => $vinData,
        ]);
    }
}
