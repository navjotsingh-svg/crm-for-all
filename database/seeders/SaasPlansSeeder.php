<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class SaasPlansSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'description' => 'For solo agents getting started',
                'price_monthly' => 999,
                'price_yearly' => 9990,
                'max_users' => 3,
                'max_leads' => 500,
                'max_projects' => 5,
                'is_active' => true,
                'is_featured' => false,
                'features' => ['Lead management', 'Follow-ups', 'Basic reports'],
                'sort_order' => 1,
            ],
            [
                'name' => 'Professional',
                'slug' => 'professional',
                'description' => 'Growing real estate teams',
                'price_monthly' => 2999,
                'price_yearly' => 29990,
                'max_users' => 15,
                'max_leads' => 5000,
                'max_projects' => 25,
                'is_active' => true,
                'is_featured' => true,
                'features' => ['Everything in Starter', 'Bulk import', 'Meta leads', 'Team assignment'],
                'sort_order' => 2,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'Large agencies with custom needs',
                'price_monthly' => 9999,
                'price_yearly' => 99990,
                'max_users' => 100,
                'max_leads' => 50000,
                'max_projects' => 100,
                'is_active' => true,
                'is_featured' => false,
                'features' => ['Everything in Professional', 'Priority support', 'Custom integrations'],
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
