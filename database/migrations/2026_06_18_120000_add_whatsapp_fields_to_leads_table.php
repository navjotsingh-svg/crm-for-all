<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('leads', 'whatsapp_message_id')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->string('whatsapp_message_id', 120)->nullable()->after('meta_payload');
                $table->json('whatsapp_payload')->nullable()->after('whatsapp_message_id');
                $table->index(['company_id', 'whatsapp_message_id'], 'leads_company_whatsapp_message_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('leads', 'whatsapp_message_id')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->dropIndex('leads_company_whatsapp_message_idx');
                $table->dropColumn(['whatsapp_message_id', 'whatsapp_payload']);
            });
        }
    }
};
