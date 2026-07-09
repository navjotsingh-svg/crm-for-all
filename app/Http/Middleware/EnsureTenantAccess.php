<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->role === 'super_admin') {
            return $next($request);
        }

        if (! $user->company_id) {
            abort(403, 'Your account is not linked to a company. Contact support.');
        }

        $company = $user->company;

        if (! $company || ! $company->is_active) {
            abort(403, 'Your company account is inactive.');
        }

        if (! $company->hasActiveSubscription()) {
            return redirect()
                ->route('subscription.expired')
                ->with('error', 'Your trial or subscription has expired. Please upgrade to continue.');
        }

        return $next($request);
    }
}
