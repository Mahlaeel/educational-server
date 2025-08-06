<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyInstituteFromSubdomain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-Tenant-Key')
            ?? $request->query('tenant')
            ?? $request->input('tenant_key');

        if (!$key) {
            return response()->json(['message' => 'Tenant key is missing'], 400);
        }

        $tenant = Tenant::where('key', $key)->first();

        if (!$tenant) {
            return response()->json(['message' => 'Tenant not found'], 404);
        }

        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
