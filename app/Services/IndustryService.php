<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\Auth;

class IndustryService
{
    public function defaultKey(): string
    {
        return (string) config('industries.default', 'general');
    }

    /** @return array<string, array<string, mixed>> */
    public function allProfiles(): array
    {
        return config('industries.profiles', []);
    }

    public function profile(string $key): array
    {
        $profiles = $this->allProfiles();

        return $profiles[$key] ?? $profiles[$this->defaultKey()] ?? [];
    }

    public function profileFor(?Company $company): array
    {
        if (! $company) {
            return $this->profile($this->defaultKey());
        }

        return $this->profile($company->industry ?: $this->defaultKey());
    }

    public function companyHasModule(?Company $company, string $module): bool
    {
        if (! $company) {
            return false;
        }

        $modules = $this->profileFor($company)['modules'] ?? [];

        return in_array($module, $modules, true);
    }

    public function currentCompanyHasModule(string $module): bool
    {
        $user = Auth::user();

        return $this->companyHasModule($user?->company, $module);
    }

    public function label(string $key, ?Company $company = null): string
    {
        $profile = $company
            ? $this->profileFor($company)
            : $this->profile($this->defaultKey());

        return $profile['labels'][$key]
            ?? config("crm.labels.{$key}")
            ?? $key;
    }

    /** @return list<string> */
    public function leadCategories(?Company $company = null): array
    {
        $profile = $company
            ? $this->profileFor($company)
            : $this->profile($this->defaultKey());

        return $profile['lead_categories'] ?? config('crm.lead_categories', []);
    }

    /** @return list<string> */
    public function leadStatuses(?Company $company = null): array
    {
        $profile = $company
            ? $this->profileFor($company)
            : $this->profile($this->defaultKey());

        return $profile['lead_statuses'] ?? config('lead_statuses.defaults', []);
    }

    /** @return list<string> */
    public function leadStages(?Company $company = null): array
    {
        $profile = $company
            ? $this->profileFor($company)
            : $this->profile($this->defaultKey());

        return $profile['lead_stages'] ?? config('lead_stages.stages', []);
    }

    public function applyForCompany(Company $company): void
    {
        $profile = $this->profileFor($company);

        config([
            'crm.labels' => array_merge(config('crm.labels', []), $profile['labels'] ?? []),
            'crm.lead_categories' => $profile['lead_categories'] ?? config('crm.lead_categories', []),
            'lead_stages.stages' => $profile['lead_stages'] ?? config('lead_stages.stages', []),
            'lead_statuses.defaults' => $profile['lead_statuses'] ?? config('lead_statuses.defaults', []),
        ]);
    }

    public function isValidKey(string $key): bool
    {
        return array_key_exists($key, $this->allProfiles());
    }

    /** @return list<string> */
    public function validKeys(): array
    {
        return array_keys($this->allProfiles());
    }
}
