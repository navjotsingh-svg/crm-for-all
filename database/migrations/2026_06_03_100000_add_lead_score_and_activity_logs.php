<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('leads', 'lead_score')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->unsignedTinyInteger('lead_score')->default(0)->after('status');
                $table->timestamp('lead_scored_at')->nullable()->after('lead_score');
            });
        }

        if (! Schema::hasTable('lead_activity_logs')) {
            Schema::create('lead_activity_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('lead_id');
                $table->unsignedBigInteger('company_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('event_type', 40);
                $table->string('summary', 500)->nullable();
                $table->json('meta')->nullable();
                $table->timestamps();

                $table->index(['lead_id', 'created_at']);
                $table->index(['company_id', 'event_type']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_activity_logs');

        if (Schema::hasColumn('leads', 'lead_score')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->dropColumn(['lead_score', 'lead_scored_at']);
            });
        }
    }
};
