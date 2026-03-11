<?php

namespace App\Http\Controllers;

use App\Services\GeminiService;
use App\Services\MechanicToolsService;
use Illuminate\Http\Request;

class AiToolsController extends Controller
{
    protected $gemini;
    protected $tools;

    public function __construct(GeminiService $gemini, MechanicToolsService $tools)
    {
        $this->gemini = $gemini;
        $this->tools = $tools;
    }

    /**
     * Diagnose DTC code
     */
    public function diagnoseCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'vehicle' => 'nullable|string'
        ]);

        $result = $this->gemini->diagnoseCode(
            $request->code,
            $request->vehicle
        );

        return response()->json($result);
    }

    /**
     * Get labor and parts information
     */
    public function getLaborAndParts(Request $request)
    {
        $request->validate([
            'year' => 'required|string',
            'make' => 'required|string',
            'model' => 'required|string',
            'task' => 'required|string'
        ]);

        $result = $this->gemini->lookupLaborAndParts(
            $request->year,
            $request->make,
            $request->model,
            $request->task
        );

        return response()->json($result);
    }

    /**
     * Find repair videos
     */
    public function getRepairVideos(Request $request)
    {
        $request->validate([
            'vehicle' => 'required|string',
            'task' => 'required|string'
        ]);

        $videos = $this->gemini->findRepairVideos(
            $request->vehicle,
            $request->task
        );

        return response()->json(['videos' => $videos]);
    }

    /**
     * Generate technical schematic
     */
    public function generateSchematic(Request $request)
    {
        $request->validate([
            'vehicle' => 'required|string',
            'task' => 'required|string'
        ]);

        $image = $this->gemini->generateSchematic(
            $request->vehicle,
            $request->task
        );

        return response()->json([
            'image' => $image,
            'success' => $image !== null
        ]);
    }

    /**
     * Decode VIN
     */
    public function decodeVin(Request $request)
    {
        $request->validate([
            'vin' => 'required|string|size:17'
        ]);

        $result = $this->tools->decodeVIN($request->vin);

        return response()->json($result);
    }
}
