<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class JokeController extends Controller
{
    private Client $httpClient;

    public function __construct()
    {
        $this->httpClient = new Client([
            'timeout' => 10,
            'verify' => false,
            'headers' => [
                'Accept' => 'application/json',
                'User-Agent' => 'Laravel Joke App/1.0'
            ]
        ]);
    }

    public function getJoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'sometimes|string|in:general,programming,knock-knock'
        ]);

        $type = $validated['type'] ?? 'general';

        $url = 'https://v2.jokeapi.dev/joke/Any';

        $queryParams = [];
        if ($type !== 'general') {
            $queryParams['type'] = $type;
        }

        $queryParams['safe-mode'] = true;

        try {
            $response = $this->httpClient->get($url, [
                'query' => $queryParams
            ]);

            $data = json_decode($response->getBody(), true);

            Log::info('Joke API Response', ['data' => $data, 'url' => $url, 'params' => $queryParams]);

            if ($data['error'] ?? false) {
                return response()->json([
                    'success' => false,
                    'error' => 'API Error: ' . ($data['message'] ?? 'Unknown error')
                ], 400);
            }

            if ($data['type'] === 'single') {
                $result = [
                    'success' => true,
                    'setup' => $data['joke'],
                    'punchline' => '',
                    'type' => $data['type'],
                    'category' => $data['category']
                ];
            } elseif ($data['type'] === 'twopart') {
                $result = [
                    'success' => true,
                    'setup' => $data['setup'],
                    'punchline' => $data['delivery'],
                    'type' => $data['type'],
                    'category' => $data['category']
                ];
            } else {
                return response()->json([
                    'success' => false,
                    'error' => 'Format joke tidak dikenali'
                ], 400);
            }

            return response()->json($result);

        } catch (\Exception $e) {
            Log::error('Failed to fetch joke', [
                'error' => $e->getMessage(),
                'type' => $type,
                'url' => $url
            ]);

            return response()->json([
                'success' => true,
                'setup' => 'Why do programmers prefer dark mode?',
                'punchline' => 'Because light attracts bugs!',
                'type' => 'programming',
                'category' => 'Programming',
                'note' => 'Fallback joke - API unavailable'
            ]);
        }
    }
}
