<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function conversation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string'],
            'system_prompt' => ['nullable', 'string'],
            'temperature' => ['nullable', 'numeric'],
            'top_k' => ['nullable', 'integer'],
            'top_p' => ['nullable', 'numeric'],
            'max_tokens' => ['nullable', 'integer'],
            'web_access' => ['nullable'],
        ]);

        $apiKey = config('services.rapidapi.key');
        $host = config('services.rapidapi.host');
        $url = config('services.rapidapi.url');

        if (empty($apiKey)) {
            return response()->json([
                'message' => 'Missing RAPIDAPI_KEY in environment settings.',
            ], 500);
        }

        $curl = curl_init();

<<<<<<< Updated upstream
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode([
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $validated['message'],
                    ],
                ],
                'system_prompt' => $validated['system_prompt'] ?? '',
                'temperature' => $validated['temperature'] ?? 0.9,
                'top_k' => $validated['top_k'] ?? 5,
                'top_p' => $validated['top_p'] ?? 0.9,
                'max_tokens' => $validated['max_tokens'] ?? 256,
                'web_access' => $validated['web_access'] ?? null,
            ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-rapidapi-host: ' . $host,
                'x-rapidapi-key: ' . $apiKey,
            ],
=======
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
            'patient_context' => ['nullable', 'array'],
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

        $patientContextData = is_array($validated['patient_context'] ?? null)
            ? $validated['patient_context']
            : [];

        $patientContextLines = [];
        foreach (['allergies', 'blood_type', 'height_cm', 'weight_kg', 'bmi'] as $field) {
            $value = $patientContextData[$field] ?? null;
            if (is_scalar($value) && trim((string) $value) !== '') {
                $patientContextLines[] = str_replace('_', ' ', $field) . ': ' . trim((string) $value);
            }
        }

        $latestVitals = $patientContextData['latest_vitals'] ?? null;
        if (is_array($latestVitals)) {
            $parts = [];
            foreach (['blood_pressure', 'heart_rate', 'temperature'] as $vitalField) {
                $value = $latestVitals[$vitalField] ?? null;
                if (is_scalar($value) && trim((string) $value) !== '') {
                    $parts[] = str_replace('_', ' ', $vitalField) . ': ' . trim((string) $value);
                }
            }

            if ($parts !== []) {
                $patientContextLines[] = 'latest vitals: ' . implode(', ', $parts);
            }
        }

        $patientClinicalContext = $patientContextLines !== []
            ? ' Clinical baseline: ' . implode('; ', $patientContextLines) . '.'
            : '';

        $systemPrompt = 'You are a medical documentation assistant.' . $patientCtx
            . $patientClinicalContext
            . ' Analyze the consultation transcript and generate the full consultation form content.'
            . ' Respond ONLY with valid JSON (no markdown) containing these keys:'
            . ' soap (object with subjective, objective, assessment, plan strings),'
            . ' symptoms (string), summary (string), chief_complaint (string),'
            . ' doctor_notes (string),'
            . ' vitals (object with blood_pressure, heart_rate, temperature strings),'
            . ' suggestions (object with diagnosis and medications arrays of strings).'
            . ' For suggestions.diagnosis: output short compact diagnosis labels only (2-5 words), one diagnosis per array item, unique, no explanation, no numbering.'
            . ' For suggestions.medications: include practical prescribing details when available in transcript, especially dose/strength and frequency per day (for example: "Amoxicillin 500 mg - 3 times/day").'
            . ' Return one medication/treatment item per array entry, unique, no numbering, concise clinical phrasing.'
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
                'suggestions'     => [
                    'diagnosis' => [],
                    'medications' => [],
                ],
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
>>>>>>> Stashed changes
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE) ?: 500;

        curl_close($curl);

        if ($err) {
            return response()->json([
                'message' => 'cURL Error',
                'error' => $err,
            ], 500);
        }

        $decoded = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'message' => 'API returned a non-JSON response.',
                'raw_response' => $response,
            ], $statusCode);
        }

        return response()->json($decoded, $statusCode);
    }

    public function transcribeAudio(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:25600'],
            'model' => ['nullable', 'string'],
            'response_format' => ['nullable', 'string'],
        ]);

        $token = config('services.flextoken_gateway.bearer_token');
        $endpoint = 'https://aiworkshopapi.flexinfra.com.my/v1/audio/transcriptions';

        if (empty($token)) {
            return response()->json([
                'message' => 'Transcription provider is not configured.',
            ], 500);
        }

        /** @var \Illuminate\Http\UploadedFile|null $uploaded */
        $uploaded = $request->file('file');
        if (! $uploaded) {
            return response()->json([
                'message' => 'Audio file is required.',
            ], 422);
        }

        $fileHandle = null;
        try {
            $fileHandle = fopen($uploaded->getRealPath(), 'r');
            if ($fileHandle === false) {
                return response()->json([
                    'message' => 'Unable to read uploaded audio file.',
                ], 422);
            }

            $response = $this->flextokenHttpClient()
                ->withToken($token)
                ->withHeaders([
                    'Accept' => 'text/plain, application/json',
                ])
                ->attach('file', $fileHandle, $uploaded->getClientOriginalName())
                ->post($endpoint, [
                    'model' => $validated['model'] ?? 'whisper-small',
                    'response_format' => $validated['response_format'] ?? 'text',
                ]);

            $rawBody = (string) $response->body();
            if (! $response->successful()) {
                return response()->json([
                    'message' => 'Audio transcription request failed.',
                    'status' => $response->status(),
                    'raw_preview' => substr($rawBody, 0, 500),
                ], $response->status());
            }

            $text = trim($rawBody);

            if ($text !== '' && str_starts_with($text, '{')) {
                $decoded = json_decode($text, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $candidate = data_get($decoded, 'text')
                        ?? data_get($decoded, 'transcript')
                        ?? data_get($decoded, 'result');

                    if (is_string($candidate)) {
                        $text = trim($candidate);
                    }
                }
            }

            return response()->json([
                'text' => $text,
            ]);
        } catch (\Throwable $e) {
            Log::error('transcribeAudio error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Audio transcription error: ' . $e->getMessage(),
            ], 500);
        } finally {
            if (is_resource($fileHandle)) {
                fclose($fileHandle);
            }
        }
    }
}
