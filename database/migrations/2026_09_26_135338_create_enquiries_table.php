<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name');
            $table->string('email');
            $table->foreignId('suite_id')->nullable()->constrained()->nullOnDelete();
            $table->date('arrival_date');
            $table->integer('nights');
            $table->boolean('dates_flexible')->default(false);
            $table->enum('status', ['pending', 'contacted', 'converted', 'closed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};