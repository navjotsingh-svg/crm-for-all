<?php

use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('projects')) {
            return;
        }

        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'share_token')) {
                $table->string('share_token', 48)->nullable()->unique()->after('company_id');
            }
            if (! Schema::hasColumn('projects', 'public_enabled')) {
                $table->boolean('public_enabled')->default(true)->after('share_token');
            }
        });

        Project::withoutGlobalScopes()
            ->whereNull('share_token')
            ->orderBy('id')
            ->each(function (Project $project) {
                $project->update(['share_token' => Project::generateShareToken()]);
            });
    }

    public function down(): void
    {
        if (! Schema::hasTable('projects')) {
            return;
        }

        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'public_enabled')) {
                $table->dropColumn('public_enabled');
            }
            if (Schema::hasColumn('projects', 'share_token')) {
                $table->dropColumn('share_token');
            }
        });
    }
};
