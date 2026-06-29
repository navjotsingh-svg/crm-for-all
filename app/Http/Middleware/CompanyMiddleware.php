<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CompanyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->check() || ! in_array(auth()->user()->role, ['staff', 'sales_manager'], true)) {
            abort(403, 'Unauthorized');
        }

        if (auth()->user()->isReceptionist()) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
