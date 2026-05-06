<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    /**
     * Get all events for the authenticated church.
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        $churchId = $user->church_id;

        $events = Event::where('church_id', $churchId)
            ->orderBy('date', 'asc')
            ->paginate(config('app.pagination_limit', 50));

        return response()->json([
            'message' => 'Events retrieved',
            'status' => 'success',
            'data' => $events,
        ], 200);
    }

    /**
     * Get a specific event.
     */
    public function show($id): JsonResponse
    {
        $user = Auth::guard('api')->user();
        $event = Event::where('church_id', $user->church_id)->findOrFail($id);

        return response()->json([
            'message' => 'Event retrieved',
            'status' => 'success',
            'data' => $event->load('registrations'),
        ], 200);
    }

    /**
     * Create a new event.
     */
    public function store(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized. Only admins can create events.',
                'status' => 'error',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'time_start' => 'nullable|date_format:H:i',
            'time_end' => 'nullable|date_format:H:i',
            'location' => 'nullable|string|max:255',
            'max_registrations' => 'nullable|integer|min:1',
            'status' => 'nullable|in:draft,published,completed,canceled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
                'status' => 'error',
            ], 422);
        }

        try {
            $event = Event::create([
                'church_id' => $user->church_id,
                'name' => $request->name,
                'description' => $request->description,
                'date' => $request->date,
                'time_start' => $request->time_start,
                'time_end' => $request->time_end,
                'location' => $request->location,
                'max_registrations' => $request->max_registrations,
                'status' => $request->status ?? 'draft',
            ]);

            return response()->json([
                'message' => 'Event created successfully',
                'status' => 'success',
                'data' => $event,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create event: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Update an event.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $user = Auth::guard('api')->user();
        $event = Event::where('church_id', $user->church_id)->findOrFail($id);

        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'time_start' => 'nullable|date_format:H:i',
            'time_end' => 'nullable|date_format:H:i',
            'location' => 'nullable|string|max:255',
            'max_registrations' => 'nullable|integer|min:1',
            'status' => 'nullable|in:draft,published,completed,canceled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
                'status' => 'error',
            ], 422);
        }

        try {
            $event->update($request->only([
                'name', 'description', 'date', 'time_start', 'time_end', 
                'location', 'max_registrations', 'status'
            ]));

            return response()->json([
                'message' => 'Event updated successfully',
                'status' => 'success',
                'data' => $event,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update event: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Delete an event.
     */
    public function destroy($id): JsonResponse
    {
        $user = Auth::guard('api')->user();
        $event = Event::where('church_id', $user->church_id)->findOrFail($id);

        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        try {
            $event->delete();

            return response()->json([
                'message' => 'Event deleted successfully',
                'status' => 'success',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete event: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }
}
