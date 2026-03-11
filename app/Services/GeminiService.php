<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected $apiKey;
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1beta';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    /**
     * Diagnose DTC code using Gemini AI with Google Search grounding
     */
    public function diagnoseCode(string $code, ?string $vehicle = null): array
    {
        try {
            $prompt = "FAULT_ANALYSIS_DTC: {$code}" . ($vehicle ? " UNIT: {$vehicle}" : '') . "

REQUIRED_FIELDS:
1. COMPONENT_ROLE: Primary function.
2. SET_LOGIC: Criteria for triggering.
3. COMMON_ROOT_CAUSES: Top 5 mechanical/electrical.
4. STEP_BY_STEP: Numbered diagnostic flow.
5. TORQUE_ELEC_SPECS: Ranges.

DRY TECHNICAL TONE. NO INTRO.";

            $response = $this->generateContentWithSearch($prompt, 'Expert technical editor. Dry, structured, handbook terminology only.');

            return [
                'code' => $code,
                'explanation' => $response['text'] ?? 'Diagnostic data unavailable.',
                'sources' => $response['sources'] ?? []
            ];
        } catch (\Exception $e) {
            Log::error('Gemini diagnoseCode error: ' . $e->getMessage());
            return [
                'code' => $code,
                'explanation' => 'Error: ' . $e->getMessage(),
                'sources' => []
            ];
        }
    }

    /**
     * Get labor and parts information using Gemini AI
     */
    public function lookupLaborAndParts(string $year, string $make, string $model, string $task): array
    {
        try {
            $prompt = "SERVICE_TASK: {$year} {$make} {$model} - {$task}

FIELDS:
1. SRT_LABOR: Direct & Related OPS.
2. MANIFEST: Part descriptions, fluids, hardware.
3. TOOLS: Specialized OE equipment.
4. CALLOUTS: Component ID sequence.
5. REPAIR_NOTES: Torque specs, sealant, one-time-use items.

DATA ONLY. NO CONVERSATION.";

            $response = $this->generateContentWithSearch($prompt, 'Service manual publisher. Structured, professional industry terminology.');

            return [
                'text' => $response['text'] ?? 'No information found.',
                'sources' => $response['sources'] ?? []
            ];
        } catch (\Exception $e) {
            Log::error('Gemini lookupLaborAndParts error: ' . $e->getMessage());
            return [
                'text' => 'Error: ' . $e->getMessage(),
                'sources' => []
            ];
        }
    }

    /**
     * Find repair videos using Gemini AI
     */
    public function findRepairVideos(string $vehicle, string $task): array
    {
        try {
            $prompt = "Find professional high-quality YouTube repair tutorial videos for: {$vehicle} - {$task}.
List the best step-by-step repair videos from YouTube showing the complete procedure.";

            $response = $this->generateContentWithSearch($prompt, 'You are a specialized automotive research assistant. Your primary goal is to find YouTube repair tutorial videos. Always include YouTube video links in your search results.');

            $sources = $response['sources'] ?? [];

            // Filter for video sources - check for youtube in URI
            $videos = array_filter($sources, function($source) {
                $uri = strtolower($source['uri'] ?? '');
                return str_contains($uri, 'youtube.com') ||
                       str_contains($uri, 'youtu.be') ||
                       str_contains($uri, 'video');
            });

            // If no YouTube videos found, return all sources as they might be helpful
            if (empty($videos) && !empty($sources)) {
                return array_slice($sources, 0, 5); // Return first 5 sources
            }

            return array_values($videos);
        } catch (\Exception $e) {
            Log::error('Gemini findRepairVideos error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Generate content with Google Search grounding
     */
    protected function generateContentWithSearch(string $prompt, string $systemInstruction): array
    {
        $url = "{$this->baseUrl}/models/gemini-2.5-flash:generateContent?key={$this->apiKey}";

        $response = Http::timeout(30)->post($url, [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ],
            'tools' => [
                ['googleSearch' => new \stdClass()]
            ],
            'systemInstruction' => [
                'parts' => [['text' => $systemInstruction]]
            ]
        ]);

        if (!$response->successful()) {
            throw new \Exception('Gemini API request failed: ' . $response->body());
        }

        $data = $response->json();
        $candidate = $data['candidates'][0] ?? null;

        if (!$candidate) {
            throw new \Exception('No response from Gemini API');
        }

        // Extract text
        $text = '';
        foreach ($candidate['content']['parts'] ?? [] as $part) {
            if (isset($part['text'])) {
                $text .= $part['text'];
            }
        }

        // Extract sources from grounding metadata
        $sources = [];
        $groundingChunks = $candidate['groundingMetadata']['groundingChunks'] ?? [];

        foreach ($groundingChunks as $chunk) {
            if (isset($chunk['web'])) {
                $sources[] = [
                    'title' => $chunk['web']['title'] ?? 'Source',
                    'uri' => $chunk['web']['uri'] ?? ''
                ];
            }
        }

        return [
            'text' => $text,
            'sources' => $sources
        ];
    }

    /**
     * Generate technical schematic using Gemini image generation
     */
    public function generateSchematic(string $vehicle, string $task): ?string
    {
        try {
            // Note: Image generation requires specific model and may not be available with all API keys
            // This is a placeholder that returns a descriptive response instead
            $prompt = "Create a detailed technical description for a service manual schematic of: {$vehicle} - {$task}. Include component layout, part callouts, and assembly sequence.";

            $response = $this->generateContentWithSearch($prompt, 'You are a technical illustrator. Provide detailed component descriptions as if creating a service manual diagram.');

            $description = $response['text'] ?? 'Schematic generation unavailable. Please refer to the official service manual for detailed diagrams.';

            // Return a text description instead of image for now
            // Image generation requires imagen model which may not be available
            return 'text:' . $description;
        } catch (\Exception $e) {
            Log::error('Gemini generateSchematic error: ' . $e->getMessage());
            return null;
        }
    }
}
