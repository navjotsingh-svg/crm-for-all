<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class SaasPlansSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = config('plan_tiers.defaults', []);

        foreach ($defaults as $tier) {
            Plan::updateOrCreate(
                ['slug' => $tier['slug']],
                array_merge($tier, [
                    'is_active' => $tier['is_active'] ?? true,
                    'features' => $tier['features'] ?? [
                        $tier['description'] ?? 'Staff tier package',
                        'Unlimited leads & projects',
                        'Tasks & follow-ups',
                        'Property share links',
                    ],
                ])
            );
        }

        // Legacy plans — keep for existing tenants but hide from new signups
        foreach (['starter', 'professional', 'enterprise'] as $legacySlug) {
            Plan::where('slug', $legacySlug)->update(['is_active' => false, 'is_featured' => false]);
        }
    }
}
