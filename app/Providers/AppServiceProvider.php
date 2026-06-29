<?php

namespace App\Providers;

use App\Support\CronLog;
use Illuminate\Console\Events\ScheduledTaskFailed;
use Illuminate\Console\Events\ScheduledTaskFinished;
use Illuminate\Console\Events\ScheduledTaskStarting;
use Illuminate\Support\Facades\Event;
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
        Event::listen(ScheduledTaskStarting::class, function (ScheduledTaskStarting $event): void {
            CronLog::info('Scheduler event: task starting', [
                'task' => CronLog::taskLabel($event->task),
                'expression' => $event->task->expression,
            ]);
        });

        Event::listen(ScheduledTaskFinished::class, function (ScheduledTaskFinished $event): void {
            CronLog::info('Scheduler event: task finished', [
                'task' => CronLog::taskLabel($event->task),
            ]);
        });

        Event::listen(ScheduledTaskFailed::class, function (ScheduledTaskFailed $event): void {
            CronLog::error('Scheduler event: task failed', [
                'task' => CronLog::taskLabel($event->task),
                'exception' => $event->exception->getMessage(),
            ]);
        });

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
            return in_array($user->role, ['staff', 'sales_manager'], true) && ! $user->isReceptionist();
        });

        Gate::define('convert_leads', function ($user) {
            return $user->canConvertLeads();
        });

        Gate::define('agent', function ($user) {
            return $user->isSalesAgent();
        });

        Gate::define('receptionist', function ($user) {
            return $user->isReceptionist();
        });

        Gate::define('reception_access', function ($user) {
            return $user->canAccessReception();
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
