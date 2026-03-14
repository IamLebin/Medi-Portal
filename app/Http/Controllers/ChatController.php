<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

        $apiKey = config('services.rapidapi.key');
        $host   = config('services.rapidapi.host');
        $url    = config('services.rapidapi.url');

        // Return a structured fallback when no API key is configured
        if (empty($apiKey)) {
            return response()->json([
                'soap' => [
                    'subjective' => 'Patient presents with symptoms as described in the transcript.',
                    'objective'  => 'Vitals and examination findings not automatically extracted.',
                    'assessment' => 'Assessment pending physician review.',
                    'plan'       => 'Follow standard clinical protocol and schedule follow-up.',
                ],
                'symptoms'        => 'See transcript.',
                'summary'         => $validated['transcript'],
                'chief_complaint' => 'See transcript.',
                'vitals'          => ['blood_pressure' => '', 'heart_rate' => '', 'temperature' => ''],
            ]);
        }

        $patientCtx   = ! empty($validated['patient_name'])
            ? ' Patient: ' . $validated['patient_name'] . '.'
            : '';

        $systemPrompt = 'You are a medical documentation assistant.' . $patientCtx
            . ' From the consultation transcript generate a SOAP note.'
            . ' Respond ONLY with valid JSON (no markdown) containing these keys:'
            . ' soap (object with subjective, objective, assessment, plan strings),'
            . ' symptoms (string), summary (string), chief_complaint (string),'
            . ' vitals (object with blood_pressure, heart_rate, temperature strings).';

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
                        'content' => 'Generate a SOAP note from this transcript: ' . $validated['transcript'],
                    ],
                ],
                'system_prompt' => $systemPrompt,
                'temperature'   => 0.3,
                'top_k'         => 3,
                'top_p'         => 0.9,
                'max_tokens'    => 512,
                'web_access'    => false,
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
            return response()->json(['message' => 'cURL Error', 'error' => $err], 500);
        }

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json(['message' => 'API returned a non-JSON response.'], 500);
        }

        // Extract AI text from common response shapes
        $aiText = $decoded['result']
            ?? ($decoded['choices'][0]['message']['content'] ?? '')
            ?? (is_string($decoded) ? $decoded : '');

        if ($aiText) {
            $parsed = json_decode($aiText, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($parsed['soap'])) {
                return response()->json($parsed);
            }
            // Try extracting a JSON block embedded in prose text
            if (preg_match('/\{.*\}/s', $aiText, $matches)) {
                $extracted = json_decode($matches[0], true);
                if (json_last_error() === JSON_ERROR_NONE && isset($extracted['soap'])) {
                    return response()->json($extracted);
                }
            }
        }

        // Wrap raw response in a SOAP structure as a last resort
        return response()->json([
            'soap' => [
                'subjective' => $aiText ?: 'Generated from transcript.',
                'objective'  => 'See raw AI response.',
                'assessment' => 'Physician review required.',
                'plan'       => 'Follow standard protocol.',
            ],
            'raw' => $decoded,
        ]);
    }
}
