<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel BARU khusus modul jasa video AI. Tidak mengubah tabel yang sudah ada.
// Database menyimpan data order + prompt + status; file foto referensi dan
// video hasil disimpan di storage, database hanya menyimpan path-nya.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_ai_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // kode order pelanggan, mis. VID-ABC123
            $table->string('customer_name', 60);
            $table->string('whatsapp', 16)->nullable(); // opsional, hanya kontak bila kendala
            $table->string('template_id', 40);
            $table->string('package_id', 20)->nullable(); // coba|standar|hemat|ekspres|geser
            $table->text('prompt');
            $table->json('photos')->nullable(); // maks 9 foto referensi: [{label, path}]
            $table->string('result_video_path')->nullable();
            $table->unsignedInteger('price_idr');
            $table->unsignedSmallInteger('duration_sec');
            $table->enum('mode', ['realtime', 'batch']);
            $table->enum('status', ['menunggu_bayar', 'antre', 'proses', 'selesai', 'gagal'])
                ->default('menunggu_bayar');
            $table->boolean('retry_used')->default(false); // garansi ulang 1x gratis
            // Sambung Episode (cerita bersambung)
            $table->string('series_code', 20)->nullable();
            $table->unsignedSmallInteger('episode')->default(1);
            $table->string('previous_code', 20)->nullable();
            $table->string('midtrans_order_id', 64)->nullable();
            $table->string('qris_url')->nullable();
            $table->string('sandai_job_id', 128)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_ai_orders');
    }
};
