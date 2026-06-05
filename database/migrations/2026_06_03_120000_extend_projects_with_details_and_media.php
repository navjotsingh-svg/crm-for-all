<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                $columns = [
                    'builder_name' => fn () => $table->string('builder_name')->nullable()->after('name'),
                    'rera_number' => fn () => $table->string('rera_number', 100)->nullable()->after('builder_name'),
                    'city' => fn () => $table->string('city')->nullable()->after('location'),
                    'state' => fn () => $table->string('state')->nullable()->after('city'),
                    'pincode' => fn () => $table->string('pincode', 20)->nullable()->after('state'),
                    'maps_url' => fn () => $table->string('maps_url', 500)->nullable()->after('pincode'),
                    'total_towers' => fn () => $table->unsignedSmallInteger('total_towers')->nullable()->after('commercial_subtype'),
                    'total_floors' => fn () => $table->unsignedSmallInteger('total_floors')->nullable()->after('total_towers'),
                    'total_units' => fn () => $table->unsignedInteger('total_units')->nullable()->after('total_floors'),
                    'unit_types' => fn () => $table->json('unit_types')->nullable()->after('total_units'),
                    'area_min' => fn () => $table->decimal('area_min', 10, 2)->nullable()->after('unit_types'),
                    'area_max' => fn () => $table->decimal('area_max', 10, 2)->nullable()->after('area_min'),
                    'price_min' => fn () => $table->decimal('price_min', 14, 2)->nullable()->after('area_max'),
                    'price_max' => fn () => $table->decimal('price_max', 14, 2)->nullable()->after('price_min'),
                    'possession_date' => fn () => $table->date('possession_date')->nullable()->after('price_max'),
                    'possession_status' => fn () => $table->string('possession_status', 40)->nullable()->after('possession_date'),
                    'amenities' => fn () => $table->json('amenities')->nullable()->after('possession_status'),
                    'highlights' => fn () => $table->text('highlights')->nullable()->after('amenities'),
                    'hero_image' => fn () => $table->string('hero_image', 500)->nullable()->after('highlights'),
                ];

                foreach ($columns as $name => $callback) {
                    if (! Schema::hasColumn('projects', $name)) {
                        $callback();
                    }
                }
            });
        }

        if (! Schema::hasTable('project_media')) {
            Schema::create('project_media', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id');
                $table->unsignedBigInteger('company_id')->nullable();
                $table->string('media_type', 30);
                $table->string('title')->nullable();
                $table->string('file_path', 500);
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->timestamps();

                $table->index(['project_id', 'media_type']);
                $table->index('company_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_media');

        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn([
                    'builder_name', 'rera_number', 'city', 'state', 'pincode', 'maps_url',
                    'total_towers', 'total_floors', 'total_units', 'unit_types',
                    'area_min', 'area_max', 'price_min', 'price_max',
                    'possession_date', 'possession_status', 'amenities', 'highlights', 'hero_image',
                ]);
            });
        }
    }
};
