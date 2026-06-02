<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OrganizationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'organization') {
            abort(403, 'Unauthorized');
        }

        if (! $request->user()->organization_id) {
            abort(403, 'Your account is not linked to an organization.');
        }

        $organization = $request->user()->organization;

        if (! $organization || ! $organization->is_active) {
            abort(403, 'Your organization account is inactive.');
        }

        return $next($request);
    }
}
