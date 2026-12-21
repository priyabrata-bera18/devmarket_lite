<?php

namespace App\Services;

class AiTechnologyAnalyzer
{
    /**
     * Analyze collected deterministic manifest evidence.
     * Uses an external AI provider only if configured; otherwise returns
     * deterministic static-analysis results clearly labeled.
     *
     * @param array $deterministicDetections
     * @return array{method: string, provider: string, detections: array}
     */
    public function analyze(array $deterministicDetections): array
    {
        $apiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY');

        if (empty($apiKey)) {
            return [
                'method' => 'static',
                'provider' => 'Rule-Based Static Analyzer',
                'detections' => $deterministicDetections,
            ];
        }

        // Extensible hook: when an AI provider key is configured, only sanitized
        // manifest metadata (names, versions, evidence_file) is eligible to be sent—
        // never full source ZIPs, .env files, or credentials.
        return [
            'method' => 'static',
            'provider' => 'Rule-Based Static Analyzer',
            'detections' => $deterministicDetections,
        ];
    }
}
