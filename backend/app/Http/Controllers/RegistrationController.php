<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RegistrationController extends Controller
{
    /**
     * Submit a new registration for an event (PUBLIC - no auth required).
     */
    public function submit(Request $request, $eventId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:1|max:150',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email',
            'observations' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
                'status' => 'error',
            ], 422);
        }

        try {
            $event = Event::findOrFail($eventId);

            // Check if event is published
            if ($event->status !== 'published') {
                return response()->json([
                    'message' => 'This event is not open for registrations',
                    'status' => 'error',
                ], 403);
            }

            // Check if event is full
            if ($event->isFull()) {
                return response()->json([
                    'message' => 'Event is full. No more registrations accepted.',
                    'status' => 'error',
                ], 403);
            }

            // Check if email already registered for this event
            $existingReg = EventRegistration::where('event_id', $eventId)
                ->where('email', $request->email)
                ->first();

            if ($existingReg) {
                return response()->json([
                    'message' => 'This email is already registered for this event',
                    'status' => 'error',
                ], 409);
            }

            $registration = EventRegistration::create([
                'event_id' => $eventId,
                'church_id' => $event->church_id,
                'name' => $request->name,
                'age' => $request->age,
                'phone' => $request->phone,
                'email' => $request->email,
                'observations' => $request->observations,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            // TODO: Send confirmation email
            // TODO: Dispatch webhook event

            return response()->json([
                'message' => 'Registration submitted successfully',
                'status' => 'success',
                'data' => $registration,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to submit registration: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Get all registrations for an event (ADMIN only).
     */
    public function listByEvent(Request $request, $eventId): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user || !$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        try {
            $event = Event::where('church_id', $user->church_id)->findOrFail($eventId);

            $query = EventRegistration::where('event_id', $eventId);

            // Filter by status if provided
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            $registrations = $query->orderBy('created_at', 'desc')
                ->paginate(config('app.pagination_limit', 50));

            return response()->json([
                'message' => 'Registrations retrieved',
                'status' => 'success',
                'data' => $registrations,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve registrations: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Update a registration status (ADMIN only).
     */
    public function updateStatus(Request $request, $registrationId): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user || !$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,confirmed,canceled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
                'status' => 'error',
            ], 422);
        }

        try {
            $registration = EventRegistration::where('church_id', $user->church_id)
                ->findOrFail($registrationId);

            $registration->update(['status' => $request->status]);

            // TODO: Send notification email based on new status

            return response()->json([
                'message' => 'Registration updated successfully',
                'status' => 'success',
                'data' => $registration,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update registration: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Export registrations as CSV (ADMIN only).
     */
    public function exportCsv(Request $request, $eventId)
    {
        $user = Auth::guard('api')->user();

        if (!$user || !$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        try {
            $event = Event::where('church_id', $user->church_id)->findOrFail($eventId);

            $registrations = EventRegistration::where('event_id', $eventId)
                ->orderBy('created_at', 'asc')
                ->get();

            // Generate CSV
            $fileName = 'registrations_' . $event->slug . '_' . now()->format('Y-m-d') . '.csv';
            $headers = array(
                'Content-Type' => 'text/csv; charset=utf-8',
                'Content-Disposition' => 'attachment; filename=' . $fileName,
            );

            $callback = function () use ($registrations) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Nome', 'Idade', 'Telefone', 'Email', 'Observações', 'Status', 'Data de Inscrição']);

                foreach ($registrations as $reg) {
                    fputcsv($file, [
                        $reg->name,
                        $reg->age,
                        $reg->phone,
                        $reg->email,
                        $reg->observations,
                        $reg->status,
                        $reg->submitted_at?->format('d/m/Y H:i'),
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to export registrations: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

    /**
     * Delete a registration (ADMIN only).
     */
    public function destroy($registrationId): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user || !$user->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 'error',
            ], 403);
        }

        try {
            $registration = EventRegistration::where('church_id', $user->church_id)
                ->findOrFail($registrationId);

            $registration->delete();

            return response()->json([
                'message' => 'Registration deleted successfully',
                'status' => 'success',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete registration: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }
}
