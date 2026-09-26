<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suites', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('type', ['hotel_room', 'apartment', 'penthouse']);
            $table->integer('max_occupancy');
            $table->integer('bedrooms')->default(1);
            $table->decimal('price_per_night', 10, 2)->nullable();
            $table->integer('size_sqft')->nullable();
            $table->text('description');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suites');
    }
};