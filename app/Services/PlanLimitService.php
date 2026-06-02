<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Lead;
use App\Models\Project;
use App\Models\User;

class PlanLimitService
{
    public function canAddUser(Company $company): bool
    {
        $limits = $company->limits();
        $count = User::withoutGlobalScopes()
            ->where('company_id', $company->id)
            ->where('role', 'staff')
            ->where('is_active', true)
            ->count();

        return $count < $limits['max_users'];
    }

    public function canAddLead(Company $company): bool
    {
        $limits = $company->limits();
        $count = Lead::withoutGlobalScopes()
            ->where('company_id', $company->id)
            ->count();

        return $count < $limits['max_leads'];
    }

    public function canAddProject(Company $company): bool
    {
        $limits = $company->limits();
        $count = Project::withoutGlobalScopes()
            ->where('company_id', $company->id)
            ->count();

        return $count < $limits['max_projects'];
    }

    public function usage(Company $company): array
    {
        return [
            'users' => User::withoutGlobalScopes()
                ->where('company_id', $company->id)
                ->where('role', 'staff')
                ->where('is_active', true)
                ->count(),
            'leads' => Lead::withoutGlobalScopes()
                ->where('company_id', $company->id)
                ->count(),
            'projects' => Project::withoutGlobalScopes()
                ->where('company_id', $company->id)
                ->count(),
            'limits' => $company->limits(),
        ];
    }
}
