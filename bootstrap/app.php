<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function ($middleware) {
        $middleware->validateCsrfTokens(except: [
            'webhooks/*',
            'api/*',
            'meta-namia/webhook',
            'facebook/data-deletion',
        ]);
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'staff' => \App\Http\Middleware\CompanyMiddleware::class,
            'tenant' => \App\Http\Middleware\EnsureTenantAccess::class,
            'tenant.member' => \App\Http\Middleware\EnsureTenantMember::class,
            'industry.context' => \App\Http\Middleware\SetIndustryContext::class,
            'industry.module' => \App\Http\Middleware\EnsureIndustryModule::class,
            'super_admin' => \App\Http\Middleware\SuperAdminMiddleware::class,
            'organization' => \App\Http\Middleware\OrganizationMiddleware::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
