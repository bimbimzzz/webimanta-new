<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tambahan: audio referensi milik pelanggan sendiri (1 file per order).
// File audio disimpan di storage, database hanya menyimpan path + metadata.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_ai_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('video_ai_orders', 'audio_path')) {
                $table->string('audio_path')->nullable();
                $table->string('audio_original_name')->nullable();
                $table->string('audio_mime', 60)->nullable();
                $table->unsignedInteger('audio_size_kb')->nullable();
                $table->boolean('audio_rights_confirmed')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('video_ai_orders', function (Blueprint $table) {
            $table->dropColumn([
                'audio_path', 'audio_original_name', 'audio_mime',
                'audio_size_kb', 'audio_rights_confirmed',
            ]);
        });
    }
};
