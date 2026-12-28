<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Notifikasi WhatsApp pelanggan: nomor tersimpan ternormalisasi 628xx di
// kolom whatsapp yang sudah ada; kolom ini menandai notifikasi otomatis
// sudah terkirim supaya webhook/cek status berulang tidak mengirim dobel.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_ai_orders', function (Blueprint $table) {
            $table->timestamp('wa_paid_notified_at')->nullable();
            $table->timestamp('wa_finished_notified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('video_ai_orders', function (Blueprint $table) {
            $table->dropColumn(['wa_paid_notified_at', 'wa_finished_notified_at']);
        });
    }
};
