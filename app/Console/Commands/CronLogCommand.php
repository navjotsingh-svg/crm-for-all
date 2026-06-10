<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CronLogCommand extends Command
{
    protected $signature = 'cron:log {--lines=40 : Number of recent log lines to show}';

    protected $description = 'Show recent scheduler / cron log entries';

    public function handle(): int
    {
        $path = storage_path('logs/cron.log');
        $lines = max(5, (int) $this->option('lines'));

        if (! is_readable($path)) {
            $this->warn('No cron log yet at: '.$path);
            $this->line('Run `php artisan schedule:run` once, or wait for the server crontab.');

            return self::SUCCESS;
        }

        $content = $this->tail($path, $lines);

        $this->line('Cron log: '.$path);
        $this->newLine();
        $this->line($content ?: '(empty log file)');

        return self::SUCCESS;
    }

    private function tail(string $path, int $lines): string
    {
        $file = new \SplFileObject($path, 'r');
        $file->seek(PHP_INT_MAX);
        $lastLine = $file->key();
        $start = max(0, $lastLine - $lines);

        $buffer = [];
        $file->seek($start);
        while (! $file->eof()) {
            $line = $file->current();
            if ($line !== false && $line !== '') {
                $buffer[] = rtrim($line, "\r\n");
            }
            $file->next();
        }

        return implode(PHP_EOL, $buffer);
    }
}
