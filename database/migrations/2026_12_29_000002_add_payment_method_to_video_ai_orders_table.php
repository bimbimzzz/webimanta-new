<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pilihan pembayaran selain QRIS: Virtual Account bank
// (BCA/BNI/BRI/Mandiri/Permata) + e-wallet GoPay/ShopeePay.
// Order lama dianggap QRIS (default).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_ai_orders', function (Blueprint $table) {
            $table->string('payment_method')->default('qris')->after('qris_url');
            $table->string('payment_bank')->nullable()->after('payment_method');
            $table->string('va_number')->nullable()->after('payment_bank');
            // Mandiri Bill Payment: pelanggan bayar pakai dua kode ini.
            $table->string('bill_key')->nullable()->after('va_number');
            $table->string('biller_code')->nullable()->after('bill_key');
            // Deeplink e-wallet (GoPay/ShopeePay) untuk dibuka di HP.
            $table->text('payment_action_url')->nullable()->after('biller_code');
            $table->timestamp('payment_expires_at')->nullable()->after('payment_action_url');
        });
    }

    public function down(): void
    {
        Schema::table('video_ai_orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method', 'payment_bank', 'va_number', 'bill_key',
                'biller_code', 'payment_action_url', 'payment_expires_at',
            ]);
        });
    }
};
