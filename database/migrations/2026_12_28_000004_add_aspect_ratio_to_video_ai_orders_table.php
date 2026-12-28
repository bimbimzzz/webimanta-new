<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tambahan: pilihan ukuran/rasio video (16:9 YouTube, 9:16 TikTok/Reels,
// 1:1 Feed, 4:3 Klasik). Rasio dikirim ke API MAGI-2 dan HappyWan.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_ai_orders', function (Blueprint $table) {
            $table->string('aspect_ratio', 10)->default('9:16'); // 16:9|9:16|1:1|4:3
        });
    }

    public function down(): void
    {
        Schema::table('video_ai_orders', function (Blueprint $table) {
            $table->dropColumn('aspect_ratio');
        });
    }
};
