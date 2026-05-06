<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\JsonResponse;

class PlanController extends Controller
{
    /**
     * Get all active plans.
     */
    public function index(): JsonResponse
    {
        $plans = Plan::where('is_active', true)
            ->orderBy('price_monthly', 'asc')
            ->get();

        return response()->json([
            'message' => 'Plans retrieved',
            'status' => 'success',
            'data' => $plans,
        ], 200);
    }

    /**
     * Get a specific plan.
     */
    public function show($id): JsonResponse
    {
        $plan = Plan::findOrFail($id);

        return response()->json([
            'message' => 'Plan retrieved',
            'status' => 'success',
            'data' => $plan,
        ], 200);
    }
}
