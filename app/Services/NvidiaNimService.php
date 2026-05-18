<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NvidiaNimService
{
    private string $apiKey;
    private string $baseUrl;
    private string $model = 'meta/llama-2-7b-chat';
    private int $timeout = 30;

    public function __construct()
    {
        $this->apiKey = config('services.nvidia.api_key');
        $this->baseUrl = config('services.nvidia.base_url');

        if (empty($this->apiKey)) {
            Log::warning('NVIDIA_NIM_API_KEY is not configured');
        }
    }

    /**
     * Generate website content using NVIDIA NIM API
     *
     * @param string $businessName
     * @param string $businessType
     * @param string $description
     * @return array
     */
    public function generateWebsiteContent(
        string $businessName,
        string $businessType,
        string $description
    ): array {
        try {
            // Create a cache key for this request
            $cacheKey = $this->generateCacheKey($businessName, $businessType, $description);

            // Check if we have a cached response
            if (Cache::has($cacheKey)) {
                Log::info('Using cached response for website generation', [
                    'business_name' => $businessName,
                    'cache_key' => $cacheKey,
                ]);

                return [
                    'success' => true,
                    'cached' => true,
                    'data' => Cache::get($cacheKey),
                ];
            }

            // Build the prompt
            $prompt = $this->buildGenerationPrompt($businessName, $businessType, $description);

            // Make the API request
            $startTime = microtime(true);
            $response = $this->callNvidiaNimApi($prompt);
            $responseTime = (int)((microtime(true) - $startTime) * 1000);

            // Parse the response
            $generatedContent = $this->parseApiResponse($response);

            // Cache the result for 24 hours
            Cache::put($cacheKey, $generatedContent, now()->addHours(24));

            return [
                'success' => true,
                'cached' => false,
                'data' => $generatedContent,
                'response_time_ms' => $responseTime,
            ];
        } catch (Exception $e) {
            Log::error('Website generation failed', [
                'error' => $e->getMessage(),
                'business_name' => $businessName,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'data' => null,
            ];
        }
    }

    /**
     * Build the AI prompt for website generation
     */
    private function buildGenerationPrompt(
        string $businessName,
        string $businessType,
        string $description
    ): string {
        return <<<PROMPT
        Generate website content for a business with the following details:

        Business Name: $businessName
        Business Type: $businessType
        Description: $description

        Please generate the following in JSON format:
        {
            "website_title": "A compelling 4-7 word title for the website",
            "tagline": "A catchy one-liner tagline (max 10 words)",
            "about_section": "A 2-3 paragraph about section that describes the business, its values, and what makes it unique",
            "services": ["service 1", "service 2", "service 3", "service 4", "service 5"]
        }

        Return ONLY valid JSON, no additional text.
        PROMPT;
    }

    /**
     * Call NVIDIA NIM API
     */
    private function callNvidiaNimApi(string $prompt): string
    {
        if (empty($this->apiKey)) {
            // Return mock response for development/testing
            return $this->getMockResponse();
        }

        $client = new \GuzzleHttp\Client();

        try {
            $response = $client->post($this->baseUrl . '/chat/completions', [
                'headers' => [
                    'Authorization' => "Bearer {$this->apiKey}",
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'temperature' => 0.7,
                    'top_p' => 0.9,
                    'max_tokens' => 1000,
                ],
                'timeout' => $this->timeout,
            ]);

            return $response->getBody()->getContents();
        } catch (Exception $e) {
            Log::error('NVIDIA NIM API Error', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
            ]);

            throw new Exception("Failed to call NVIDIA NIM API: {$e->getMessage()}");
        }
    }

    /**
     * Parse NVIDIA NIM API response
     */
    private function parseApiResponse(string $response): array
    {
        $decoded = json_decode($response, true);

        // Extract the content from the API response
        if (isset($decoded['choices'][0]['message']['content'])) {
            $content = $decoded['choices'][0]['message']['content'];

            // Try to parse JSON from content
            $jsonContent = json_decode($content, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($jsonContent)) {
                return [
                    'website_title' => $jsonContent['website_title'] ?? 'Untitled',
                    'tagline' => $jsonContent['tagline'] ?? '',
                    'about_section' => $jsonContent['about_section'] ?? '',
                    'services' => is_array($jsonContent['services'] ?? []) ? $jsonContent['services'] : [],
                ];
            }
        }

        throw new Exception('Failed to parse NVIDIA NIM response');
    }

    /**
     * Get mock response for development/testing
     */
    private function getMockResponse(): string
    {
        return json_encode([
            'choices' => [
                [
                    'message' => [
                        'content' => json_encode([
                            'website_title' => 'Welcome to Our Business',
                            'tagline' => 'Excellence Delivered Daily',
                            'about_section' => 'We are a leading company dedicated to providing exceptional services and products to our valued customers. With years of experience and a team of dedicated professionals, we strive to exceed expectations in everything we do.',
                            'services' => [
                                'Professional Consulting',
                                'Custom Development',
                                'Quality Assurance',
                                'Technical Support',
                                '24/7 Customer Service',
                            ],
                        ]),
                    ],
                ],
            ],
        ]);
    }

    /**
     * Generate a cache key for the request
     */
    private function generateCacheKey(
        string $businessName,
        string $businessType,
        string $description
    ): string {
        $combined = "{$businessName}:{$businessType}:{$description}";
        return 'website_generation:' . Str::slug($combined);
    }
}
