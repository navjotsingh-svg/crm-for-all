<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\User;
use App\Support\PasswordGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OrganizationCompanyService
{
    public function createCompany(Organization $organization, array $data): Company
    {
        if (! $organization->canAddCompany()) {
            throw new \RuntimeException('Company limit reached for this organization.');
        }

        return DB::transaction(function () use ($organization, $data) {
            $plan = Plan::where('slug', $data['plan_slug'] ?? 'staff-5')->first()
                ?? Plan::where('slug', 'starter')->first()
                ?? Plan::active()->first();

            $company = Company::create([
                'organization_id' => $organization->id,
                'name' => $data['company_name'],
                'slug' => $this->uniqueCompanySlug($data['company_name']),
                'industry' => $data['industry'] ?? config('industries.default', 'general'),
                'email' => $data['company_email'] ?? $data['admin_email'],
                'phone' => $data['company_phone'] ?? null,
                'plan_id' => $plan?->id,
                'subscription_status' => 'trialing',
                'trial_ends_at' => now()->addDays(config('saas.trial_days', 14)),
                'is_active' => true,
            ]);

            if (! empty($data['admin_email'])) {
                $plainPassword = ! empty($data['generate_password']) || empty($data['admin_password'])
                    ? PasswordGenerator::make()
                    : (string) $data['admin_password'];

                $admin = User::create([
                    'name' => $data['admin_name'] ?? $data['company_name'].' Admin',
                    'email' => $data['admin_email'],
                    'password' => Hash::make($plainPassword),
                    'role' => 'admin',
                    'company_id' => $company->id,
                    'organization_id' => null,
                    'is_active' => true,
                ]);

                if (filter_var($data['send_credentials_email'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                    $company->adminCredentialsEmailSent = app(UserCredentialsMailService::class)
                        ->sendLoginCredentials($admin, $plainPassword, $company->name, 'Company Admin');
                }
            }

            app(LeadStatusService::class)->seedForCompany($company);

            return $company;
        });
    }

    private function uniqueCompanySlug(string $name): string
    {
        $base = Str::slug($name) ?: 'company';
        $slug = $base;
        $counter = 1;

        while (Company::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
