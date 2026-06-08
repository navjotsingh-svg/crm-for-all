<?php

namespace App\Providers;
use Illuminate\Support\Facades\Gate;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('super_admin', function ($user) {
            return $user->role === 'super_admin';
        });

        Gate::define('organization', function ($user) {
            return $user->role === 'organization';
        });

        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('sales_manager', function ($user) {
            return $user->role === 'sales_manager';
        });

        Gate::define('staff', function ($user) {
            return in_array($user->role, ['staff', 'sales_manager'], true);
        });

        Gate::define('convert_leads', function ($user) {
            return $user->canConvertLeads();
        });

        Gate::define('agent', function ($user) {
            return $user->role === 'staff';
        });
    }

    function statusClass($status){
    return match($status){
        'Cold' => 'badge-cold',
        'Exploring' => 'badge-exploring',
        'Interested' => 'badge-interested',
        'Dead' => 'badge-dead',
        default => 'badge-secondary'
    };
}
}
