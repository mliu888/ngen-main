<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class NhtsaService
{
    private const RECALLS_BASE    = 'https://api.nhtsa.gov/recalls/recallsByVehicle';
    private const COMPLAINTS_BASE = 'https://api.nhtsa.gov/complaints/complaintsByVehicle';
    private const RATINGS_BASE    = 'https://api.nhtsa.gov/SafetyRatings';
    private const CACHE_TTL       = 60 * 24; // 24 hours (minutes)

    public function getRecalls(string $make, string $model, int $year): array
    {
        $key = "nhtsa_recalls_{$make}_{$model}_{$year}";

        return Cache::remember($key, now()->addHours(24), function () use ($make, $model, $year) {
            try {
                $response = Http::timeout(10)->get(self::RECALLS_BASE, [
                    'make'       => $make,
                    'model'      => $model,
                    'modelYear'  => $year,
                ]);

                if (!$response->ok()) return ['results' => [], 'count' => 0, 'error' => null];

                $data    = $response->json();
                $results = $data['results'] ?? [];

                return [
                    'count'   => count($results),
                    'results' => array_map(fn($r) => [
                        'campaign'    => $r['NHTSACampaignNumber'] ?? '',
                        'date'        => $r['ReportReceivedDate'] ?? '',
                        'component'   => $r['Component'] ?? '',
                        'summary'     => $r['Summary'] ?? '',
                        'consequence' => $r['Consequence'] ?? '',
                        'remedy'      => $r['Remedy'] ?? '',
                        'notes'       => $r['Notes'] ?? '',
                    ], $results),
                    'error' => null,
                ];
            } catch (\Exception $e) {
                return ['count' => 0, 'results' => [], 'error' => $e->getMessage()];
            }
        });
    }

    public function getComplaints(string $make, string $model, int $year): array
    {
        $key = "nhtsa_complaints_{$make}_{$model}_{$year}";

        return Cache::remember($key, now()->addHours(24), function () use ($make, $model, $year) {
            try {
                $response = Http::timeout(10)->get(self::COMPLAINTS_BASE, [
                    'make'       => $make,
                    'model'      => $model,
                    'modelYear'  => $year,
                ]);

                if (!$response->ok()) return ['results' => [], 'count' => 0, 'error' => null];

                $data    = $response->json();
                $results = $data['results'] ?? [];

                // Group by component, count, show top 5
                $grouped = [];
                foreach ($results as $r) {
                    $component = $r['components'] ?? 'Unknown';
                    $grouped[$component] = ($grouped[$component] ?? 0) + 1;
                }
                arsort($grouped);

                return [
                    'count'   => count($results),
                    'grouped' => array_slice($grouped, 0, 8, true),
                    'results' => array_slice(array_map(fn($r) => [
                        'date'       => $r['dateOfIncident'] ?? '',
                        'component'  => $r['components'] ?? '',
                        'summary'    => $r['description'] ?? '',
                        'crash'      => $r['crash'] ?? false,
                        'fire'       => $r['fire'] ?? false,
                        'injuries'   => $r['numberOfInjuries'] ?? 0,
                    ], $results), 0, 10),
                    'error' => null,
                ];
            } catch (\Exception $e) {
                return ['count' => 0, 'grouped' => [], 'results' => [], 'error' => $e->getMessage()];
            }
        });
    }

    public function getSafetyRatings(string $make, string $model, int $year): array
    {
        $key = "nhtsa_ratings_{$make}_{$model}_{$year}";

        return Cache::remember($key, now()->addHours(24), function () use ($make, $model, $year) {
            try {
                // Step 1: get vehicle IDs for year/make/model
                $response = Http::timeout(10)->get(self::RATINGS_BASE . "/modelyear/{$year}/make/{$make}/model/{$model}");

                if (!$response->ok()) return ['ratings' => [], 'error' => null];

                $vehicles = $response->json()['Results'] ?? [];

                if (empty($vehicles)) return ['ratings' => [], 'error' => null];

                // Step 2: get ratings for first variant
                $vehicleId = $vehicles[0]['VehicleId'];
                $ratingResponse = Http::timeout(10)->get(self::RATINGS_BASE . "/VehicleId/{$vehicleId}");

                $ratingData = $ratingResponse->json()['Results'][0] ?? [];

                return [
                    'ratings' => [
                        'overall'         => $ratingData['OverallStarRating'] ?? 'N/A',
                        'front_crash'     => $ratingData['FrontCrashDriversideStars'] ?? 'N/A',
                        'side_crash'      => $ratingData['SideCrashDriversideStars'] ?? 'N/A',
                        'rollover'        => $ratingData['RolloverStars'] ?? 'N/A',
                        'front_crash_pct' => $ratingData['FrontCrashPassengersideStars'] ?? 'N/A',
                    ],
                    'variants' => count($vehicles),
                    'error' => null,
                ];
            } catch (\Exception $e) {
                return ['ratings' => [], 'error' => $e->getMessage()];
            }
        });
    }
}
