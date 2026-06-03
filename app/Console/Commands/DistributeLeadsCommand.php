<?php

namespace App\Console\Commands;

use App\Services\LeadDistributionService;
use Illuminate\Console\Command;

class DistributeLeadsCommand extends Command
{
    protected $signature = 'leads:distribute {--force : Run even if the 15-minute interval has not elapsed}';

    protected $description = 'Assign unassigned leads to staff using weighted round-robin';

    public function handle(LeadDistributionService $distribution): int
    {
        $force = (bool) $this->option('force');
        $totals = $distribution->distributeDueCompanies(forceInterval: ! $force);

        $this->info(sprintf(
            'Lead distribution: %d assigned, %d skipped, across %d companies.',
            $totals['assigned'],
            $totals['skipped'],
            $totals['companies']
        ));

        return self::SUCCESS;
    }
}
