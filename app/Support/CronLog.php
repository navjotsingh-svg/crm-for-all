<?php

namespace App\Support;

use Illuminate\Console\Scheduling\Event;
use Illuminate\Support\Facades\Log;

class CronLog
{
    public static function channel()
    {
        return Log::channel('cron');
    }

    public static function info(string $message, array $context = []): void
    {
        self::channel()->info($message, array_merge(self::baseContext(), $context));
    }

    public static function warning(string $message, array $context = []): void
    {
        self::channel()->warning($message, array_merge(self::baseContext(), $context));
    }

    public static function error(string $message, array $context = []): void
    {
        self::channel()->error($message, array_merge(self::baseContext(), $context));
    }

    public static function taskLabel(Event $task): string
    {
        if (! empty($task->command)) {
            return trim((string) $task->command);
        }

        if (! empty($task->description)) {
            return (string) $task->description;
        }

        return 'scheduled-closure';
    }

    /**
     * @return array<string, mixed>
     */
    private static function baseContext(): array
    {
        return [
            'at' => now()->toIso8601String(),
            'env' => app()->environment(),
        ];
    }
}
