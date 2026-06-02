<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Status;

class LeadStatusService
{
    public function defaultNames(): array
    {
        return config('lead_statuses.defaults', []);
    }

    /**
     * Ensure all default statuses exist for a company. Safe to run multiple times.
     */
    public function seedForCompany(Company $company): int
    {
        $created = 0;

        foreach ($this->defaultNames() as $name) {
            $status = Status::withoutGlobalScopes()->firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $name,
                ],
                ['staus' => 1]
            );

            if ($status->wasRecentlyCreated) {
                $created++;
            } elseif ($status->staus != 1) {
                $status->update(['staus' => 1]);
            }
        }

        return $created;
    }

    /**
     * Seed defaults for every company in the system.
     */
    public function seedForAllCompanies(): int
    {
        $total = 0;

        Company::query()->each(function (Company $company) use (&$total) {
            $total += $this->seedForCompany($company);
        });

        return $total;
    }
}
