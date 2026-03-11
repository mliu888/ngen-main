<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class MechanicToolsService
{
    /**
     * Decode VIN using free NHTSA API
     */
    public function decodeVIN(string $vin): array
    {
        try {
            $response = Http::get("https://vpic.nhtsa.dot.gov/api/vehicles/DecodeVin/{$vin}?format=json");
            $data = $response->json();
            $results = $data['Results'] ?? [];

            $getValue = function ($label) use ($results) {
                foreach ($results as $r) {
                    if ($r['Variable'] === $label) {
                        return $r['Value'] ?? 'N/A';
                    }
                }
                return 'N/A';
            };

            return [
                'make' => $getValue('Make'),
                'model' => $getValue('Model'),
                'year' => $getValue('Model Year'),
                'trim' => $getValue('Trim'),
                'engine' => $getValue('Displacement (L)') . 'L ' . $getValue('Engine Number of Cylinders') . 'cyl',
                'body_class' => $getValue('Body Class'),
                'plant' => $getValue('Plant City') . ', ' . $getValue('Plant Country'),
                'fuel_type' => $getValue('Fuel Type - Primary'),
                'transmission' => $getValue('Transmission Style'),
                'drive_type' => $getValue('Drive Type'),
                'raw' => $results
            ];
        } catch (\Exception $e) {
            return [
                'error' => 'Failed to decode VIN: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get labor hour estimate using standard repair times
     */
    public function getLaborEstimate(int $year, string $make, string $model, string $task): array
    {
        // Standard labor time database (hours)
        $laborTimes = [
            'oil change' => ['min' => 0.5, 'max' => 0.75, 'typical' => 0.5],
            'brake job' => ['min' => 1.5, 'max' => 3.0, 'typical' => 2.0],
            'brake pads' => ['min' => 1.0, 'max' => 2.0, 'typical' => 1.5],
            'tire rotation' => ['min' => 0.5, 'max' => 1.0, 'typical' => 0.5],
            'tire replacement' => ['min' => 1.0, 'max' => 1.5, 'typical' => 1.0],
            'alignment' => ['min' => 1.0, 'max' => 1.5, 'typical' => 1.0],
            'battery replacement' => ['min' => 0.25, 'max' => 0.5, 'typical' => 0.3],
            'alternator' => ['min' => 1.5, 'max' => 3.0, 'typical' => 2.0],
            'starter' => ['min' => 1.0, 'max' => 2.5, 'typical' => 1.5],
            'timing belt' => ['min' => 3.0, 'max' => 6.0, 'typical' => 4.5],
            'water pump' => ['min' => 2.0, 'max' => 4.0, 'typical' => 3.0],
            'transmission' => ['min' => 8.0, 'max' => 16.0, 'typical' => 12.0],
            'clutch' => ['min' => 4.0, 'max' => 8.0, 'typical' => 6.0],
            'spark plugs' => ['min' => 0.5, 'max' => 2.0, 'typical' => 1.0],
            'air filter' => ['min' => 0.25, 'max' => 0.5, 'typical' => 0.3],
            'cabin filter' => ['min' => 0.25, 'max' => 0.5, 'typical' => 0.3],
            'coolant flush' => ['min' => 1.0, 'max' => 1.5, 'typical' => 1.0],
            'transmission fluid' => ['min' => 1.0, 'max' => 1.5, 'typical' => 1.0],
            'differential' => ['min' => 1.0, 'max' => 2.0, 'typical' => 1.5],
        ];

        $taskLower = strtolower($task);
        $times = null;

        // Find matching task
        foreach ($laborTimes as $key => $value) {
            if (str_contains($taskLower, $key)) {
                $times = $value;
                break;
            }
        }

        // Default if no match
        if (!$times) {
            $times = ['min' => 1.0, 'max' => 3.0, 'typical' => 2.0];
        }

        // Get common parts for the task
        $parts = $this->getCommonParts($taskLower);

        return [
            'task' => $task,
            'vehicle' => "{$year} {$make} {$model}",
            'labor_hours_min' => $times['min'],
            'labor_hours_max' => $times['max'],
            'labor_hours_typical' => $times['typical'],
            'estimated_cost' => [
                'min' => $times['min'] * 95, // $95/hr labor rate
                'max' => $times['max'] * 95,
                'typical' => $times['typical'] * 95,
            ],
            'common_parts' => $parts,
            'notes' => $this->getRepairNotes($taskLower)
        ];
    }

    /**
     * Get common parts for a repair task
     */
    protected function getCommonParts(string $task): array
    {
        $partsMap = [
            'oil change' => [
                ['name' => 'Engine Oil', 'qty' => '4-6 quarts', 'type' => 'fluid'],
                ['name' => 'Oil Filter', 'qty' => '1', 'type' => 'part'],
                ['name' => 'Drain Plug Washer', 'qty' => '1', 'type' => 'hardware'],
            ],
            'brake' => [
                ['name' => 'Brake Pads', 'qty' => '1 set (4 pads)', 'type' => 'part'],
                ['name' => 'Brake Rotors', 'qty' => '2', 'type' => 'part'],
                ['name' => 'Brake Fluid', 'qty' => '1 bottle', 'type' => 'fluid'],
                ['name' => 'Brake Cleaner', 'qty' => '1 can', 'type' => 'chemical'],
            ],
            'tire' => [
                ['name' => 'Tires', 'qty' => '4', 'type' => 'part'],
                ['name' => 'Valve Stems', 'qty' => '4', 'type' => 'hardware'],
                ['name' => 'Wheel Weights', 'qty' => 'as needed', 'type' => 'hardware'],
            ],
            'battery' => [
                ['name' => 'Battery', 'qty' => '1', 'type' => 'part'],
                ['name' => 'Terminal Cleaner', 'qty' => '1', 'type' => 'chemical'],
                ['name' => 'Dielectric Grease', 'qty' => '1', 'type' => 'chemical'],
            ],
            'timing belt' => [
                ['name' => 'Timing Belt', 'qty' => '1', 'type' => 'part'],
                ['name' => 'Water Pump', 'qty' => '1', 'type' => 'part'],
                ['name' => 'Tensioner', 'qty' => '1', 'type' => 'part'],
                ['name' => 'Idler Pulleys', 'qty' => '1-2', 'type' => 'part'],
                ['name' => 'Coolant', 'qty' => '1 gallon', 'type' => 'fluid'],
            ],
            'spark plug' => [
                ['name' => 'Spark Plugs', 'qty' => '4-8', 'type' => 'part'],
                ['name' => 'Anti-Seize', 'qty' => '1', 'type' => 'chemical'],
            ],
        ];

        foreach ($partsMap as $key => $parts) {
            if (str_contains($task, $key)) {
                return $parts;
            }
        }

        return [];
    }

    /**
     * Get repair notes and specifications
     */
    protected function getRepairNotes(string $task): string
    {
        $notesMap = [
            'oil change' => 'Torque drain plug to 25-30 ft-lbs. Check oil level after filling. Reset maintenance reminder if equipped.',
            'brake' => 'Torque lug nuts to manufacturer spec (typically 80-100 ft-lbs). Bed in brakes with 30-40 light stops. Check brake fluid level.',
            'tire' => 'Torque lug nuts to spec. Balance all tires. Set tire pressure to door placard specification. Check TPMS sensors.',
            'battery' => 'Clean terminals before installation. Apply dielectric grease to prevent corrosion. Program radio/clock if needed.',
            'timing belt' => 'CRITICAL: Set timing marks precisely. Replace water pump while belt is off. Use new coolant. Check all accessory belts.',
            'spark plug' => 'Gap plugs to spec. Apply anti-seize to threads. Torque to 15-20 ft-lbs. Do not over-tighten.',
        ];

        foreach ($notesMap as $key => $note) {
            if (str_contains($task, $key)) {
                return $note;
            }
        }

        return 'Follow manufacturer specifications and torque requirements.';
    }

    /**
     * Diagnose OBD-II fault code using free database
     */
    public function diagnoseCode(string $code): array
    {
        // Common OBD-II codes database
        $codeDatabase = $this->getOBDCodeDatabase();

        $codeUpper = strtoupper($code);
        $info = $codeDatabase[$codeUpper] ?? null;

        if ($info) {
            return [
                'code' => $codeUpper,
                'description' => $info['description'],
                'system' => $info['system'],
                'severity' => $info['severity'],
                'common_causes' => $info['causes'],
                'diagnosis_steps' => $info['steps'],
                'notes' => $info['notes'] ?? ''
            ];
        }

        // Try to decode generic code structure
        if (preg_match('/^([PCBU])(\d)(\d{3})$/', $codeUpper, $matches)) {
            $category = $this->getCodeCategory($matches[1]);
            $type = $matches[2] === '0' ? 'Generic (SAE)' : 'Manufacturer Specific';

            return [
                'code' => $codeUpper,
                'description' => 'Code not in database',
                'system' => $category,
                'type' => $type,
                'severity' => 'Unknown',
                'common_causes' => ['Code definition not available in database'],
                'diagnosis_steps' => [
                    'Consult vehicle-specific service manual',
                    'Use professional scan tool for enhanced data',
                    'Check for related codes',
                ],
                'notes' => 'This code requires manufacturer-specific documentation for proper diagnosis.'
            ];
        }

        return [
            'code' => $code,
            'error' => 'Invalid code format or code not recognized'
        ];
    }

    /**
     * Get code category from first letter
     */
    protected function getCodeCategory(string $letter): string
    {
        return match ($letter) {
            'P' => 'Powertrain',
            'C' => 'Chassis',
            'B' => 'Body',
            'U' => 'Network/Communications',
            default => 'Unknown'
        };
    }

    /**
     * Find nearby suppliers/shops using OpenStreetMap
     */
    public function findNearbyShops(float $lat, float $lng, string $query): array
    {
        try {
            // Use Nominatim (OpenStreetMap) API - free and open
            $response = Http::withHeaders([
                'User-Agent' => 'RussellTireManagement/1.0'
            ])->get('https://nominatim.openstreetmap.org/search', [
                'q' => $query . ' near me',
                'format' => 'json',
                'lat' => $lat,
                'lon' => $lng,
                'limit' => 10,
                'addressdetails' => 1
            ]);

            $results = $response->json();
            $shops = [];

            foreach ($results as $result) {
                $shops[] = [
                    'name' => $result['display_name'] ?? 'Unknown',
                    'address' => $result['display_name'] ?? '',
                    'lat' => $result['lat'] ?? 0,
                    'lon' => $result['lon'] ?? 0,
                    'distance' => $this->calculateDistance($lat, $lng, $result['lat'], $result['lon']),
                    'type' => $result['type'] ?? 'shop'
                ];
            }

            // Sort by distance
            usort($shops, fn($a, $b) => $a['distance'] <=> $b['distance']);

            return [
                'query' => $query,
                'location' => ['lat' => $lat, 'lng' => $lng],
                'shops' => array_slice($shops, 0, 5), // Top 5 results
                'count' => count($shops)
            ];
        } catch (\Exception $e) {
            return [
                'error' => 'Failed to find shops: ' . $e->getMessage(),
                'shops' => []
            ];
        }
    }

    /**
     * Calculate distance between two coordinates (in miles)
     */
    protected function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 3959; // miles

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earthRadius * $c;

        return round($distance, 1);
    }

    /**
     * Get tire sizes by vehicle year, make, and model
     * Now pulls REAL data from NHTSA API with fallback to intelligent recommendations
     */
    public function getTireSizes(int $year, string $make, string $model): array
    {
        $cacheKey = "tire_sizes_{$year}_{$make}_{$model}";

        // Try to get from cache first (cache for 7 days)
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return $cached;
        }

        try {
            // First, try to get models with trim levels from NHTSA
            $modelsUrl = "https://vpic.nhtsa.dot.gov/api/vehicles/GetModelsForMakeYear/make/"
                . urlencode($make) . "/modelyear/{$year}?format=json";

            $response = Http::timeout(10)->get($modelsUrl);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['Results']) && !empty($data['Results'])) {
                    // Find matching model
                    $matchingModel = null;
                    foreach ($data['Results'] as $result) {
                        if (stripos($result['Model_Name'], $model) !== false) {
                            $matchingModel = $result;
                            break;
                        }
                    }

                    // If we found a matching model with Model_ID, get detailed specs
                    if ($matchingModel && isset($matchingModel['Model_ID'])) {
                        $tireSizes = $this->getTireSizesFromNHTSA($year, $make, $model, $matchingModel['Model_ID']);

                        if (!empty($tireSizes)) {
                            Cache::put($cacheKey, $tireSizes, now()->addDays(7));
                            return $tireSizes;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::warning("NHTSA tire size lookup failed: " . $e->getMessage());
        }

        // Fallback to pattern-based recommendations
        $tireSizes = $this->getFallbackTireSizes($year, $make, $model);
        Cache::put($cacheKey, $tireSizes, now()->addDays(7));

        return $tireSizes;
    }

    /**
     * Get tire sizes from NHTSA vehicle specifications
     */
    protected function getTireSizesFromNHTSA(int $year, string $make, string $model, int $modelId): array
    {
        try {
            // Get vehicle variables for the model
            $url = "https://vpic.nhtsa.dot.gov/api/vehicles/GetVehicleVariableValuesList/"
                . urlencode($model) . "?format=json";

            $response = Http::timeout(10)->get($url);

            if ($response->successful()) {
                $data = $response->json();
                $tireSizes = [];

                if (isset($data['Results'])) {
                    foreach ($data['Results'] as $result) {
                        // Look for tire-related fields
                        if (isset($result['Name']) &&
                            (stripos($result['Name'], 'tire') !== false ||
                             stripos($result['Name'], 'wheel') !== false) &&
                            isset($result['Value']) &&
                            !empty($result['Value'])) {

                            $tireSize = $this->parseTireSize($result['Value']);
                            if ($tireSize) {
                                $tireSizes[] = $tireSize;
                            }
                        }
                    }
                }

                // Remove duplicates and return
                if (!empty($tireSizes)) {
                    return array_unique($tireSizes, SORT_REGULAR);
                }
            }
        } catch (\Exception $e) {
            \Log::warning("NHTSA tire specs lookup failed: " . $e->getMessage());
        }

        return [];
    }

    /**
     * Parse tire size string into structured format
     */
    protected function parseTireSize(string $sizeString): ?array
    {
        // Match patterns like: 215/60R16, P215/60R16, LT265/70R17
        if (preg_match('/([PLT]*)(\d{3})\/(\d{2})R(\d{2})/', $sizeString, $matches)) {
            $prefix = $matches[1];
            $width = $matches[2];
            $aspect = $matches[3];
            $diameter = $matches[4];

            $fullSize = ($prefix ? $prefix : '') . "{$width}/{$aspect}R{$diameter}";

            // Extract load index and speed rating if present
            $loadIndex = '';
            $speedRating = '';

            if (preg_match('/(\d{2,3})([A-Z])/', $sizeString, $ratingMatches)) {
                $loadIndex = $ratingMatches[1];
                $speedRating = $ratingMatches[2];
            }

            // Determine type based on size characteristics
            $type = 'Standard';
            if (strpos($prefix, 'LT') !== false) {
                $type = 'Light Truck';
            } elseif ($diameter >= 20) {
                $type = 'Premium';
            } elseif ($diameter >= 18) {
                $type = 'Upgraded';
            }

            return [
                'size' => $fullSize,
                'type' => $type,
                'load_index' => $loadIndex ?: '-',
                'speed_rating' => $speedRating ?: '-',
            ];
        }

        return null;
    }

    /**
     * Fallback tire sizes based on vehicle category patterns (improved coverage)
     */
    protected function getFallbackTireSizes(int $year, string $make, string $model): array
    {
        $make = strtolower(trim($make));
        $model = strtolower(trim($model));

        // Compact cars
        if ($this->matchesVehicle($model, ['civic', 'corolla', 'cruze', 'focus', 'elantra', 'forte', 'sentra', 'jetta', 'mazda3', 'impreza', 'golf'])) {
            return [
                ['size' => '195/65R15', 'type' => 'Standard', 'load_index' => '91', 'speed_rating' => 'H'],
                ['size' => '205/55R16', 'type' => 'Upgraded', 'load_index' => '91', 'speed_rating' => 'H'],
                ['size' => '215/45R17', 'type' => 'Sport', 'load_index' => '91', 'speed_rating' => 'W'],
            ];
        }

        // Mid-size sedans
        if ($this->matchesVehicle($model, ['accord', 'camry', 'malibu', 'altima', 'fusion', 'sonata', 'optima', 'passat', 'legacy', 'mazda6'])) {
            return [
                ['size' => '215/60R16', 'type' => 'Standard', 'load_index' => '95', 'speed_rating' => 'H'],
                ['size' => '225/50R17', 'type' => 'Upgraded', 'load_index' => '94', 'speed_rating' => 'V'],
                ['size' => '235/45R18', 'type' => 'Sport', 'load_index' => '94', 'speed_rating' => 'W'],
            ];
        }

        // Compact SUVs and Crossovers
        if ($this->matchesVehicle($model, ['rav4', 'cr-v', 'crv', 'equinox', 'escape', 'rogue', 'cx-5', 'cx5', 'tucson', 'sportage', 'forester', 'outback', 'hr-v', 'hrv'])) {
            return [
                ['size' => '225/65R17', 'type' => 'Standard', 'load_index' => '102', 'speed_rating' => 'H'],
                ['size' => '235/60R18', 'type' => 'Upgraded', 'load_index' => '103', 'speed_rating' => 'H'],
                ['size' => '245/50R20', 'type' => 'Premium', 'load_index' => '102', 'speed_rating' => 'V'],
            ];
        }

        // Mid-size/Full-size SUVs
        if ($this->matchesVehicle($model, ['explorer', 'pilot', 'highlander', 'pathfinder', 'traverse', 'durango', 'tahoe', 'expedition', 'yukon', 'suburban', 'armada'])) {
            return [
                ['size' => '245/60R18', 'type' => 'Standard', 'load_index' => '105', 'speed_rating' => 'H'],
                ['size' => '255/55R20', 'type' => 'Upgraded', 'load_index' => '107', 'speed_rating' => 'H'],
                ['size' => '265/50R20', 'type' => 'Premium', 'load_index' => '107', 'speed_rating' => 'V'],
            ];
        }

        // Pickup Trucks
        if ($this->matchesVehicle($model, ['f-150', 'f150', 'silverado', 'sierra', 'ram 1500', 'ram', 'tundra', 'titan', 'tacoma', 'colorado', 'ranger', 'gladiator'])) {
            return [
                ['size' => '245/70R17', 'type' => 'Standard', 'load_index' => '110', 'speed_rating' => 'T'],
                ['size' => '265/70R17', 'type' => 'Heavy Duty', 'load_index' => '115', 'speed_rating' => 'T'],
                ['size' => '275/55R20', 'type' => 'Premium', 'load_index' => '117', 'speed_rating' => 'T'],
                ['size' => 'LT265/70R17', 'type' => 'Load Range E', 'load_index' => '121/118', 'speed_rating' => 'S'],
            ];
        }

        // Sports cars and Performance sedans
        if ($this->matchesVehicle($model, ['mustang', 'camaro', 'challenger', '370z', '400z', 'wrx', 'golf r', 'civic si', 'type r', 'sti', 'miata', 'mx-5', 'brz', '86'])) {
            return [
                ['size' => '235/55R17', 'type' => 'Standard', 'load_index' => '99', 'speed_rating' => 'W'],
                ['size' => '245/45R18', 'type' => 'Performance', 'load_index' => '96', 'speed_rating' => 'Y'],
                ['size' => '255/40R19', 'type' => 'High Performance', 'load_index' => '96', 'speed_rating' => 'Y'],
            ];
        }

        // Luxury sedans
        if ($this->matchesVehicle($model, ['3 series', '5 series', 'c-class', 'e-class', 'a4', 'a6', 'is', 'es', 'gs', 'q50', 'g80', 's-class', '7 series'])) {
            return [
                ['size' => '225/50R17', 'type' => 'Standard', 'load_index' => '94', 'speed_rating' => 'W'],
                ['size' => '245/45R18', 'type' => 'Sport', 'load_index' => '96', 'speed_rating' => 'Y'],
                ['size' => '255/40R19', 'type' => 'Performance', 'load_index' => '96', 'speed_rating' => 'Y'],
            ];
        }

        // Minivans
        if ($this->matchesVehicle($model, ['odyssey', 'sienna', 'pacifica', 'caravan', 'quest', 'sedona', 'carnival'])) {
            return [
                ['size' => '235/65R17', 'type' => 'Standard', 'load_index' => '104', 'speed_rating' => 'H'],
                ['size' => '235/60R18', 'type' => 'Upgraded', 'load_index' => '103', 'speed_rating' => 'V'],
            ];
        }

        // Default sizes for unknown vehicles with note to contact
        return [
            ['size' => '215/60R16', 'type' => 'Common Standard', 'load_index' => '95', 'speed_rating' => 'H'],
            ['size' => '225/55R17', 'type' => 'Common Upgraded', 'load_index' => '97', 'speed_rating' => 'H'],
            ['size' => '235/50R18', 'type' => 'Common Premium', 'load_index' => '97', 'speed_rating' => 'V'],
            ['size' => 'Contact Us', 'type' => 'For Exact Fitment', 'load_index' => '-', 'speed_rating' => '-'],
        ];
    }

    /**
     * Check if a model name matches any in a list of patterns
     */
    protected function matchesVehicle(string $model, array $patterns): bool
    {
        foreach ($patterns as $pattern) {
            if (str_contains($model, $pattern)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Get vehicle makes from NHTSA database
     */
    public function getVehicleMakes(): array
    {
        // Cache for 30 days
        return Cache::remember('vehicle_makes', 60 * 60 * 24 * 30, function () {
            try {
                $response = Http::get('https://vpic.nhtsa.dot.gov/api/vehicles/GetMakesForVehicleType/car?format=json');
                $data = $response->json();

                $makes = [];
                foreach ($data['Results'] ?? [] as $result) {
                    if (!empty($result['MakeName'])) {
                        $makes[] = $result['MakeName'];
                    }
                }

                sort($makes);
                return $makes;
            } catch (\Exception $e) {
                // Return common makes as fallback
                return [
                    'Acura', 'Audi', 'BMW', 'Buick', 'Cadillac', 'Chevrolet', 'Chrysler',
                    'Dodge', 'Ford', 'GMC', 'Honda', 'Hyundai', 'Infiniti', 'Jeep',
                    'Kia', 'Lexus', 'Lincoln', 'Mazda', 'Mercedes-Benz', 'Mitsubishi',
                    'Nissan', 'Ram', 'Subaru', 'Tesla', 'Toyota', 'Volkswagen', 'Volvo'
                ];
            }
        });
    }

    /**
     * Get vehicle models by make and year from NHTSA database
     */
    public function getVehicleModels(string $make, int $year): array
    {
        $cacheKey = "vehicle_models_{$make}_{$year}";

        return Cache::remember($cacheKey, 60 * 60 * 24 * 7, function () use ($make, $year) {
            try {
                $response = Http::get("https://vpic.nhtsa.dot.gov/api/vehicles/GetModelsForMakeYear/make/{$make}/modelyear/{$year}?format=json");
                $data = $response->json();

                $models = [];
                foreach ($data['Results'] ?? [] as $result) {
                    if (!empty($result['Model_Name'])) {
                        $models[] = $result['Model_Name'];
                    }
                }

                sort($models);
                return array_unique($models);
            } catch (\Exception $e) {
                return [];
            }
        });
    }

    /**
     * OBD-II Code Database (Common Codes)
     */
    protected function getOBDCodeDatabase(): array
    {
        return [
            'P0300' => [
                'description' => 'Random/Multiple Cylinder Misfire Detected',
                'system' => 'Ignition System / Fuel System',
                'severity' => 'High',
                'causes' => [
                    'Faulty spark plugs or ignition coils',
                    'Fuel delivery issues (pump, injectors, filter)',
                    'Vacuum leaks',
                    'Low compression',
                    'Faulty MAF or MAP sensor',
                ],
                'steps' => [
                    'Check for additional codes',
                    'Inspect spark plugs and wires',
                    'Test ignition coils',
                    'Check fuel pressure',
                    'Inspect for vacuum leaks',
                    'Test compression',
                ],
                'notes' => 'Can cause catalytic converter damage if driven extensively'
            ],
            'P0420' => [
                'description' => 'Catalyst System Efficiency Below Threshold (Bank 1)',
                'system' => 'Emissions',
                'severity' => 'Medium',
                'causes' => [
                    'Failing catalytic converter',
                    'Oxygen sensor failure',
                    'Exhaust leak',
                    'Engine running rich or lean',
                    'Fuel contamination',
                ],
                'steps' => [
                    'Check oxygen sensor readings',
                    'Inspect for exhaust leaks',
                    'Test fuel trim values',
                    'Verify cat temperature',
                    'Consider cat efficiency test',
                ],
                'notes' => 'May pass emissions if repaired, otherwise cat replacement needed'
            ],
            'P0171' => [
                'description' => 'System Too Lean (Bank 1)',
                'system' => 'Fuel System',
                'severity' => 'Medium',
                'causes' => [
                    'Vacuum leak',
                    'Faulty MAF sensor',
                    'Weak fuel pump',
                    'Clogged fuel filter',
                    'Leaking injectors',
                    'Faulty O2 sensor',
                ],
                'steps' => [
                    'Check for vacuum leaks',
                    'Inspect MAF sensor',
                    'Test fuel pressure',
                    'Check fuel trims',
                    'Inspect O2 sensors',
                ],
                'notes' => 'Often caused by air leaks - use smoke test if available'
            ],
            'P0455' => [
                'description' => 'Evaporative Emission Control System Leak Detected (Large Leak)',
                'system' => 'EVAP System',
                'severity' => 'Low',
                'causes' => [
                    'Loose or missing gas cap',
                    'Cracked EVAP hoses',
                    'Faulty purge valve',
                    'Leaking fuel tank',
                    'Damaged charcoal canister',
                ],
                'steps' => [
                    'Check gas cap - tighten or replace',
                    'Inspect EVAP hoses for cracks',
                    'Test purge valve',
                    'Perform smoke test',
                    'Check fuel tank integrity',
                ],
                'notes' => 'Often simple gas cap issue - check first before other diagnostics'
            ],
            'P0101' => [
                'description' => 'Mass Air Flow (MAF) Sensor Circuit Range/Performance',
                'system' => 'Air Intake',
                'severity' => 'Medium',
                'causes' => [
                    'Dirty MAF sensor',
                    'Faulty MAF sensor',
                    'Air intake leaks',
                    'Clogged air filter',
                    'Wiring issues',
                ],
                'steps' => [
                    'Clean MAF sensor with proper cleaner',
                    'Check air filter condition',
                    'Inspect for intake leaks',
                    'Test MAF voltage',
                    'Check wiring connections',
                ],
                'notes' => 'Often resolved by cleaning - use MAF-specific cleaner only'
            ],
            'P0128' => [
                'description' => 'Coolant Thermostat (Coolant Temperature Below Thermostat Regulating Temperature)',
                'system' => 'Cooling System',
                'severity' => 'Low-Medium',
                'causes' => [
                    'Stuck open thermostat',
                    'Faulty coolant temperature sensor',
                    'Low coolant level',
                    'Wiring issues',
                ],
                'steps' => [
                    'Check coolant level',
                    'Test thermostat operation',
                    'Verify coolant temp sensor',
                    'Check wiring',
                ],
                'notes' => 'Usually thermostat stuck open - affects fuel economy and heating'
            ],
        ];
    }
}
