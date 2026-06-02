<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SaasPlansSeeder::class,
            SaasSeeder::class,
            LeadStatusSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
