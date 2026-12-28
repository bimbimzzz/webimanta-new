<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Akun pelanggan Video AI (nomor WhatsApp + kata sandi ter-hash).
        if (! Schema::hasTable('video_ai_customers')) {
            Schema::create('video_ai_customers', function (Blueprint $table) {
                $table->id();
                $table->string('name', 60);
                // Nomor ternormalisasi 628xx, unik: satu nomor satu akun.
                $table->string('whatsapp', 20)->unique();
                $table->string('password');
                $table->timestamp('last_login_at')->nullable();
                $table->timestamps();
            });
        }

        // Order yang dibuat saat login terhubung ke akun; order tamu
        // customer_id-nya kosong dan tetap dilacak pakai kode order.
        if (Schema::hasTable('video_ai_orders') && ! Schema::hasColumn('video_ai_orders', 'customer_id')) {
            Schema::table('video_ai_orders', function (Blueprint $table) {
                $table->foreignId('customer_id')->nullable()->after('id')
                    ->constrained('video_ai_customers')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('video_ai_orders') && Schema::hasColumn('video_ai_orders', 'customer_id')) {
            Schema::table('video_ai_orders', function (Blueprint $table) {
                $table->dropConstrainedForeignId('customer_id');
            });
        }
        Schema::dropIfExists('video_ai_customers');
    }
};
