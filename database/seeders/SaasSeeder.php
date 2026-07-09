<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\User;
use App\Services\LeadStatusService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SaasSeeder extends Seeder
{
    public function run(): void
    {
        if (! Plan::exists()) {
            $this->call(\Database\Seeders\SaasPlansSeeder::class);
        }

        $starter = Plan::where('slug', 'starter')->first();

        User::updateOrCreate(
            ['email' => 'superadmin@genalcrm.local'],
            [
                'name' => 'Platform Admin',
                'password' => Hash::make('superadmin123'),
                'role' => 'super_admin',
                'company_id' => null,
            ]
        );

        $organization = Organization::firstOrCreate(
            ['slug' => 'default-partner'],
            [
                'name' => 'Default Channel Partner',
                'email' => 'partner@genalcrm.local',
                'max_companies' => 50,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'partner@genalcrm.local'],
            [
                'name' => 'Channel Partner Admin',
                'password' => Hash::make('partner123'),
                'role' => 'organization',
                'organization_id' => $organization->id,
                'company_id' => null,
                'is_active' => true,
            ]
        );

        $company = Company::firstOrCreate(
            ['slug' => 'default-company'],
            [
                'organization_id' => $organization->id,
                'name' => 'Default Company',
                'industry' => 'general',
                'email' => 'admin@genalcrm.local',
                'plan_id' => $starter?->id,
                'subscription_status' => 'active',
                'trial_ends_at' => now()->addYear(),
                'subscribed_at' => now(),
                'is_active' => true,
            ]
        );

        if (! $company->organization_id) {
            $company->update(['organization_id' => $organization->id]);
        }

        User::updateOrCreate(
            ['email' => 'admin@genalcrm.local'],
            [
                'name' => 'Company Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'company_id' => $company->id,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@genalcrm.local'],
            [
                'name' => 'Demo Staff',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
                'company_id' => $company->id,
                'is_active' => true,
            ]
        );

        app(LeadStatusService::class)->seedForCompany($company);
    }
}
