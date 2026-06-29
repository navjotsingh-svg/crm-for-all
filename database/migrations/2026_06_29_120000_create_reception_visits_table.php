<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('reception_visits')) {
            return;
        }

        Schema::create('reception_visits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('lead_id')->nullable();
            $table->unsignedBigInteger('receptionist_id');
            $table->unsignedBigInteger('assigned_user_id')->nullable();
            $table->string('visitor_name');
            $table->string('phone', 20);
            $table->string('purpose', 40)->default('enquiry');
            $table->string('project')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('waiting');
            $table->string('token_no', 10)->nullable();
            $table->timestamp('checked_in_at');
            $table->timestamp('handed_over_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'checked_in_at']);
            $table->index(['company_id', 'status']);
            $table->index('lead_id');
            $table->index('receptionist_id');
            $table->index('assigned_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reception_visits');
    }
};
