<?php

namespace App\Http\Controllers;

use App\Services\ClinicalSupportService;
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
            'top_k'         => ['nullable', 'integer'],
            'top_p'         => ['nullable', 'numeric'],
            'max_tokens'    => ['nullable', 'integer'],
            'web_access'    => ['nullable'],
        ]);

        $apiKey = config('services.rapidapi.key');
        $host   = config('services.rapidapi.host');
        $url    = config('services.rapidapi.url');

        if (empty($apiKey)) {
            return response()->json([
                'message' => 'Missing RAPIDAPI_KEY in environment settings.',
            ], 500);
        }

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => json_encode([
                'messages' => [
                    [
                        'role'    => 'user',
                        'content' => $validated['message'],
                    ],
                ],
                'system_prompt' => $validated['system_prompt'] ?? '',
                'temperature'   => $validated['temperature'] ?? 0.9,
                'top_k'         => $validated['top_k'] ?? 5,
                'top_p'         => $validated['top_p'] ?? 0.9,
                'max_tokens'    => $validated['max_tokens'] ?? 256,
                'web_access'    => $validated['web_access'] ?? null,
            ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-rapidapi-host: ' . $host,
                'x-rapidapi-key: '  . $apiKey,
            ],
        ]);

        $response   = curl_exec($curl);
        $err        = curl_error($curl);
        $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE) ?: 500;

        curl_close($curl);

        if ($err) {
            return response()->json([
                'message' => 'cURL Error',
                'error'   => $err,
            ], 500);
        }

        $decoded = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'message'      => 'API returned a non-JSON response.',
                'raw_response' => $response,
            ], $statusCode);
        }

        return response()->json($decoded, $statusCode);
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
            $verifyOption = $verify;
            if ($verify && is_string($caBundle) && trim($caBundle) !== '') {
                $verifyOption = $caBundle;
            }

            $httpResponse = Http::withOptions([
                'verify' => $verifyOption,
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->timeout($timeout)->post(rtrim($baseUrl, '/') . $chatPath, [
                'model'       => $model,
                'messages'    => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user',   'content' => 'Generate a SOAP note from this transcript: ' . $validated['transcript']],
                ],
                'temperature' => 0.3,
                'max_tokens'  => 800,
            ]);

            $aiText = $httpResponse->json('choices.0.message.content')
                ?? $httpResponse->json('result')
                ?? '';

            if ($aiText) {
                $parsed = json_decode($aiText, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($parsed['soap'])) {
                    return response()->json($parsed);
                }
                if (preg_match('/\{.*\}/s', $aiText, $matches)) {
                    $extracted = json_decode($matches[0], true);
                    if (json_last_error() === JSON_ERROR_NONE && isset($extracted['soap'])) {
                        return response()->json($extracted);
                    }
                }
            }

            return response()->json([
                'soap' => [
                    'subjective' => $aiText ?: 'Generated from transcript.',
                    'objective'  => 'See raw AI response.',
                    'assessment' => 'Physician review required.',
                    'plan'       => 'Follow standard protocol.',
                ],
                'doctor_notes' => $aiText ?: 'Generated from transcript.',
                'summary' => $validated['transcript'],
            ]);
        } catch (\Exception $e) {
            Log::error('generateSoap error: ' . $e->getMessage());
            return response()->json(['message' => 'SOAP generation error: ' . $e->getMessage()], 500);
        }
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
