<?php

namespace App\Http\Middleware;

use App\Services\IndustryService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetIndustryContext
{
    public function __construct(
        private IndustryService $industries
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->company) {
            $this->industries->applyForCompany($user->company);
        }

        return $next($request);
    }
}
