<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ClinicalSupportService
{
    private const SYSTEM_PROMPT = 'You are a clinical support AI. Given patient symptoms from a medical consultation, suggest possible conditions and common first-line medications. Rules: Suggestions only, NOT prescriptions; Doctor makes final decisions; Use only symptoms provided; Suggest common treatments only (no rare/experimental drugs); If information is insufficient, return "Unknown"; Output VALID JSON ONLY.';

    private const USER_PROMPT_TEMPLATE = 'Analyze the following symptoms and return valid JSON only with this structure: {"conditions": [...], "recommended_medications": [...]} Symptoms: [SYMPTOMS]';

    public function analyzeSymptoms(string $symptoms): array
    {
        $symptoms = trim($symptoms);

        if ($symptoms === '') {
            return [
                'conditions' => ['Unknown'],
                'recommended_medications' => ['Unknown'],
            ];
        }

        if ((bool) config('services.flextoken_gateway.mock', true)) {
            return [
                'conditions' => ['Upper respiratory tract infection', 'Seasonal allergic rhinitis'],
                'recommended_medications' => ['Acetaminophen', 'Cetirizine'],
            ];
        }

        $payload = $this->getClinicalAnalysis(
            str_replace('[SYMPTOMS]', $symptoms, self::USER_PROMPT_TEMPLATE)
        );

        if ($payload === null) {
            throw new RuntimeException('Clinical support gateway request failed.');
        }

        $parsed = $this->parseGatewayPayload($payload);

        return [
            'conditions' => $this->normalizeStringList($parsed['conditions'] ?? ['Unknown']),
            'recommended_medications' => $this->normalizeStringList($parsed['recommended_medications'] ?? ['Unknown']),
        ];
    }

    public function getClinicalAnalysis(string $userContent): ?array
    {
        try {
            $chatPath = config('services.flextoken_gateway.chat_path', '/chat/completions');
            $timeout = (int) config('services.flextoken_gateway.timeout', 60);
            $verify = config('services.flextoken_gateway.verify_ssl', true);
            $caBundle = config('services.flextoken_gateway.ca_bundle');

            $verifyOption = $verify;
            if ($verify && is_string($caBundle) && trim($caBundle) !== '') {
                $verifyOption = $caBundle;
            }

            $response = Http::withOptions([
                'verify' => $verifyOption,
            ])->withHeaders([
                'Authorization' => 'Bearer ' . config('services.flextoken_gateway.bearer_token'),
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout($timeout)->post(
                rtrim((string) config('services.flextoken_gateway.base_url'), '/') . $chatPath,
                [
                    'model' => config('services.flextoken_gateway.model', 'qwen2.5'),
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => self::SYSTEM_PROMPT,
                        ],
                        [
                            'role' => 'user',
                            'content' => $userContent,
                        ],
                    ],
                    'max_completion_tokens' => 508,
                    'temperature' => 0.1,
                    'top_p' => 0.9,
                ]
            );

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Flextoken API Error: ' . $response->body());
            return null;
        } catch (\Exception $exception) {
            Log::error('API Connection Failed: ' . $exception->getMessage());
            return null;
        }
    }

    private function parseGatewayPayload(array $payload): array
    {
        if (isset($payload['conditions']) || isset($payload['recommended_medications'])) {
            return $payload;
        }

        $content = Arr::get($payload, 'choices.0.message.content')
            ?? Arr::get($payload, 'result')
            ?? Arr::get($payload, 'data.output')
            ?? '';

        if (! is_string($content) || trim($content) === '') {
            return [
                'conditions' => ['Unknown'],
                'recommended_medications' => ['Unknown'],
            ];
        }

        $parsed = json_decode($content, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($parsed)) {
            return $parsed;
        }

        if (preg_match('/\{.*\}/s', $content, $matches) === 1) {
            $extracted = json_decode($matches[0], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($extracted)) {
                return $extracted;
            }
        }

        return [
            'conditions' => ['Unknown'],
            'recommended_medications' => ['Unknown'],
        ];
    }

    private function normalizeStringList(mixed $value): array
    {
        if (! is_array($value) || $value === []) {
            return ['Unknown'];
        }

        $items = array_values(array_filter(array_map(static function ($item) {
            if (is_string($item)) {
                $trimmed = trim($item);
                return $trimmed !== '' ? $trimmed : null;
            }

            return null;
        }, $value)));

        return $items !== [] ? $items : ['Unknown'];
    }
}
