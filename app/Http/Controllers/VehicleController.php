<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use App\Library\AutoMechanicsLibrary;
use App\Services\MechanicToolsService;
use App\Services\NhtsaService;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::with('customer');

        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('vin', 'like', "%{$search}%")
                  ->orWhere('license_plate', 'like', "%{$search}%")
                  ->orWhere('make', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->paginate(20);
        return view('vehicles.index', compact('vehicles'));
    }

    public function create(Request $request)
    {
        $customerId = $request->get('customer_id');
        $customer = $customerId ? Customer::find($customerId) : null;
        $customers = Customer::orderBy('last_name')->orderBy('first_name')->get();

        // Get distinct makes and models from existing vehicles
        $existingMakes = Vehicle::distinct('make')->pluck('make')->filter()->sort()->values();
        $existingModels = Vehicle::distinct('model')->pluck('model')->filter()->sort()->values();

        // Common vehicle makes
        $commonMakes = [
            'Acura', 'Audi', 'BMW', 'Buick', 'Cadillac', 'Chevrolet', 'Chrysler',
            'Dodge', 'Ford', 'GMC', 'Honda', 'Hyundai', 'Infiniti', 'Jeep',
            'Kia', 'Lexus', 'Lincoln', 'Mazda', 'Mercedes-Benz', 'Mitsubishi',
            'Nissan', 'Ram', 'Subaru', 'Tesla', 'Toyota', 'Volkswagen', 'Volvo'
        ];

        // Merge existing makes with common makes
        $makes = $existingMakes->merge($commonMakes)->unique()->sort()->values();

        return view('vehicles.create', compact('customer', 'customers', 'makes', 'existingModels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vin' => 'required|string|size:17|unique:vehicles,vin',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'trim' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:50',
            'license_plate' => 'nullable|string|max:20',
            'mileage' => 'required|integer|min:0',
            'tire_size_front' => 'nullable|string|max:20',
            'tire_size_rear' => 'nullable|string|max:20',
            'notes' => 'nullable|string'
        ]);

        $vehicle = Vehicle::create($validated);

        return redirect()->route('vehicles.show', $vehicle)
            ->with('success', 'Vehicle added successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['customer', 'services', 'appointments', 'maintenanceRecords']);

        $maintenanceSchedule = $vehicle->getMaintenanceSchedule();
        $vinInfo = $vehicle->decodeVIN();

        return view('vehicles.show', compact('vehicle', 'maintenanceSchedule', 'vinInfo'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'mileage' => 'required|integer|min:' . $vehicle->mileage,
            'color' => 'nullable|string|max:50',
            'license_plate' => 'nullable|string|max:20',
            'tire_size_front' => 'nullable|string|max:20',
            'tire_size_rear' => 'nullable|string|max:20',
            'notes' => 'nullable|string'
        ]);

        $vehicle->update($validated);

        return redirect()->route('vehicles.show', $vehicle)
            ->with('success', 'Vehicle updated successfully.');
    }

    public function decodeVin(Request $request, MechanicToolsService $tools)
    {
        $vin = $request->get('vin');

        // Use free NHTSA VIN decoder
        $decoded = $tools->decodeVIN($vin);

        return response()->json($decoded);
    }

    public function diagnostics(Vehicle $vehicle)
    {
        $vehicle->load(['customer', 'services', 'appointments']);

        return view('vehicles.diagnostics', compact('vehicle'));
    }

    public function analyzeDTC(Request $request, Vehicle $vehicle, MechanicToolsService $tools)
    {
        $code = $request->get('code');

        $result = $tools->diagnoseCode($code);

        return response()->json($result);
    }

    public function nhtsaData(Vehicle $vehicle, NhtsaService $nhtsa)
    {
        $make  = urlencode($vehicle->make);
        $model = urlencode($vehicle->model);
        $year  = (int) $vehicle->year;

        return response()->json([
            'recalls'    => $nhtsa->getRecalls($make, $model, $year),
            'complaints' => $nhtsa->getComplaints($make, $model, $year),
            'safety'     => $nhtsa->getSafetyRatings($make, $model, $year),
        ]);
    }

    public function getModelsByMake(Request $request)
    {
        $make = $request->get('make');

        if (!$make) {
            return response()->json([]);
        }

        // Get distinct models for the selected make from existing vehicles
        $models = Vehicle::where('make', $make)
            ->distinct('model')
            ->pluck('model')
            ->filter()
            ->sort()
            ->values();

        return response()->json($models);
    }
}
