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
       Schema::create('cleaning_frequencies', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // e.g. Once Weekly
        $table->string('description')->nullable(); // e.g. Perfect for maintaining...
        $table->decimal('price_per_hour', 8, 2); // e.g. 23
        $table->string('badge_text')->nullable(); // e.g. Popular
        $table->string('badge_color')->nullable(); // e.g. blue
        $table->boolean('status')->default(1);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cleaning_frequencies');
    }
};
