<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get tenant_id from authenticated user or from request parameter
        $user = Auth::guard('api')->user();
        
        if ($user) {
            // Set tenant_id from user's church_id
            $tenantId = $user->church_id;
        } else {
            // Try to get from query parameter (for public registration endpoint)
            $tenantId = $request->query('church_id') ?? null;
        }

        // Store tenant_id in request for later use
        $request->attributes->set('tenant_id', $tenantId);

        // Store in context for use in models
        if ($tenantId) {
            app()->singleton('tenant_id', fn () => $tenantId);
        }

        return $next($request);
    }
}
