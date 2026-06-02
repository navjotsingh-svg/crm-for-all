<?php

namespace Database\Seeders;

use App\Services\LeadStatusService;
use Illuminate\Database\Seeder;

class LeadStatusSeeder extends Seeder
{
    public function run(): void
    {
        $created = app(LeadStatusService::class)->seedForAllCompanies();

        $this->command?->info("Lead statuses: {$created} new record(s) created across all companies.");
    }
}
