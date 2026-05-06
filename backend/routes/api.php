<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Middleware\TenantMiddleware;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\CheckTenant;

/**
 * ChurchFlow API Routes
 * Base URL: /api
 * All responses are JSON
 */

// Public routes (no authentication required)
Route::middleware([TenantMiddleware::class])->group(function () {
    // Auth routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

    // Public event registration (no auth required)
    Route::post('/events/{event}/register', [RegistrationController::class, 'submit']);

    // Plans listing (public)
    Route::get('/plans', [PlanController::class, 'index']);
    Route::get('/plans/{id}', [PlanController::class, 'show']);
});

// Protected routes (JWT authentication required)
Route::middleware(['auth:api', TenantMiddleware::class, CheckTenant::class])->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    Route::get('/auth/profile', [AuthController::class, 'profile']);

    // Events - All users can view
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/events/{id}', [EventController::class, 'show']);

    // Events - Admin only (create, update, delete)
    Route::middleware([AdminOnly::class])->group(function () {
        Route::post('/events', [EventController::class, 'store']);
        Route::put('/events/{id}', [EventController::class, 'update']);
        Route::delete('/events/{id}', [EventController::class, 'destroy']);

        // Registrations - Admin only
        Route::get('/events/{event}/registrations', [RegistrationController::class, 'listByEvent']);
        Route::put('/registrations/{id}/status', [RegistrationController::class, 'updateStatus']);
        Route::delete('/registrations/{id}', [RegistrationController::class, 'destroy']);
        Route::get('/events/{event}/registrations/export/csv', [RegistrationController::class, 'exportCsv']);

        // Members - Admin only
        Route::get('/members', [MemberController::class, 'index']);
        Route::post('/members', [MemberController::class, 'store']);
        Route::get('/members/{id}', [MemberController::class, 'show']);
        Route::put('/members/{id}', [MemberController::class, 'update']);
        Route::delete('/members/{id}', [MemberController::class, 'destroy']);

        // Subscription - Admin only
        Route::get('/subscription/current', [SubscriptionController::class, 'current']);
        Route::post('/subscriptions/create-checkout', [SubscriptionController::class, 'createCheckout']);
    });
});

// Webhook routes (no auth - but verify signature server-side)
Route::middleware([TenantMiddleware::class])->group(function () {
    Route::post('/webhooks/stripe', [SubscriptionController::class, 'handleWebhook']);
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// API documentation endpoint
Route::get('/docs', function () {
    return response()->json([
        'message' => 'ChurchFlow API v1',
        'version' => '1.0.0',
        'documentation_url' => '/api/docs/swagger',
        'base_url' => '/api',
        'authentication' => 'JWT Bearer Token',
    ]);
});

// 404 for undefined routes
Route::fallback(function () {
    return response()->json([
        'message' => 'Endpoint not found',
        'status' => 'error',
    ], 404);
});
