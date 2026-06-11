<?php

use App\Support\CronLog;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Proves the server crontab is calling `php artisan schedule:run` (logged every minute).
Schedule::call(function () {
    CronLog::info('Scheduler heartbeat — cron is running');
})->everyMinute()->name('cron-heartbeat');

Schedule::command('leads:distribute')
    ->everyFifteenMinutes()
    ->name('leads-distribute')
    ->before(fn () => CronLog::info('Starting scheduled task', ['task' => 'leads:distribute']))
    ->onSuccess(fn () => CronLog::info('Scheduled task finished', ['task' => 'leads:distribute', 'status' => 'success']))
    ->onFailure(fn () => CronLog::error('Scheduled task failed', ['task' => 'leads:distribute', 'status' => 'failed']));

Schedule::command('data:distribute')
    ->everyFifteenMinutes()
    ->name('data-distribute')
    ->before(fn () => CronLog::info('Starting scheduled task', ['task' => 'data:distribute']))
    ->onSuccess(fn () => CronLog::info('Scheduled task finished', ['task' => 'data:distribute', 'status' => 'success']))
    ->onFailure(fn () => CronLog::error('Scheduled task failed', ['task' => 'data:distribute', 'status' => 'failed']));

Schedule::command('tasks:reminders')->everyMinute()->name('tasks-reminders');
