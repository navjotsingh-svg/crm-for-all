<?php

namespace App\Console\Commands;

use App\Services\DataDistributionService;
use App\Support\CronLog;
use Illuminate\Console\Command;
use Throwable;

class DistributeDataCommand extends Command
{
    protected $signature = 'data:distribute {--force : Run even if the 15-minute interval has not elapsed}';

    protected $description = 'Assign unassigned data rows to staff using weighted round-robin';

    public function handle(DataDistributionService $distribution): int
    {
        $force = (bool) $this->option('force');
        $started = microtime(true);

        CronLog::info('data:distribute command started', ['force' => $force]);

        try {
            $totals = $distribution->distributeDueCompanies(forceInterval: ! $force);

            CronLog::info('data:distribute command completed', [
                'force' => $force,
                'assigned' => $totals['assigned'],
                'skipped' => $totals['skipped'],
                'companies' => $totals['companies'],
                'duration_ms' => (int) round((microtime(true) - $started) * 1000),
            ]);

            $this->info(sprintf(
                'Data distribution: %d assigned, %d skipped, across %d companies.',
                $totals['assigned'],
                $totals['skipped'],
                $totals['companies']
            ));

            return self::SUCCESS;
        } catch (Throwable $e) {
            CronLog::error('data:distribute command failed', [
                'force' => $force,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'duration_ms' => (int) round((microtime(true) - $started) * 1000),
            ]);

            $this->error('Data distribution failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
