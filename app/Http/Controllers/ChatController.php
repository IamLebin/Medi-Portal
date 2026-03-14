<?php

namespace App\Http\Controllers;

use App\Services\ClinicalSupportService;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ChatController extends Controller
{
    public function conversation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message'       => ['required', 'string'],
            'system_prompt' => ['nullable', 'string'],
            'temperature'   => ['nullable', 'numeric'],
            'max_completion_tokens' => ['nullable', 'integer'],
            'max_tokens'    => ['nullable', 'integer'],
        ]);

        $baseUrl  = config('services.flextoken_gateway.base_url');
        $token    = config('services.flextoken_gateway.bearer_token');
        $model    = config('services.flextoken_gateway.model', 'qwen2.5');
        $chatPath = config('services.flextoken_gateway.chat_path', '/chat/completions');
        $timeout  = (int) config('services.flextoken_gateway.timeout', 60);
        $verify   = config('services.flextoken_gateway.verify_ssl', true);
        $caBundle = config('services.flextoken_gateway.ca_bundle');

        if (empty($baseUrl) || empty($token)) {
            return response()->json([
                'message' => 'Flextoken gateway is not configured.',
            ], 500);
        }

        $verifyOption = $verify;
        if ($verify && is_string($caBundle) && trim($caBundle) !== '') {
            $verifyOption = $caBundle;
        }

        $messages = [];
        if (! empty($validated['system_prompt'])) {
            $messages[] = ['role' => 'system', 'content' => $validated['system_prompt']];
        }
        $messages[] = ['role' => 'user', 'content' => $validated['message']];

        try {
            $httpResponse = Http::withOptions([
                'verify' => $verifyOption,
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout($timeout)->post(rtrim($baseUrl, '/') . $chatPath, [
                'model'       => $model,
                'messages'    => $messages,
                'temperature' => $validated['temperature'] ?? 0.7,
                'max_completion_tokens'  => $validated['max_completion_tokens'] ?? $validated['max_tokens'] ?? 512,
            ]);

            $decoded = $httpResponse->json();

            if ($decoded === null) {
                return response()->json([
                    'message'      => 'API returned a non-JSON response.',
                    'raw_response' => $httpResponse->body(),
                ], $httpResponse->status() ?: 500);
            }

            return response()->json($decoded, $httpResponse->status());
        } catch (\Exception $e) {
            Log::error('conversation error: ' . $e->getMessage());
            return response()->json(['message' => 'Chat error: ' . $e->getMessage()], 500);
        }
    }

    public function generateSoap(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'transcript'   => ['required', 'string'],
            'patient_name' => ['nullable', 'string', 'max:200'],
        ]);

        $baseUrl  = config('services.flextoken_gateway.base_url');
        $token    = config('services.flextoken_gateway.bearer_token');
        $model    = config('services.flextoken_gateway.model', 'qwen2.5');
        $chatPath = config('services.flextoken_gateway.chat_path', '/chat/completions');
        $timeout  = (int) config('services.flextoken_gateway.timeout', 60);
        $verify   = config('services.flextoken_gateway.verify_ssl', true);
        $caBundle = config('services.flextoken_gateway.ca_bundle');
        $isMock   = config('services.flextoken_gateway.mock', true);

        // Temporary runtime config verification log for hackathon debugging.
        Log::info('Flextoken runtime config (generateSoap)', [
            'base_url' => $baseUrl,
            'chat_path' => $chatPath,
            'model' => $model,
            'timeout' => $timeout,
            'verify_ssl' => $verify,
            'ca_bundle' => $caBundle,
            'mock' => $isMock,
            'token_suffix' => is_string($token) && $token !== '' ? substr($token, -6) : null,
            'transcript_length' => strlen($validated['transcript'] ?? ''),
        ]);

        $patientCtx = ! empty($validated['patient_name'])
            ? ' Patient: ' . $validated['patient_name'] . '.'
            : '';

        $systemPrompt = 'You are a medical documentation assistant.' . $patientCtx
            . ' Analyze the consultation transcript and generate the full consultation form content.'
            . ' Respond ONLY with valid JSON (no markdown) containing these keys:'
            . ' soap (object with subjective, objective, assessment, plan strings),'
            . ' symptoms (string), summary (string), chief_complaint (string),'
            . ' doctor_notes (string),'
            . ' vitals (object with blood_pressure, heart_rate, temperature strings).'
            . ' If data is not stated explicitly, infer conservatively from the transcript or return an empty string.';

        // Return a structured fallback when in mock mode or credentials are missing
        if ($isMock || empty($baseUrl) || empty($token)) {
            return response()->json([
                'soap' => [
                    'subjective' => 'Patient presents with: ' . $validated['transcript'],
                    'objective'  => 'Vitals and examination findings pending.',
                    'assessment' => 'Assessment pending physician review.',
                    'plan'       => 'Follow standard clinical protocol and schedule follow-up.',
                ],
                'symptoms'        => 'See transcript.',
                'summary'         => $validated['transcript'],
                'chief_complaint' => 'See transcript.',
                'doctor_notes'    => 'AI summary generated from transcript: ' . $validated['transcript'],
                'vitals'          => ['blood_pressure' => '', 'heart_rate' => '', 'temperature' => ''],
            ]);
        }

        try {
            $requestPayload = [
                'model'       => $model,
                'messages'    => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => 'Generate a SOAP note from this transcript: ' . $validated['transcript']],
                ],
                'temperature' => 0.3,
                'max_completion_tokens' => 800,
            ];

            $httpResponse = $this->flextokenHttpClient()
                ->withToken($token)
                ->acceptJson()
                ->post(rtrim($baseUrl, '/') . $chatPath, $requestPayload);

            $rawBody = (string) $httpResponse->body();
            if (trim($rawBody) === '') {
                Log::error('generateSoap: empty response body from provider', [
                    'status' => $httpResponse->status(),
                ]);

                return response()->json([
                    'message' => 'AI provider returned an empty response body.',
                    'status' => $httpResponse->status(),
                ], 502);
            }

            $responseData = $httpResponse->json();
            if (! is_array($responseData)) {
                return response()->json([
                    'message' => 'AI provider returned non-JSON response.',
                    'status' => $httpResponse->status(),
                    'raw_preview' => substr($rawBody, 0, 400),
                ], 502);
            }

            if (! $httpResponse->successful()) {
                return response()->json([
                    'message' => 'AI provider request failed.',
                    'status' => $httpResponse->status(),
                    'raw' => $responseData,
                ], $httpResponse->status());
            }

            $aiText = $this->extractAssistantText($responseData);

            if ($aiText !== '') {
                $parsed = json_decode($aiText, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($parsed) && isset($parsed['soap'])) {
                    return response()->json($parsed);
                }

                if (preg_match('/\{[\s\S]*\}/', $aiText, $matches) === 1) {
                    $extracted = json_decode($matches[0], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($extracted) && isset($extracted['soap'])) {
                        return response()->json($extracted);
                    }
                }
            }

            return response()->json([
                'soap' => [
                    'subjective' => $aiText !== '' ? $aiText : 'Generated from transcript.',
                    'objective'  => 'See raw AI response.',
                    'assessment' => 'Physician review required.',
                    'plan'       => 'Follow standard protocol.',
                ],
                'doctor_notes' => $aiText !== '' ? $aiText : 'Generated from transcript.',
                'summary' => $validated['transcript'],
                'chief_complaint' => '',
                'symptoms' => '',
                'vitals' => [
                    'blood_pressure' => '',
                    'heart_rate' => '',
                    'temperature' => '',
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('generateSoap error: ' . $e->getMessage());
            return response()->json(['message' => 'SOAP generation error: ' . $e->getMessage()], 500);
        }
    }

    private function flextokenHttpClient(): PendingRequest
    {
        $timeout = (int) config('services.flextoken_gateway.timeout', 60);
        $verify = config('services.flextoken_gateway.verify_ssl', true);
        $caBundle = trim((string) config('services.flextoken_gateway.ca_bundle', ''));

        $client = Http::timeout($timeout);

        if ($caBundle !== '') {
            return $client->withOptions(['verify' => $caBundle]);
        }

        if (! $verify) {
            return $client->withOptions(['verify' => false]);
        }

        return $client;
    }

    private function extractAssistantText(array $responseData): string
    {
        $content = data_get($responseData, 'choices.0.message.content');

        if (is_string($content)) {
            return $content;
        }

        if (is_array($content)) {
            $chunks = [];

            foreach ($content as $item) {
                if (is_string($item)) {
                    $chunks[] = $item;
                    continue;
                }

                if (is_array($item) && isset($item['text']) && is_string($item['text'])) {
                    $chunks[] = $item['text'];
                }
            }

            if ($chunks !== []) {
                return implode("\n", $chunks);
            }
        }

        $result = data_get($responseData, 'result');
        if (is_string($result)) {
            return $result;
        }

        $outputText = data_get($responseData, 'output_text');
        if (is_string($outputText)) {
            return $outputText;
        }

        return '';
    }

    public function analyzeSymptoms(Request $request, ClinicalSupportService $clinicalSupportService): JsonResponse
    {
        $validated = $request->validate([
            'symptoms' => ['required', 'string'],
        ]);

        try {
            return response()->json($clinicalSupportService->analyzeSymptoms($validated['symptoms']));
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 502);
        }
    }
}
