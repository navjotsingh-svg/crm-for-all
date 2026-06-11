<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lead_tasks')) {
            return;
        }

        Schema::create('lead_tasks', function (Blueprint $table) {
            $table->id();
            $table->uuid('batch_id')->nullable()->index();
            $table->unsignedBigInteger('company_id')->nullable()->index();
            $table->unsignedBigInteger('lead_id')->index();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('subject');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('not_started')->index();
            $table->string('priority', 16)->default('normal');
            $table->dateTime('due_at')->index();
            $table->boolean('reminder_enabled')->default(false);
            $table->unsignedSmallInteger('reminder_minutes_before')->default(10);
            $table->dateTime('reminder_at')->nullable()->index();
            $table->dateTime('reminder_notified_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status', 'due_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_tasks');
    }
};
