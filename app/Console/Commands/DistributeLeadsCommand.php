<?php

namespace App\Console\Commands;

use App\Services\LeadDistributionService;
use App\Support\CronLog;
use Illuminate\Console\Command;
use Throwable;

class DistributeLeadsCommand extends Command
{
    protected $signature = 'leads:distribute {--force : Run even if the 15-minute interval has not elapsed}';

    protected $description = 'Assign unassigned leads to staff using weighted round-robin';

    public function handle(LeadDistributionService $distribution): int
    {
        $force = (bool) $this->option('force');
        $started = microtime(true);

        CronLog::info('leads:distribute command started', ['force' => $force]);

        try {
            $totals = $distribution->distributeDueCompanies(forceInterval: ! $force);

            CronLog::info('leads:distribute command completed', [
                'force' => $force,
                'assigned' => $totals['assigned'],
                'skipped' => $totals['skipped'],
                'companies' => $totals['companies'],
                'duration_ms' => (int) round((microtime(true) - $started) * 1000),
            ]);

            $this->info(sprintf(
                'Lead distribution: %d assigned, %d skipped, across %d companies.',
                $totals['assigned'],
                $totals['skipped'],
                $totals['companies']
            ));

            return self::SUCCESS;
        } catch (Throwable $e) {
            CronLog::error('leads:distribute command failed', [
                'force' => $force,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'duration_ms' => (int) round((microtime(true) - $started) * 1000),
            ]);

            $this->error('Lead distribution failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
