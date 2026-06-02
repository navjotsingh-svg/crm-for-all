<?php

namespace Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'company')
            ->update(['role' => 'staff']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('role', 'staff')
            ->update(['role' => 'company']);
    }
};

