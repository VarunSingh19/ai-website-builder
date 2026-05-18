<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PromptHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromptHistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * Get all prompt histories for authenticated user (paginated)
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->query('per_page', 25);
        $page = $request->query('page', 1);
        $status = $request->query('status', null);

        $query = $request->user()->promptHistories()
            ->orderBy('created_at', 'desc');

        // Filter by status if provided
        if ($status && in_array($status, ['success', 'failed'])) {
            $query->where('status', $status);
        }

        $histories = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $histories->items(),
            'pagination' => [
                'total' => $histories->total(),
                'per_page' => $histories->perPage(),
                'current_page' => $histories->currentPage(),
                'last_page' => $histories->lastPage(),
                'from' => $histories->firstItem(),
                'to' => $histories->lastItem(),
            ],
        ], 200);
    }

    /**
     * Get a specific prompt history
     */
    public function show(Request $request, PromptHistory $promptHistory): JsonResponse
    {
        // Check authorization
        if ($promptHistory->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $promptHistory,
        ], 200);
    }

    /**
     * Get prompt histories for a specific website
     */
    public function websiteHistories(Request $request, int $websiteId): JsonResponse
    {
        $perPage = $request->query('per_page', 25);
        $page = $request->query('page', 1);

        // Check if website belongs to user
        $website = $request->user()->websites()->find($websiteId);
        if (!$website) {
            return response()->json([
                'success' => false,
                'message' => 'Website not found',
            ], 404);
        }

        $histories = $website->promptHistories()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $histories->items(),
            'pagination' => [
                'total' => $histories->total(),
                'per_page' => $histories->perPage(),
                'current_page' => $histories->currentPage(),
                'last_page' => $histories->lastPage(),
                'from' => $histories->firstItem(),
                'to' => $histories->lastItem(),
            ],
        ], 200);
    }

    /**
     * Get statistics about prompt history
     */
    public function statistics(Request $request): JsonResponse
    {
        $user = $request->user();
        $totalPrompts = $user->promptHistories()->count();
        $successfulPrompts = $user->promptHistories()->where('status', 'success')->count();
        $failedPrompts = $user->promptHistories()->where('status', 'failed')->count();
        $averageResponseTime = (int)$user->promptHistories()
            ->whereNotNull('response_time_ms')
            ->avg('response_time_ms');

        return response()->json([
            'success' => true,
            'data' => [
                'total_prompts' => $totalPrompts,
                'successful_prompts' => $successfulPrompts,
                'failed_prompts' => $failedPrompts,
                'success_rate' => $totalPrompts > 0 ? round(($successfulPrompts / $totalPrompts) * 100, 2) : 0,
                'average_response_time_ms' => $averageResponseTime,
                'total_websites_generated' => $user->websites()->count(),
            ],
        ], 200);
    }
}
