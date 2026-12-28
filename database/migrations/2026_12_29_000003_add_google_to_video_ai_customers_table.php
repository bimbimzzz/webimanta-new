<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('video_ai_customers')) {
            return;
        }

        // Akun Google pelanggan: google_id (sub Google, unik) + email
        // terverifikasi (unik). Pelanggan lama dengan email sama
        // dihubungkan ke akun Google-nya saat pertama kali login Google.
        Schema::table('video_ai_customers', function (Blueprint $table) {
            if (! Schema::hasColumn('video_ai_customers', 'google_id')) {
                $table->string('google_id')->nullable()->unique()->after('whatsapp');
            }
            if (! Schema::hasColumn('video_ai_customers', 'email')) {
                $table->string('email')->nullable()->unique()->after('google_id');
            }
        });

        // Akun yang dibuat lewat Google tidak wajib nomor WhatsApp dan
        // kata sandi, jadi dua kolom itu boleh kosong mulai sekarang.
        Schema::table('video_ai_customers', function (Blueprint $table) {
            $table->string('whatsapp', 20)->nullable()->change();
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('video_ai_customers')) {
            return;
        }

        // whatsapp/password sengaja tetap nullable saat rollback: akun
        // Google yang sudah terbuat tidak punya nilai untuk dua kolom
        // itu, memaksanya NOT NULL akan menggagalkan rollback.
        Schema::table('video_ai_customers', function (Blueprint $table) {
            if (Schema::hasColumn('video_ai_customers', 'email')) {
                $table->dropUnique(['email']);
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('video_ai_customers', 'google_id')) {
                $table->dropUnique(['google_id']);
                $table->dropColumn('google_id');
            }
        });
    }
};
