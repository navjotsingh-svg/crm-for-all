<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();

            // SaaS relation
            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            // Session tracking (no login required)
            $table->string('session_id');

            // Message data
            $table->enum('sender', ['user', 'bot']);
            $table->text('message');

            $table->string('ip_address')->nullable();
            $table->string('source')->default('website');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
