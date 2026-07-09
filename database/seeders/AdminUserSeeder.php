<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = \App\Models\Company::where('slug', 'default-company')->first();

        \App\Models\User::updateOrCreate(
            ['email' => 'admin@genalcrm.local'],
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'company_id' => $company?->id,
            ]
        );
    }
}
