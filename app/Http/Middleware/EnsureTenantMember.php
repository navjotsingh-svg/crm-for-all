<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantMember
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! in_array($user->role, ['admin', 'sales_manager', 'staff'], true)) {
            abort(403, 'Unauthorized');
        }

        if (! $user->company_id) {
            abort(403, 'Your account is not linked to an agency. Contact support.');
        }

        $company = $user->company;

        if (! $company || ! $company->is_active) {
            abort(403, 'Your agency account is inactive.');
        }

        return $next($request);
    }
}
