<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->string('image'); // মেইন সার্ভিসের ছবি
            $table->longText('service_description')->nullable();
            
            // সব এক্সট্রা সেকশনের ডাটা (টাইটেল, ডেসক্রিপশন, এক্সট্রা ইমেজ) এই একটা কলামেই Array/JSON হিসেবে থাকবে
            $table->json('extra_details')->nullable(); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};