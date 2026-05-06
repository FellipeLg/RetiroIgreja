<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckTenant
{
    /**
     * Ensure user only accesses data from their own church (tenant).
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('api')->user();

        if ($user) {
            $tenantIdFromRequest = $request->route('church_id') ?? $request->query('church_id');
            
            // If church_id is in route, verify it matches user's church_id
            if ($tenantIdFromRequest && (int)$tenantIdFromRequest !== $user->church_id) {
                return response()->json([
                    'message' => 'Unauthorized. You can only access your own church data.',
                    'status' => 'error',
                ], 403);
            }
        }

        return $next($request);
    }
}
