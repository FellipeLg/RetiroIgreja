<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MemberController extends Controller
{
    /**
     * Get all members for the authenticated church.
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        $members = Member::where('church_id', $user->church_id)
            ->orderBy('name', 'asc')
            ->paginate(config('app.pagination_limit', 50));

        return response()->json([
            'message' => 'Members retrieved',
            'status' => 'success',
            'data' => $members,
        ], 200);
    }

    /**
     * Get a specific member.
     */
    public function show($id): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        $member = Member::where('church_id', $user->church_id)->findOrFail($id);

        return response()->json([
            'message' => 'Member retrieved',
            'status' => 'success',
            'data' => $member,
        ], 200);
    }

    /**
     * Create a new member.
     */
    public function store(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:members,email',
            'phone' => 'nullable|string|max:20',
            'date_joined' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
                'status' => 'error',
            ], 422);
        }

        try {
            $member = Member::create([
                'church_id' => $user->church_id,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'date_joined' => $request->date_joined ?? now()->toDateString(),
                'notes' => $request->notes,
            ]);

            return response()->json([
                'message' => 'Member created successfully',
                'status' => 'success',
                'data' => $member,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create member: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Update a member.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        $member = Member::where('church_id', $user->church_id)->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'date_joined' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
                'status' => 'error',
            ], 422);
        }

        try {
            $member->update($request->only(['name', 'email', 'phone', 'date_joined', 'notes']));

            return response()->json([
                'message' => 'Member updated successfully',
                'status' => 'success',
                'data' => $member,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update member: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Delete a member.
     */
    public function destroy($id): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        try {
            $member = Member::where('church_id', $user->church_id)->findOrFail($id);
            $member->delete();

            return response()->json([
                'message' => 'Member deleted successfully',
                'status' => 'success',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete member: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }
}
