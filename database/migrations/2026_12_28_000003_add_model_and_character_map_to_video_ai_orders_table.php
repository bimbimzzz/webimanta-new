<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tambahan: pilihan model (MAGI-2 utama / HappyWan premium via fal.ai)
// dan pemetaan 9 foto referensi ke karakter (siapa bicara = gambar mana).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_ai_orders', function (Blueprint $table) {
            $table->string('model', 20)->default('magi-2'); // magi-2|happywan
            $table->string('resolution', 10)->nullable(); // 480p|720p|1080p
            $table->string('provider_job_id', 128)->nullable();
            // [{image:1, slot:'Pemeran utama', name:'...', role:'...'}]
            $table->json('character_map')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('video_ai_orders', function (Blueprint $table) {
            $table->dropColumn(['model', 'resolution', 'provider_job_id', 'character_map']);
        });
    }
};
