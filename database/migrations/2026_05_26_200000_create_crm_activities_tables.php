<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('follow_ups')) {
            DB::statement('SET SESSION sql_mode = ""');

            if (! Schema::hasColumn('follow_ups', 'user_id')) {
                DB::statement('ALTER TABLE `follow_ups` ADD `user_id` BIGINT UNSIGNED NULL');
            }
            if (! Schema::hasColumn('follow_ups', 'company_id')) {
                DB::statement('ALTER TABLE `follow_ups` ADD `company_id` BIGINT UNSIGNED NULL');
            }
        }

        if (! Schema::hasTable('lead_calls')) {
            Schema::create('lead_calls', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('lead_id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('company_id')->nullable();
                $table->string('call_type')->default('outbound');
                $table->unsignedSmallInteger('duration_minutes')->nullable();
                $table->string('outcome')->nullable();
                $table->text('notes')->nullable();
                $table->dateTime('called_at');
                $table->timestamps();
                $table->index(['user_id', 'called_at']);
                $table->index(['company_id', 'called_at']);
                $table->index(['lead_id']);
            });
        }

        if (! Schema::hasTable('site_visits')) {
            Schema::create('site_visits', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('lead_id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('company_id')->nullable();
                $table->date('visit_date');
                $table->time('visit_time')->nullable();
                $table->string('location')->nullable();
                $table->string('status')->default('scheduled');
                $table->text('notes')->nullable();
                $table->dateTime('completed_at')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'visit_date']);
                $table->index(['company_id', 'visit_date']);
                $table->index(['lead_id']);
            });
        }

        $this->backfillFollowUps();
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
        Schema::dropIfExists('lead_calls');

        if (Schema::hasTable('follow_ups')) {
            Schema::table('follow_ups', function (Blueprint $table) {
                foreach (['user_id', 'company_id'] as $col) {
                    if (Schema::hasColumn('follow_ups', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }

    private function backfillFollowUps(): void
    {
        if (! Schema::hasTable('follow_ups') || ! Schema::hasTable('leads')) {
            return;
        }

        DB::statement('SET SESSION sql_mode = ""');

        $followUps = DB::table('follow_ups')
            ->join('leads', 'follow_ups.lead_id', '=', 'leads.id')
            ->whereNull('follow_ups.user_id')
            ->select('follow_ups.id', 'leads.user_id', 'leads.company_id')
            ->get();

        foreach ($followUps as $row) {
            DB::table('follow_ups')->where('id', $row->id)->update([
                'user_id' => $row->user_id,
                'company_id' => $row->company_id,
            ]);
        }
    }
};
