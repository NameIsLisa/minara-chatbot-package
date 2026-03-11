<?php

namespace Aranus\MinaraChatbot\Http\Controllers;

use Aranus\MinaraChatbot\Models\ChatHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class SuggestedQuestionsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $defaultSuggestedQuestions = (array) config('minara-chatbot.default_suggested', []);

        $topSuggestedQuestions = ChatHistory::query()
            ->select('user_message', DB::raw('COUNT(*) as total'))
            ->whereNotNull('user_message')
            ->where('user_message', '!=', '')
            ->groupBy('user_message')
            ->orderByDesc('total')
            ->limit(4)
            ->pluck('user_message')
            ->toArray();

        $suggestedQuestions = array_values(
            array_unique(array_merge($topSuggestedQuestions, $defaultSuggestedQuestions))
        );
        $suggestedQuestions = array_slice($suggestedQuestions, 0, 4);

        return response()->json([
            'suggested' => $suggestedQuestions,
        ]);
    }
}

