<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PlannerController extends Controller
{
    public function generate(Request $request)
    {
        $data = $request->validate([
            'location' => 'required|string|max:120',
            'days' => 'required|integer|min:1|max:30',
            'people' => 'required|integer|min:1|max:20',
            'budget' => 'nullable|string|max:120',
        ]);

        $prompt = "Create a detailed travel itinerary for {$data['location']} for {$data['days']} day(s) and {$data['people']} traveler(s). Include trip summary, day by day plan, must visit places, budget estimate, hotel ideas, food suggestions, transport and safety tips.";

        $key = env('GROQ_API_KEY');

        if (!$key) {
            return response()->json([
                'plan' => 'GROQ_API_KEY missing in .env',
                'fallback' => true,
            ], 500);
        }

        try {
            $response = Http::timeout(20)
                ->withToken($key)
                ->acceptJson()
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => 'llama-3.1-8b-instant',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a helpful travel planner.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 1200,
                ]);

            if (!$response->successful()) {
                return response()->json([
                    'plan' => 'API Error: ' . $response->body(),
                    'fallback' => true,
                ], 500);
            }

            $plan = data_get($response->json(), 'choices.0.message.content');

            return response()->json([
                'plan' => $plan ?: 'No response returned from AI planner.',
                'fallback' => false,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'plan' => 'Exception: ' . $e->getMessage(),
                'fallback' => true,
            ], 500);
        }
    }
}