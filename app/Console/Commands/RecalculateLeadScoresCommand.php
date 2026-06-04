<?php

namespace App\Console\Commands;

use App\Models\Lead;
use App\Services\LeadScoreService;
use Illuminate\Console\Command;

class RecalculateLeadScoresCommand extends Command
{
    protected $signature = 'leads:recalculate-scores {--company=}';

    protected $description = 'Recalculate lead_score for all leads';

    public function handle(LeadScoreService $scoring): int
    {
        $query = Lead::withoutGlobalScopes()->with(['calls', 'visits', 'followUps']);
        if ($companyId = $this->option('company')) {
            $query->where('company_id', $companyId);
        }

        $count = 0;
        $query->chunkById(100, function ($leads) use ($scoring, &$count) {
            foreach ($leads as $lead) {
                $scoring->refresh($lead);
                $count++;
            }
        });

        $this->info("Updated scores for {$count} leads.");

        return self::SUCCESS;
    }
}
