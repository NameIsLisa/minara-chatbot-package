<?php

namespace Aranus\MinaraChatbot\Http\Controllers;

use Aranus\MinaraChatbot\Models\ChatHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ChatLogController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'session_id' => 'nullable|string',
        ]);

        $chat = ChatHistory::create([
            'user_message' => $validated['question'],
            'bot_reply' => $validated['answer'],
            'session_id' => $validated['session_id'] ?? null,
        ]);

        return response()->json([
            'status' => 'ok',
            'data' => $chat,
        ]);
    }
}

