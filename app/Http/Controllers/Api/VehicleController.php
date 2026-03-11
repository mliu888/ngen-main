<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\VehicleResource;
use App\Http\Resources\Api\VehiclePhotoResource;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of vehicles (for current user/customer)
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // If customer, show their vehicles only
        if ($user instanceof \App\Models\Customer) {
            $vehicles = $user->vehicles()->with('photos')->get();
        } else {
            // If employee, can filter by customer_id or show all
            $query = Vehicle::with(['customer', 'photos']);

            if ($request->has('customer_id')) {
                $query->where('customer_id', $request->customer_id);
            }

            $vehicles = $query->paginate(20);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'vehicles' => VehicleResource::collection($vehicles),
            ],
        ]);
    }

    /**
     * Store a newly created vehicle
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vin' => 'nullable|string|size:17|unique:vehicles',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'trim' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:50',
            'license_plate' => 'nullable|string|max:20',
            'mileage' => 'required|integer|min:0',
            'tire_size_front' => 'nullable|string|max:20',
            'tire_size_rear' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ]);

        $vehicle = Vehicle::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Vehicle created successfully',
            'data' => [
                'vehicle' => new VehicleResource($vehicle->load('customer')),
            ],
        ], 201);
    }

    /**
     * Display the specified vehicle
     */
    public function show($id)
    {
        $vehicle = Vehicle::with(['customer', 'photos', 'maintenanceRecords'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'vehicle' => new VehicleResource($vehicle),
                'maintenance_schedule' => $vehicle->getMaintenanceSchedule(),
            ],
        ]);
    }

    /**
     * Update the specified vehicle
     */
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $request->validate([
            'customer_id' => 'sometimes|exists:customers,id',
            'vin' => 'sometimes|string|size:17|unique:vehicles,vin,' . $vehicle->id,
            'year' => 'sometimes|integer|min:1900|max:' . (date('Y') + 1),
            'make' => 'sometimes|string|max:255',
            'model' => 'sometimes|string|max:255',
            'trim' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:50',
            'license_plate' => 'nullable|string|max:20',
            'mileage' => 'sometimes|integer|min:' . $vehicle->mileage,
            'tire_size_front' => 'nullable|string|max:20',
            'tire_size_rear' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ]);

        $vehicle->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Vehicle updated successfully',
            'data' => [
                'vehicle' => new VehicleResource($vehicle->fresh(['customer', 'photos'])),
            ],
        ]);
    }

    /**
     * Remove the specified vehicle
     */
    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vehicle deleted successfully',
        ]);
    }

    /**
     * Get vehicle photos
     */
    public function photos($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $photos = $vehicle->photos()->get();

        return response()->json([
            'success' => true,
            'data' => [
                'photos' => VehiclePhotoResource::collection($photos),
            ],
        ]);
    }
}
