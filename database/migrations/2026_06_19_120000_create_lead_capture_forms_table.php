<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_capture_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('public_token', 32)->unique();
            $table->text('description')->nullable();
            $table->json('fields')->nullable();
            $table->json('settings')->nullable();
            $table->string('lead_source', 120)->default('Website');
            $table->string('lead_origin', 120)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('submissions_count')->default(0);
            $table->timestamps();

            $table->index(['company_id', 'is_active']);
        });

        Schema::table('leads', function (Blueprint $table) {
            if (! Schema::hasColumn('leads', 'capture_form_id')) {
                $table->foreignId('capture_form_id')
                    ->nullable()
                    ->after('company_id')
                    ->constrained('lead_capture_forms')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            if (Schema::hasColumn('leads', 'capture_form_id')) {
                $table->dropConstrainedForeignId('capture_form_id');
            }
        });

        Schema::dropIfExists('lead_capture_forms');
    }
};
