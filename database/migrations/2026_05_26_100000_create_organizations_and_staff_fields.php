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
        if (! Schema::hasTable('organizations')) {
            Schema::create('organizations', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->unsignedInteger('max_companies')->default(10);
                $table->unsignedInteger('default_staff_lead_limit')->nullable();
                $table->decimal('default_staff_monthly_fee', 10, 2)->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('settings')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('companies') && ! Schema::hasColumn('companies', 'organization_id')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->foreignId('organization_id')->nullable()->after('id')->constrained()->nullOnDelete();
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'organization_id')) {
                    $table->foreignId('organization_id')->nullable()->after('company_id')->constrained()->nullOnDelete();
                }
                if (! Schema::hasColumn('users', 'lead_limit')) {
                    $table->unsignedInteger('lead_limit')->nullable()->after('role');
                }
                if (! Schema::hasColumn('users', 'monthly_fee')) {
                    $table->decimal('monthly_fee', 10, 2)->nullable()->after('lead_limit');
                }
                if (! Schema::hasColumn('users', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('monthly_fee');
                }
            });
        }

        $this->seedDefaultOrganization();
    }

    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                foreach (['organization_id', 'lead_limit', 'monthly_fee', 'is_active'] as $col) {
                    if (Schema::hasColumn('users', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('companies') && Schema::hasColumn('companies', 'organization_id')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropForeign(['organization_id']);
                $table->dropColumn('organization_id');
            });
        }

        Schema::dropIfExists('organizations');
    }

    private function seedDefaultOrganization(): void
    {
        if (! Schema::hasTable('organizations') || DB::table('organizations')->exists()) {
            return;
        }

        $orgId = DB::table('organizations')->insertGetId([
            'name' => 'Default Channel Partner',
            'slug' => 'default-partner',
            'email' => 'partner@realstatecrm.local',
            'phone' => null,
            'max_companies' => 50,
            'default_staff_lead_limit' => 500,
            'default_staff_monthly_fee' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (Schema::hasTable('companies')) {
            DB::table('companies')->whereNull('organization_id')->update(['organization_id' => $orgId]);
        }
    }
};
