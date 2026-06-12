<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('companies') && ! Schema::hasColumn('companies', 'extra_staff_seats')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->unsignedInteger('extra_staff_seats')->default(0)->after('subscription_ends_at');
            });
        }

        if (Schema::hasTable('plan_payments')) {
            Schema::table('plan_payments', function (Blueprint $table) {
                if (! Schema::hasColumn('plan_payments', 'payment_type')) {
                    $table->string('payment_type', 32)->default('plan_subscription')->after('plan_id');
                }
                if (! Schema::hasColumn('plan_payments', 'seats_purchased')) {
                    $table->unsignedSmallInteger('seats_purchased')->nullable()->after('billing_cycle');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('companies') && Schema::hasColumn('companies', 'extra_staff_seats')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropColumn('extra_staff_seats');
            });
        }

        if (Schema::hasTable('plan_payments')) {
            Schema::table('plan_payments', function (Blueprint $table) {
                if (Schema::hasColumn('plan_payments', 'payment_type')) {
                    $table->dropColumn('payment_type');
                }
                if (Schema::hasColumn('plan_payments', 'seats_purchased')) {
                    $table->dropColumn('seats_purchased');
                }
            });
        }
    }
};
