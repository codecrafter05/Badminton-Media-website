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
        Schema::create('category_visits', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الفئة (Restaurants, Shopping Malls, etc.)
            $table->string('slug')->unique(); // slug للاستخدام في الكود (restaurants, malls, etc.)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_visits');
    }
};
