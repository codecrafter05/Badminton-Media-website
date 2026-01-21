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
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index(); // لتحديد الزوار الفريدين
            $table->string('visitor_id')->index(); // ID فريد للزائر (من cookie)
            $table->string('page_path'); // المسار (/, /media, /places)
            $table->string('page_name')->nullable(); // اسم الصفحة (Home, Media, Places)
            $table->integer('duration')->default(0); // الوقت بالثواني
            $table->boolean('is_bounce')->default(false); // إذا غادر مباشرة
            $table->boolean('is_returning')->default(false); // زائر متكرر
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('device_type')->nullable(); // desktop, mobile, tablet
            $table->string('browser')->nullable(); // Chrome, Safari, etc.
            $table->string('browser_version')->nullable();
            $table->string('os')->nullable(); // Windows, macOS, iOS, Android
            $table->string('referrer')->nullable(); // مصدر الزيارة
            $table->string('traffic_source')->nullable(); // direct, search, social, referral
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->timestamp('visited_at')->useCurrent();
            $table->timestamps();
            
            $table->index(['visitor_id', 'page_path']);
            $table->index('visited_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_visits');
    }
};
