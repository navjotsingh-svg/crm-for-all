<?php

namespace App\Http\Middleware;

use App\Services\IndustryService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIndustryModule
{
    public function __construct(
        private IndustryService $industries
    ) {}

    public function handle(Request $request, Closure $next, string $module): Response
    {
        $company = $request->user()?->company;

        if (! $company || ! $this->industries->companyHasModule($company, $module)) {
            abort(403, 'This feature is not available for your selected industry.');
        }

        return $next($request);
    }
}
