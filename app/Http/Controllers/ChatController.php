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
}
