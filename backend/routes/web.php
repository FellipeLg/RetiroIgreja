<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'ChurchFlow API Server',
        'version' => '1.0.0',
        'endpoints' => '/api',
        'health' => '/api/health',
    ]);
});

Route::get('/health', function () {
    return response()->json(['status' => 'healthy']);
});
