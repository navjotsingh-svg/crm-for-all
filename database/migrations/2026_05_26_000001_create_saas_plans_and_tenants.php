<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('plans')) {
            Schema::create('plans', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->decimal('price_monthly', 10, 2)->default(0);
                $table->decimal('price_yearly', 10, 2)->default(0);
                $table->unsignedInteger('max_users')->default(5);
                $table->unsignedInteger('max_leads')->default(500);
                $table->unsignedInteger('max_projects')->default(10);
                $table->boolean('is_active')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->json('features')->nullable();
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('companies')) {
            Schema::create('companies', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('domain')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete();
                $table->string('subscription_status')->default('trialing');
                $table->timestamp('trial_ends_at')->nullable();
                $table->timestamp('subscribed_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('settings')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('companies', function (Blueprint $table) {
                if (! Schema::hasColumn('companies', 'slug')) {
                    $table->string('slug')->nullable()->after('name');
                }
                if (! Schema::hasColumn('companies', 'email')) {
                    $table->string('email')->nullable()->after('domain');
                }
                if (! Schema::hasColumn('companies', 'phone')) {
                    $table->string('phone')->nullable()->after('email');
                }
                if (! Schema::hasColumn('companies', 'plan_id')) {
                    $table->foreignId('plan_id')->nullable()->after('phone');
                }
                if (! Schema::hasColumn('companies', 'subscription_status')) {
                    $table->string('subscription_status')->default('trialing')->after('plan_id');
                }
                if (! Schema::hasColumn('companies', 'trial_ends_at')) {
                    $table->timestamp('trial_ends_at')->nullable()->after('subscription_status');
                }
                if (! Schema::hasColumn('companies', 'subscribed_at')) {
                    $table->timestamp('subscribed_at')->nullable()->after('trial_ends_at');
                }
                if (! Schema::hasColumn('companies', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('subscribed_at');
                }
                if (! Schema::hasColumn('companies', 'settings')) {
                    $table->json('settings')->nullable()->after('is_active');
                }
            });
        }

        foreach (['leads', 'projects', 'statuses'] as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'company_id')) {
                continue;
            }

            DB::statement('SET SESSION sql_mode = ""');

            if (Schema::hasColumn($tableName, 'created_at')) {
                DB::statement("ALTER TABLE `{$tableName}`
                    MODIFY `created_at` DATETIME NULL DEFAULT NULL,
                    MODIFY `updated_at` DATETIME NULL DEFAULT NULL");
            }

            DB::statement("ALTER TABLE `{$tableName}` ADD `company_id` BIGINT UNSIGNED NULL");
            DB::statement("ALTER TABLE `{$tableName}` ADD INDEX `{$tableName}_company_id_index` (`company_id`)");
        }

        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'company_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('company_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        if (Schema::hasTable('plans') && ! DB::table('plans')->exists()) {
            $this->seedPlansAndDefaultTenant();
        } elseif (Schema::hasTable('companies')) {
            $this->assignExistingDataToDefaultTenant();
        }
    }

    public function down(): void
    {
        foreach (['leads', 'projects', 'statuses'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'company_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->dropColumn('company_id');
                });
            }
        }

        Schema::dropIfExists('companies');
        Schema::dropIfExists('plans');
    }

    private function assignExistingDataToDefaultTenant(): void
    {
        $companyId = DB::table('companies')->value('id');
        if (! $companyId) {
            return;
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'company_id')) {
            DB::table('users')->whereNull('company_id')->where('role', '!=', 'super_admin')->update(['company_id' => $companyId]);
        }
        foreach (['leads', 'projects', 'statuses'] as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'company_id')) {
                DB::table($table)->whereNull('company_id')->update(['company_id' => $companyId]);
            }
        }
    }

    private function seedPlansAndDefaultTenant(): void
    {
        if (! Schema::hasTable('plans')) {
            return;
        }

        $now = now();
        $plans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'description' => 'For solo agents getting started',
                'price_monthly' => 29,
                'price_yearly' => 290,
                'max_users' => 3,
                'max_leads' => 500,
                'max_projects' => 5,
                'is_active' => true,
                'is_featured' => false,
                'features' => json_encode(['Lead management', 'Follow-ups', 'Basic reports']),
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Professional',
                'slug' => 'professional',
                'description' => 'Growing sales teams',
                'price_monthly' => 79,
                'price_yearly' => 790,
                'max_users' => 15,
                'max_leads' => 5000,
                'max_projects' => 25,
                'is_active' => true,
                'is_featured' => true,
                'features' => json_encode(['Everything in Starter', 'Bulk import', 'Meta leads', 'Team assignment']),
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'Large agencies with custom needs',
                'price_monthly' => 199,
                'price_yearly' => 1990,
                'max_users' => 100,
                'max_leads' => 50000,
                'max_projects' => 100,
                'is_active' => true,
                'is_featured' => false,
                'features' => json_encode(['Everything in Professional', 'Priority support', 'Custom integrations']),
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('plans')->insert($plans);

        $starterPlanId = DB::table('plans')->where('slug', 'starter')->value('id');

        $companyId = null;
        if (Schema::hasTable('companies') && ! DB::table('companies')->exists()) {
            $companyId = DB::table('companies')->insertGetId([
                'name' => 'Default Agency',
                'slug' => 'default-agency',
                'email' => 'admin@realstatecrm.local',
                'plan_id' => $starterPlanId,
                'subscription_status' => 'active',
                'trial_ends_at' => now()->addDays(14),
                'subscribed_at' => now(),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } elseif (Schema::hasTable('companies')) {
            $companyId = DB::table('companies')->value('id');
        }

        if ($companyId) {
            if (Schema::hasTable('users') && Schema::hasColumn('users', 'company_id')) {
                DB::table('users')->whereNull('company_id')->update(['company_id' => $companyId]);
            }
            foreach (['leads', 'projects', 'statuses'] as $table) {
                if (Schema::hasTable($table) && Schema::hasColumn($table, 'company_id')) {
                    DB::table($table)->whereNull('company_id')->update(['company_id' => $companyId]);
                }
            }
        }

        if (Schema::hasTable('companies')) {
            foreach (DB::table('companies')->where(function ($q) {
                $q->whereNull('slug')->orWhere('slug', '');
            })->get() as $company) {
                DB::table('companies')->where('id', $company->id)->update([
                    'slug' => Str::slug($company->name ?: 'agency').'-'.$company->id,
                ]);
            }
        }
    }
};
