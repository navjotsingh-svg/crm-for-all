<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('projects')) {
            return;
        }

        DB::statement('SET SESSION sql_mode = ""');

        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'location')) {
                $table->string('location')->nullable()->after('name');
            }
            if (! Schema::hasColumn('projects', 'project_type')) {
                $table->string('project_type')->default('residential')->after('location');
            }
            if (! Schema::hasColumn('projects', 'commercial_subtype')) {
                $table->string('commercial_subtype')->nullable()->after('project_type');
            }
            if (! Schema::hasColumn('projects', 'description')) {
                $table->text('description')->nullable()->after('commercial_subtype');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('projects')) {
            return;
        }

        Schema::table('projects', function (Blueprint $table) {
            foreach (['location', 'project_type', 'commercial_subtype', 'description'] as $col) {
                if (Schema::hasColumn('projects', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
