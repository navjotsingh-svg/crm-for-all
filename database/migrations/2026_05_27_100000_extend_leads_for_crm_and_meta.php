<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            if (! Schema::hasColumn('leads', 'alternate_phone')) {
                $table->string('alternate_phone', 30)->nullable()->after('phone');
            }
            if (! Schema::hasColumn('leads', 'city')) {
                $table->string('city')->nullable()->after('location');
            }
            if (! Schema::hasColumn('leads', 'state')) {
                $table->string('state')->nullable()->after('city');
            }
            if (! Schema::hasColumn('leads', 'pincode')) {
                $table->string('pincode', 20)->nullable()->after('state');
            }
            if (! Schema::hasColumn('leads', 'business_name')) {
                $table->string('business_name')->nullable()->after('email');
            }
            if (! Schema::hasColumn('leads', 'budget')) {
                $table->string('budget')->nullable()->after('project');
            }
            if (! Schema::hasColumn('leads', 'property_type')) {
                $table->string('property_type')->nullable()->after('budget');
            }
            if (! Schema::hasColumn('leads', 'utm_source')) {
                $table->string('utm_source')->nullable()->after('source');
            }
            if (! Schema::hasColumn('leads', 'utm_medium')) {
                $table->string('utm_medium')->nullable()->after('utm_source');
            }
            if (! Schema::hasColumn('leads', 'utm_campaign')) {
                $table->string('utm_campaign')->nullable()->after('utm_medium');
            }
            if (! Schema::hasColumn('leads', 'meta_lead_id')) {
                $table->string('meta_lead_id')->nullable()->after('company_id');
            }
            if (! Schema::hasColumn('leads', 'meta_form_id')) {
                $table->string('meta_form_id')->nullable()->after('meta_lead_id');
            }
            if (! Schema::hasColumn('leads', 'meta_ad_name')) {
                $table->string('meta_ad_name')->nullable()->after('meta_form_id');
            }
            if (! Schema::hasColumn('leads', 'meta_campaign_name')) {
                $table->string('meta_campaign_name')->nullable()->after('meta_ad_name');
            }
            if (! Schema::hasColumn('leads', 'meta_payload')) {
                $table->json('meta_payload')->nullable()->after('meta_campaign_name');
            }
            if (! Schema::hasColumn('leads', 'sync_source')) {
                $table->string('sync_source', 30)->default('manual')->after('meta_payload');
            }
            if (! Schema::hasColumn('leads', 'last_synced_at')) {
                $table->timestamp('last_synced_at')->nullable()->after('sync_source');
            }
        });

        Schema::table('leads', function (Blueprint $table) {
            if (Schema::hasColumn('leads', 'meta_lead_id') && Schema::hasColumn('leads', 'company_id')) {
                $table->unique(['company_id', 'meta_lead_id'], 'leads_company_meta_lead_unique');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropUnique('leads_company_meta_lead_unique');
            $table->dropColumn([
                'alternate_phone', 'city', 'state', 'pincode', 'business_name',
                'budget', 'property_type', 'utm_source', 'utm_medium', 'utm_campaign',
                'meta_lead_id', 'meta_form_id', 'meta_ad_name', 'meta_campaign_name',
                'meta_payload', 'sync_source', 'last_synced_at',
            ]);
        });
    }
};
