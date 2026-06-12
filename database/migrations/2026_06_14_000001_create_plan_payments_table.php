<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('razorpay_order_id')->unique();
            $table->string('razorpay_payment_id')->nullable()->unique();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('INR');
            $table->string('billing_cycle', 20)->default('monthly');
            $table->string('status', 20)->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('companies') && ! Schema::hasColumn('companies', 'subscription_ends_at')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->timestamp('subscription_ends_at')->nullable()->after('subscribed_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('companies') && Schema::hasColumn('companies', 'subscription_ends_at')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropColumn('subscription_ends_at');
            });
        }

        Schema::dropIfExists('plan_payments');
    }
};
