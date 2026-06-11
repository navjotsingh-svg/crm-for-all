<?php

namespace App\Console\Commands;

use App\Models\LeadTask;
use App\Support\CronLog;
use Illuminate\Console\Command;

class ProcessTaskRemindersCommand extends Command
{
    protected $signature = 'tasks:reminders';

    protected $description = 'Log due task reminders (popup is shown via browser polling)';

    public function handle(): int
    {
        $dueCount = LeadTask::query()
            ->where('reminder_enabled', true)
            ->whereNull('reminder_notified_at')
            ->whereIn('status', ['not_started', 'in_progress', 'deferred'])
            ->whereNotNull('reminder_at')
            ->where('reminder_at', '<=', now())
            ->where('due_at', '>', now())
            ->count();

        CronLog::info('tasks:reminders checked', ['due_reminders' => $dueCount]);

        $this->info("Task reminders due: {$dueCount}");

        return self::SUCCESS;
    }
}
