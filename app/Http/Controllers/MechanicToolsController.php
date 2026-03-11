<?php

namespace App\Http\Controllers;

use App\Services\MechanicToolsService;
use Illuminate\Http\Request;

class MechanicToolsController extends Controller
{
    protected $mechanicTools;

    public function __construct(MechanicToolsService $mechanicTools)
    {
        $this->mechanicTools = $mechanicTools;
    }

    /**
     * Decode VIN via API
     */
    public function decodeVin(Request $request)
    {
        $request->validate([
            'vin' => 'required|string|size:17'
        ]);

        try {
            $data = $this->mechanicTools->decodeVIN($request->vin);
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to decode VIN: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get labor estimate for a repair task
     */
    public function getLaborEstimate(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:1900',
            'make' => 'required|string',
            'model' => 'required|string',
            'task' => 'required|string'
        ]);

        $estimate = $this->mechanicTools->getLaborEstimate(
            $request->year,
            $request->make,
            $request->model,
            $request->task
        );

        return response()->json($estimate);
    }

    /**
     * Diagnose fault code
     */
    public function diagnoseCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $diagnosis = $this->mechanicTools->diagnoseCode($request->code);

        return response()->json($diagnosis);
    }

    /**
     * Find nearby shops
     */
    public function findNearbyShops(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'query' => 'required|string'
        ]);

        $shops = $this->mechanicTools->findNearbyShops(
            $request->lat,
            $request->lng,
            $request->query
        );

        return response()->json($shops);
    }

    /**
     * Get vehicle makes
     */
    public function getMakes()
    {
        // Return common makes (static list for quick loading)
        $makes = [
            'ACURA', 'AUDI', 'BMW', 'BUICK', 'CADILLAC', 'CHEVROLET', 'CHRYSLER',
            'DODGE', 'FORD', 'GMC', 'HONDA', 'HYUNDAI', 'INFINITI', 'JEEP',
            'KIA', 'LEXUS', 'MAZDA', 'MERCEDES-BENZ', 'NISSAN', 'RAM',
            'SUBARU', 'TESLA', 'TOYOTA', 'VOLKSWAGEN', 'VOLVO'
        ];

        return response()->json($makes);
    }

    /**
     * Get vehicle models for a specific make
     */
    public function getModels(Request $request)
    {
        $request->validate([
            'make' => 'required|string'
        ]);

        // For now, return empty array - can be populated from a database or API
        return response()->json([]);
    }
}
