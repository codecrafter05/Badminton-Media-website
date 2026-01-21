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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المكان
            $table->string('address'); // العنوان
            $table->text('description'); // الوصف
            $table->string('google_map_link')->nullable(); // رابط قوقل ماب
            $table->string('price')->nullable(); // السعر (إذا كان null يعرض "Free Entry")
            $table->string('category')->default('attractions'); // الفئة (restaurants, malls, attractions, parks, landmarks)
            $table->json('images'); // صور متعددة
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
