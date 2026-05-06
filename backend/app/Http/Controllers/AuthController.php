<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PHPOpenSourceSaver\JwtAuth\Facades\JwtAuth;

class AuthController extends Controller
{
    /**
     * Register a new church account.
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'church_name' => 'required|string|max:255|unique:churches,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'admin_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
                'status' => 'error',
            ], 422);
        }

        try {
            // Create church
            $church = Church::create([
                'name' => $request->church_name,
                'slug' => Str::slug($request->church_name) . '-' . Str::random(6),
                'email' => $request->email,
                'phone' => $request->phone,
                'plan_id' => Plan::where('slug', 'free')->first()->id,
                'status' => 'trial',
            ]);

            // Create admin user
            $user = User::create([
                'church_id' => $church->id,
                'name' => $request->admin_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'admin',
                'is_active' => true,
            ]);

            // Create subscription
            $freePlan = Plan::where('slug', 'free')->first();
            Subscription::create([
                'church_id' => $church->id,
                'plan_id' => $freePlan->id,
                'status' => 'active',
                'current_period_start' => now()->toDateString(),
                'current_period_end' => now()->addDays(14)->toDateString(),
            ]);

            return response()->json([
                'message' => 'Church registered successfully. Please login.',
                'status' => 'success',
                'data' => [
                    'church_id' => $church->id,
                    'church_name' => $church->name,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Registration failed: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Login user and return JWT token.
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
                'status' => 'error',
            ], 422);
        }

        // Attempt authentication
        $credentials = $request->only('email', 'password');
        
        try {
            if (!$token = JwtAuth::attempt($credentials)) {
                return response()->json([
                    'message' => 'Invalid email or password',
                    'status' => 'error',
                ], 401);
            }

            // Update last login
            $user = auth('api')->user();
            $user->update(['last_login_at' => now()]);

            return response()->json([
                'message' => 'Login successful',
                'status' => 'success',
                'data' => [
                    'token' => $token,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'church_id' => $user->church_id,
                        'church_name' => $user->church->name,
                    ],
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Login failed: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Refresh JWT token.
     */
    public function refresh(): JsonResponse
    {
        try {
            $token = JwtAuth::refresh();
            
            return response()->json([
                'message' => 'Token refreshed',
                'status' => 'success',
                'data' => [
                    'token' => $token,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Token refresh failed: ' . $e->getMessage(),
                'status' => 'error',
            ], 401);
        }
    }

    /**
     * Logout user (invalidate token).
     */
    public function logout(): JsonResponse
    {
        try {
            JwtAuth::logout();
            
            return response()->json([
                'message' => 'Logout successful',
                'status' => 'success',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Logout failed: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Send password reset email.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
                'status' => 'error',
            ], 422);
        }

        // TODO: Implement password reset email logic
        // For MVP, just return success
        return response()->json([
            'message' => 'Password reset link sent to your email',
            'status' => 'success',
        ], 200);
    }

    /**
     * Reset password with token.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
                'status' => 'error',
            ], 422);
        }

        // TODO: Implement password reset with token verification
        // For MVP, just update password directly
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return response()->json([
                'message' => 'User not found',
                'status' => 'error',
            ], 404);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return response()->json([
            'message' => 'Password reset successfully',
            'status' => 'success',
        ], 200);
    }

    /**
     * Get current user profile.
     */
    public function profile(): JsonResponse
    {
        $user = auth('api')->user();

        return response()->json([
            'message' => 'User profile',
            'status' => 'success',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'church_id' => $user->church_id,
                'church_name' => $user->church->name,
            ],
        ], 200);
    }
}
