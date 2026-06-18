<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('leads', 'lead_origin')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->string('lead_origin', 120)->nullable()->after('source');
            });
        }

        $labels = config('lead_origins.sync_labels', []);
        foreach ($labels as $sync => $label) {
            DB::table('leads')
                ->whereNull('lead_origin')
                ->where('sync_source', $sync)
                ->update(['lead_origin' => $label]);
        }

        DB::table('leads')
            ->whereNull('lead_origin')
            ->where('sync_source', 'manual')
            ->update(['lead_origin' => 'Manual Entry']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('leads', 'lead_origin')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->dropColumn('lead_origin');
            });
        }
    }
};
