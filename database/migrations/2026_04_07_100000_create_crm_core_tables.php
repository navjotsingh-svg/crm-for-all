<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('statuses')) {
            Schema::create('statuses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->nullable()->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->unsignedTinyInteger('staus')->default(1);
                $table->timestamps();
                $table->index(['company_id', 'name']);
            });
        }

        if (! Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->nullable()->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->unsignedTinyInteger('staus')->default(1);
                $table->timestamps();
                $table->index(['company_id', 'name']);
            });
        }

        if (! Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->nullable()->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->string('name');
                $table->string('email')->nullable();
                $table->string('phone', 30)->nullable();
                $table->string('status')->nullable();
                $table->unsignedSmallInteger('lead_score')->nullable();
                $table->timestamp('lead_scored_at')->nullable();
                $table->string('stage')->nullable();
                $table->text('notes')->nullable();
                $table->string('project')->nullable();
                $table->string('source')->nullable();
                $table->string('lead_origin')->nullable();
                $table->string('location')->nullable();
                $table->timestamps();
                $table->index(['company_id', 'status']);
                $table->index(['company_id', 'user_id']);
            });
        }

        if (! Schema::hasTable('follow_ups')) {
            Schema::create('follow_ups', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
                $table->date('follow_up_date');
                $table->text('remark')->nullable();
                $table->boolean('complete')->default(false);
                $table->timestamps();
                $table->index(['lead_id', 'follow_up_date']);
            });
        }

        if (! Schema::hasTable('dump_leads')) {
            Schema::create('dump_leads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->text('remark')->nullable();
                $table->timestamps();
                $table->unique('lead_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dump_leads');
        Schema::dropIfExists('follow_ups');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('statuses');
    }
};
