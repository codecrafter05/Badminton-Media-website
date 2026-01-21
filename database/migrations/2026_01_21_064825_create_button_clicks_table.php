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
        Schema::create('button_clicks', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->string('visitor_id')->index();
            $table->string('button_type'); // google_map, download, zoom, etc.
            $table->string('button_text')->nullable();
            $table->string('page_path'); // الصفحة التي تم الضغط فيها
            $table->string('related_id')->nullable(); // ID المكان (إذا كان زر View on Map)
            $table->string('related_name')->nullable(); // اسم المكان
            $table->string('url')->nullable(); // الرابط الذي تم الضغط عليه
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('clicked_at')->useCurrent();
            $table->timestamps();
            
            $table->index(['visitor_id', 'button_type']);
            $table->index('clicked_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('button_clicks');
    }
};
