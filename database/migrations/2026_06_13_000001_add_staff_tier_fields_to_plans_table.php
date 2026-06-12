<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('plans')) {
            return;
        }

        Schema::table('plans', function (Blueprint $table) {
            if (! Schema::hasColumn('plans', 'unlimited_users')) {
                $table->boolean('unlimited_users')->default(false)->after('max_users');
            }
            if (! Schema::hasColumn('plans', 'price_per_user')) {
                $table->decimal('price_per_user', 10, 2)->nullable()->after('price_yearly');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('plans')) {
            return;
        }

        Schema::table('plans', function (Blueprint $table) {
            if (Schema::hasColumn('plans', 'price_per_user')) {
                $table->dropColumn('price_per_user');
            }
            if (Schema::hasColumn('plans', 'unlimited_users')) {
                $table->dropColumn('unlimited_users');
            }
        });
    }
};
