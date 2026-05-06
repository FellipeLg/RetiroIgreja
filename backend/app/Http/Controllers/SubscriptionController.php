<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Get current subscription for the authenticated church.
     */
    public function current(): JsonResponse
    {
        $user = Auth::guard('api')->user();

        $subscription = Subscription::where('church_id', $user->church_id)
            ->with('plan')
            ->firstOrFail();

        return response()->json([
            'message' => 'Subscription retrieved',
            'status' => 'success',
            'data' => $subscription,
        ], 200);
    }

    /**
     * Create Stripe checkout session (MVP: placeholder).
     */
    public function createCheckout(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();

        // TODO: Implement Stripe checkout session creation
        // For MVP, return placeholder response
        return response()->json([
            'message' => 'Stripe checkout session created (TODO: implement Stripe integration)',
            'status' => 'success',
            'data' => [
                'checkout_url' => 'https://stripe.com/checkout/placeholder',
                'session_id' => 'sess_test_' . time(),
            ],
        ], 200);
    }

    /**
     * Handle Stripe webhook (MVP: placeholder).
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        // TODO: Verify Stripe webhook signature
        // TODO: Process payment events
        // For MVP, return success
        return response()->json([
            'message' => 'Webhook received',
            'status' => 'success',
        ], 200);
    }
}
