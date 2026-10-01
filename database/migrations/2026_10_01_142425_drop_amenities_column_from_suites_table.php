<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suites', function (Blueprint $table) {
            // Drops the old JSON column so Laravel uses your Relationship instead
            if (Schema::hasColumn('suites', 'amenities')) {
                $table->dropColumn('amenities');
            }
        });
    }

    public function down(): void
    {
        Schema::table('suites', function (Blueprint $table) {
            $table->json('amenities')->nullable();
        });
    }
};