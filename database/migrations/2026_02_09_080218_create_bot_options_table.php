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
        Schema::create('bot_options', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('bot_flow_id');
            $table->string('option_text');
            $table->unsignedBigInteger('next_flow_id')->nullable();

            $table->timestamps();

            $table->foreign('bot_flow_id')->references('id')->on('bot_flows')->onDelete('cascade');
            $table->foreign('next_flow_id')->references('id')->on('bot_flows')->nullOnDelete();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bot_options');
    }
};
