<?php

namespace App\Console\Commands;

use App\Services\DataDistributionService;
use Illuminate\Console\Command;

class DistributeDataCommand extends Command
{
    protected $signature = 'data:distribute {--force : Run even if the 15-minute interval has not elapsed}';

    protected $description = 'Assign unassigned data rows to staff using weighted round-robin';

    public function handle(DataDistributionService $distribution): int
    {
        $force = (bool) $this->option('force');
        $totals = $distribution->distributeDueCompanies(forceInterval: ! $force);

        $this->info(sprintf(
            'Data distribution: %d assigned, %d skipped, across %d companies.',
            $totals['assigned'],
            $totals['skipped'],
            $totals['companies']
        ));

        return self::SUCCESS;
    }
}
