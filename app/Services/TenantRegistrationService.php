<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TenantRegistrationService
{
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $plan = Plan::where('slug', $data['plan_slug'] ?? 'staff-5')->first()
                ?? Plan::where('slug', 'starter')->first()
                ?? Plan::active()->first();

            $slug = $this->uniqueSlug($data['company_name']);

            $company = Company::create([
                'name' => $data['company_name'],
                'slug' => $slug,
                'industry' => $data['industry'] ?? config('industries.default', 'general'),
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'plan_id' => $plan?->id,
                'subscription_status' => 'trialing',
                'trial_ends_at' => now()->addDays(config('saas.trial_days', 14)),
                'is_active' => true,
            ]);

            app(LeadStatusService::class)->seedForCompany($company);

            return User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'admin',
                'company_id' => $company->id,
            ]);
        });
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'agency';
        $slug = $base;
        $counter = 1;

        while (Company::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
