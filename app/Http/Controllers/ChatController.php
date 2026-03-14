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
        $geminiApiKey = config('services.gemini.api_key');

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

        if ($isMock) {
            return response()->json([
                'message' => 'AI analysis is disabled because FLEXTOKEN_GATEWAY_MOCK is enabled.',
            ], 503);
        }

        try {
            if (! empty($baseUrl) && ! empty($token)) {
                return response()->json($this->generateSoapWithFlextoken($validated));
            }

            if (! empty($geminiApiKey)) {
                return response()->json($this->generateSoapWithGemini($validated));
            }

            return response()->json([
                'message' => 'AI provider is not configured. Set FLEXTOKEN_BEARER_TOKEN or GEMINI_API_KEY in the environment.',
            ], 503);
        } catch (\Throwable $e) {
            Log::error('generateSoap error: ' . $e->getMessage());
            return response()->json(['message' => 'SOAP generation error: ' . $e->getMessage()], 500);
        }
    }

    private function generateSoapWithFlextoken(array $validated): array
    {
        $baseUrl = config('services.flextoken_gateway.base_url');
        $token = config('services.flextoken_gateway.bearer_token');
        $model = config('services.flextoken_gateway.model', 'qwen2.5');
        $chatPath = config('services.flextoken_gateway.chat_path', '/chat/completions');

        $requestPayload = [
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => $this->buildSoapSystemPrompt($validated['patient_name'] ?? null)],
                ['role' => 'user', 'content' => $this->buildSoapUserPrompt($validated['transcript'])],
            ],
            'temperature' => 0.1,
            'top_p' => 0.9,
            'max_completion_tokens' => 508,
        ];

        $httpResponse = $this->flextokenHttpClient()
            ->withToken($token)
            ->acceptJson()
            ->post(rtrim($baseUrl, '/') . $chatPath, $requestPayload);

        $rawBody = (string) $httpResponse->body();
        if (trim($rawBody) === '') {
            throw new RuntimeException('AI provider returned an empty response body.');
        }

        $responseData = $httpResponse->json();
        if (! is_array($responseData)) {
            throw new RuntimeException('AI provider returned non-JSON response.');
        }

        if (! $httpResponse->successful()) {
            throw new RuntimeException('AI provider request failed with status ' . $httpResponse->status() . '.');
        }

        $aiText = $this->extractAssistantText($responseData);
        $parsed = $this->parseStructuredAiPayload($aiText);
        if ($parsed === null) {
            throw new RuntimeException('AI provider returned content that could not be parsed into the required JSON schema.');
        }

        return $parsed;
    }

    private function generateSoapWithGemini(array $validated): array
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model', 'gemini-2.0-flash');
        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $timeout = (int) config('services.gemini.timeout', 60);

        $url = $baseUrl . '/models/' . $model . ':generateContent?key=' . urlencode((string) $apiKey);

        $response = Http::timeout($timeout)
            ->acceptJson()
            ->post($url, [
                'contents' => [[
                    'parts' => [[
                        'text' => $this->buildSoapSystemPrompt($validated['patient_name'] ?? null) . "\n\n" . $this->buildSoapUserPrompt($validated['transcript']),
                    ]],
                ]],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'responseMimeType' => 'application/json',
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gemini request failed with status ' . $response->status() . '.');
        }

        $payload = $response->json();
        if (! is_array($payload)) {
            throw new RuntimeException('Gemini returned non-JSON response.');
        }

        $aiText = (string) data_get($payload, 'candidates.0.content.parts.0.text', '');
        $parsed = $this->parseStructuredAiPayload($aiText);
        if ($parsed === null) {
            throw new RuntimeException('Gemini returned content that could not be parsed into the required JSON schema.');
        }

        return $parsed;
    }

    private function buildSoapSystemPrompt(?string $patientName = null): string
    {
        $patientContext = $patientName ? 'Patient name: ' . $patientName . '. ' : '';

        return 'You are a medical documentation assistant. ' . $patientContext
            . 'Analyze the consultation content and produce concise clinical documentation.'
            . ' Summarize clinically relevant information instead of copying or paraphrasing the transcript line by line.'
            . ' Infer conservatively only when medically reasonable; otherwise return an empty string for unknown values.'
            . ' Respond with valid JSON only, without markdown fences or prose.';
    }

    private function buildSoapUserPrompt(string $transcript): string
    {
        return 'Analyze the following consultation transcript.'
            . ' Return JSON with these keys: symptoms (string), summary (string), chief_complaint (string), doctor_notes (string),'
            . ' vitals (object with blood_pressure, heart_rate, temperature strings),'
            . ' soap (object with subjective, objective, assessment, plan strings).'
            . ' Subjective should summarize patient-reported symptoms/history.'
            . ' Objective should summarize observed findings, vitals, or exam facts only.'
            . ' Assessment should contain the likely clinical impression.'
            . ' Plan should contain follow-up, treatment, tests, and instructions.'
            . ' Do not paste large transcript excerpts into any field.'
            . "\n\nTranscript:\n" . $transcript;
    }

    private function parseStructuredAiPayload(string $aiText): ?array
    {
        $trimmed = trim($aiText);
        if ($trimmed === '') {
            return null;
        }

        $parsed = json_decode($trimmed, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($parsed) && isset($parsed['soap'])) {
            return $this->normalizeSoapPayload($parsed);
        }

        if (preg_match('/\{[\s\S]*\}/', $trimmed, $matches) === 1) {
            $parsed = json_decode($matches[0], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($parsed) && isset($parsed['soap'])) {
                return $this->normalizeSoapPayload($parsed);
            }
        }

        return null;
    }

    private function normalizeSoapPayload(array $payload): array
    {
        return [
            'symptoms' => trim((string) ($payload['symptoms'] ?? '')),
            'summary' => trim((string) ($payload['summary'] ?? '')),
            'chief_complaint' => trim((string) ($payload['chief_complaint'] ?? '')),
            'doctor_notes' => trim((string) ($payload['doctor_notes'] ?? ($payload['summary'] ?? ''))),
            'vitals' => [
                'blood_pressure' => trim((string) data_get($payload, 'vitals.blood_pressure', '')),
                'heart_rate' => trim((string) data_get($payload, 'vitals.heart_rate', '')),
                'temperature' => trim((string) data_get($payload, 'vitals.temperature', '')),
            ],
            'soap' => [
                'subjective' => trim((string) data_get($payload, 'soap.subjective', '')),
                'objective' => trim((string) data_get($payload, 'soap.objective', '')),
                'assessment' => trim((string) data_get($payload, 'soap.assessment', '')),
                'plan' => trim((string) data_get($payload, 'soap.plan', '')),
            ],
        ];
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
