<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GenerationLimitController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * Get current generation limit status for user
     */
    public function status(Request $request): JsonResponse
    {
        $user = $request->user();
        $limit = $user->getOrCreateGenerationLimit();

        return response()->json([
            'success' => true,
            'data' => [
                'daily_limit' => $limit->daily_limit,
                'generations_today' => $limit->generations_today,
                'remaining' => $limit->getRemainingGenerations(),
                'can_generate' => $limit->canGenerate(),
                'limit_reset_date' => $limit->limit_reset_date,
                'time_until_reset' => $limit->time_until_reset,
                'last_generation_at' => $limit->last_generation_at,
            ],
        ], 200);
    }

    /**
     * Get generation history for the current user
     */
    public function history(Request $request): JsonResponse
    {
        $user = $request->user();
        $limit = $user->getOrCreateGenerationLimit();
        $history = $limit->generation_history ?? [];

        return response()->json([
            'success' => true,
            'data' => [
                'generation_history' => $history,
                'count' => count($history),
                'recent_generations' => array_slice($history, -5), // Last 5
            ],
        ], 200);
    }
}
