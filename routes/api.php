<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\WebsiteController;
use App\Http\Controllers\Api\PromptHistoryController;
use App\Http\Controllers\Api\GenerationLimitController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth endpoints
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Website endpoints (CRUD)
    Route::get('/websites', [WebsiteController::class, 'index']);
    Route::post('/websites', [WebsiteController::class, 'store']);
    Route::get('/websites/{website}', [WebsiteController::class, 'show']);
    Route::put('/websites/{website}', [WebsiteController::class, 'update']);
    Route::delete('/websites/{website}', [WebsiteController::class, 'destroy']);
    Route::post('/websites/{website}/publish', [WebsiteController::class, 'publish']);

    // Prompt history endpoints
    Route::get('/prompt-histories', [PromptHistoryController::class, 'index']);
    Route::get('/prompt-histories/{promptHistory}', [PromptHistoryController::class, 'show']);
    Route::get('/prompt-histories/website/{websiteId}', [PromptHistoryController::class, 'websiteHistories']);
    Route::get('/prompt-histories/statistics', [PromptHistoryController::class, 'statistics']);

    // Generation limits
    Route::get('/generation-limit/status', [GenerationLimitController::class, 'status']);
    Route::get('/generation-limit/history', [GenerationLimitController::class, 'history']);

    // Current user
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
