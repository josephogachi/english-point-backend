<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suites', function (Blueprint $table) {
            if (!Schema::hasColumn('suites', 'slug')) {
                $table->string('slug')->nullable();
            }
            if (!Schema::hasColumn('suites', 'type')) {
                $table->string('type')->nullable();
            }
            if (!Schema::hasColumn('suites', 'price_per_night')) {
                $table->decimal('price_per_night', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('suites', 'max_occupancy')) {
                $table->integer('max_occupancy')->default(2);
            }
            if (!Schema::hasColumn('suites', 'bedrooms')) {
                $table->integer('bedrooms')->default(1);
            }
            if (!Schema::hasColumn('suites', 'size_sqft')) {
                $table->string('size_sqft')->nullable();
            }
            if (!Schema::hasColumn('suites', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        // Rollback safety if needed
    }
};