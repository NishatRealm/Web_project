<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function reply(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $key = env('GROQ_API_KEY');

        if (!$key) {
            return response()->json([
                'reply' => 'GROQ_API_KEY missing in .env',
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
                            'content' => 'You are a friendly travel assistant. Keep replies concise and useful.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $data['message']
                        ],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 500,
                ]);

            if (!$response->successful()) {
                return response()->json([
                    'reply' => 'API Error: ' . $response->body(),
                    'fallback' => true,
                ], 500);
            }

            $reply = data_get($response->json(), 'choices.0.message.content');

            return response()->json([
                'reply' => $reply ?: 'No reply generated.',
                'fallback' => false,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'reply' => 'Exception: ' . $e->getMessage(),
                'fallback' => true,
            ], 500);
        }
    }
}