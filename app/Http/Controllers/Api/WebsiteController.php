<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Website;
use App\Models\PromptHistory;
use App\Services\NvidiaNimService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class WebsiteController extends Controller
{
    private NvidiaNimService $nimService;

    public function __construct(NvidiaNimService $nimService)
    {
        $this->nimService = $nimService;
        $this->middleware('auth:sanctum');
    }

    /**
     * Get all websites for authenticated user (paginated)
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->query('per_page', 15);
        $page = $request->query('page', 1);

        $websites = $request->user()->websites()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $websites->items(),
            'pagination' => [
                'total' => $websites->total(),
                'per_page' => $websites->perPage(),
                'current_page' => $websites->currentPage(),
                'last_page' => $websites->lastPage(),
                'from' => $websites->firstItem(),
                'to' => $websites->lastItem(),
            ],
        ], 200);
    }

    /**
     * Create a new website and generate content using AI
     */
    public function store(Request $request): JsonResponse
    {
        // Validate input
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'business_type' => 'required|string|max:255',
            'description' => 'required|string|min:10|max:1000',
        ]);

        try {
            $user = $request->user();

            // Check generation limit
            $generationLimit = $user->getOrCreateGenerationLimit();
            if (!$generationLimit->canGenerate()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Daily generation limit reached (5 per day)',
                    'remaining' => 0,
                    'reset_in' => $generationLimit->time_until_reset,
                ], 429);
            }

            // Build prompt
            $prompt = "Generate website content for: {$validated['business_name']} ({$validated['business_type']}). {$validated['description']}";

            // Call NVIDIA NIM Service
            $nimResult = $this->nimService->generateWebsiteContent(
                $validated['business_name'],
                $validated['business_type'],
                $validated['description']
            );

            if (!$nimResult['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to generate website content',
                    'error' => $nimResult['error'],
                ], 400);
            }

            // Create website record
            $website = $user->websites()->create([
                'business_name' => $validated['business_name'],
                'business_type' => $validated['business_type'],
                'description' => $validated['description'],
                'website_title' => $nimResult['data']['website_title'],
                'tagline' => $nimResult['data']['tagline'],
                'about_section' => $nimResult['data']['about_section'],
                'services' => $nimResult['data']['services'],
                'ai_prompt' => $prompt,
                'ai_response' => $nimResult['data'],
            ]);

            // Record in prompt history
            PromptHistory::create([
                'user_id' => $user->id,
                'website_id' => $website->id,
                'prompt' => $prompt,
                'response_data' => $nimResult['data'],
                'status' => 'success',
                'response_time_ms' => $nimResult['response_time_ms'] ?? null,
                'model_used' => 'meta/llama-2-7b-chat',
            ]);

            // Update generation limit
            $generationLimit->recordGeneration();

            return response()->json([
                'success' => true,
                'message' => 'Website generated successfully',
                'data' => $website,
                'cached' => $nimResult['cached'] ?? false,
                'remaining_generations' => $generationLimit->getRemainingGenerations(),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a specific website
     */
    public function show(Request $request, Website $website): JsonResponse
    {
        // Check authorization
        if ($website->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $website,
        ], 200);
    }

    /**
     * Update website details
     */
    public function update(Request $request, Website $website): JsonResponse
    {
        // Check authorization
        if ($website->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $validated = $request->validate([
            'business_name' => 'sometimes|string|max:255',
            'business_type' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|min:10|max:1000',
            'website_title' => 'sometimes|string|max:255',
            'tagline' => 'sometimes|string|max:255',
            'about_section' => 'sometimes|string',
            'services' => 'sometimes|array',
        ]);

        try {
            $website->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Website updated successfully',
                'data' => $website,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Update failed',
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Delete website
     */
    public function destroy(Request $request, Website $website): JsonResponse
    {
        // Check authorization
        if ($website->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        try {
            $website->delete();

            return response()->json([
                'success' => true,
                'message' => 'Website deleted successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Deletion failed',
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Publish a website
     */
    public function publish(Request $request, Website $website): JsonResponse
    {
        // Check authorization
        if ($website->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        try {
            $website->publish();

            return response()->json([
                'success' => true,
                'message' => 'Website published successfully',
                'data' => $website,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Publication failed',
                'error' => $e->getMessage(),
            ], 400);
        }
    }
}
