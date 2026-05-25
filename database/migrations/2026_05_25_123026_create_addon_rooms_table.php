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
       Schema::create('addon_rooms', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // e.g. Study
        $table->decimal('price', 8, 2); // e.g. 10
        $table->boolean('status')->default(1);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addon_rooms');
    }
};
