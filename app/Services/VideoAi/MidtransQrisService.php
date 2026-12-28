<?php

namespace App\Services\VideoAi;

use App\Models\VideoAiOrder;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Pembayaran Midtrans Core API (akun BosssBimo yang sudah aktif):
 * QRIS, Virtual Account bank (BCA/BNI/BRI/Mandiri/Permata), dan
 * e-wallet (GoPay/ShopeePay). Nama class dipertahankan dari versi
 * QRIS saja supaya pemanggil lama tidak berubah.
 * Server key hanya dari environment variable, tidak pernah di kode.
 */
class MidtransQrisService
{
    public function configured(): bool
    {
        return ! empty(config('video-ai.midtrans.server_key'));
    }

    private function baseUrl(): string
    {
        return config('video-ai.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    /**
     * Buat tagihan sesuai metode pilihan pelanggan.
     * Mengembalikan kolom order yang perlu disimpan:
     * qris_url / va_number / bill_key+biller_code / payment_action_url
     * (deeplink e-wallet) + payment_expires_at.
     */
    public function charge(VideoAiOrder $order, string $method): array
    {
        if (! $this->configured()) {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum diisi di .env server.');
        }

        $methods = config('video-ai.payment_methods', []);
        $meta = $methods[$method] ?? $methods['qris'];
        $expiryMinutes = (int) ($meta['expiry_minutes'] ?? 30);
        $trackUrl = route('video-ai.track', $order->code);

        $payload = [
            'transaction_details' => [
                'order_id' => $order->code,
                'gross_amount' => $order->price_idr,
            ],
            'customer_details' => array_filter([
                'first_name' => $order->customer_name,
                'phone' => $order->whatsapp,
            ]),
            // Batas bayar: QRIS/e-wallet 30 menit, VA 24 jam.
            // Hitung mundur di halaman bayar memakai payment_expires_at.
            'custom_expiry' => [
                'expiry_duration' => $expiryMinutes,
                'unit' => 'minute',
            ],
            'item_details' => [[
                'id' => $order->package_id ?? 'geser',
                'price' => $order->price_idr,
                'quantity' => 1,
                'name' => "Video AI {$order->duration_sec} detik",
            ]],
        ];

        switch ($method) {
            case 'va_bca':
            case 'va_bni':
            case 'va_bri':
            case 'va_permata':
                $payload['payment_type'] = 'bank_transfer';
                $payload['bank_transfer'] = ['bank' => $meta['bank']];
                break;
            case 'va_mandiri':
                // Mandiri memakai Bill Payment (echannel), bukan VA biasa:
                // pelanggan membayar dengan biller code + bill key.
                $payload['payment_type'] = 'echannel';
                $payload['echannel'] = [
                    'bill_info1' => 'Video AI Webimanta',
                    'bill_info2' => $order->code,
                ];
                break;
            case 'gopay':
                $payload['payment_type'] = 'gopay';
                $payload['gopay'] = [
                    'enable_callback' => true,
                    'callback_url' => $trackUrl,
                ];
                break;
            case 'shopeepay':
                $payload['payment_type'] = 'shopeepay';
                $payload['shopeepay'] = ['callback_url' => $trackUrl];
                break;
            default: // qris
                $payload['payment_type'] = 'qris';
                break;
        }

        $response = Http::withBasicAuth(config('video-ai.midtrans.server_key'), '')
            ->acceptJson()
            ->post($this->baseUrl().'/v2/charge', $payload);

        $body = $response->json() ?? [];
        $statusCode = (string) ($body['status_code'] ?? '');
        if (! $response->successful() || ! in_array($statusCode, ['200', '201'], true)) {
            throw new RuntimeException('Midtrans menolak tagihan '.$meta['label'].': '
                .($body['status_message'] ?? $response->body()));
        }

        $fields = [
            'payment_method' => $method,
            'payment_bank' => $meta['bank'] ?? null,
            'payment_expires_at' => now()->addMinutes($expiryMinutes),
            'qris_url' => null,
            'va_number' => null,
            'bill_key' => null,
            'biller_code' => null,
            'payment_action_url' => null,
        ];

        // Nomor VA: va_numbers[0] untuk BCA/BNI/BRI, permata_va_number
        // untuk Permata, bill_key + biller_code untuk Mandiri.
        $fields['va_number'] = $body['va_numbers'][0]['va_number']
            ?? $body['permata_va_number']
            ?? null;
        $fields['bill_key'] = $body['bill_key'] ?? null;
        $fields['biller_code'] = $body['biller_code'] ?? null;

        foreach ($body['actions'] ?? [] as $action) {
            $name = $action['name'] ?? '';
            if ($name === 'generate-qr-code') {
                $fields['qris_url'] = $action['url'] ?? null;
            }
            if (in_array($name, ['deeplink-redirect', 'redirect'], true)) {
                $fields['payment_action_url'] = $action['url'] ?? null;
            }
        }

        $terbit = $fields['qris_url'] || $fields['va_number']
            || $fields['bill_key'] || $fields['payment_action_url'];
        if (! $terbit) {
            throw new RuntimeException('Midtrans tidak mengembalikan instruksi bayar '.$meta['label'].'.');
        }

        return $fields;
    }

    /** Kompatibilitas lama: buat tagihan QRIS, kembalikan URL gambar QR. */
    public function chargeQris(VideoAiOrder $order): string
    {
        return $this->charge($order, 'qris')['qris_url'];
    }

    /**
     * Tanyakan status transaksi langsung ke Midtrans (GET /v2/{order_id}/status).
     * Dipakai polling halaman lacak supaya status tetap berubah walau
     * webhook tidak sampai (mis. tunnel ngrok mati saat tes lokal).
     * Mengembalikan transaction_status Midtrans, atau null bila gagal.
     */
    public function transactionStatus(string $orderCode): ?string
    {
        if (! $this->configured()) {
            return null;
        }

        try {
            $response = Http::withBasicAuth(config('video-ai.midtrans.server_key'), '')
                ->timeout(10)
                ->get($this->baseUrl().'/v2/'.urlencode($orderCode).'/status');
        } catch (\Throwable $e) {
            report($e);

            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        return $response->json('transaction_status');
    }

    /** Verifikasi signature webhook Midtrans sebelum percaya notifikasi apa pun. */
    public function verifySignature(array $payload): bool
    {
        $expected = hash('sha512',
            ($payload['order_id'] ?? '').
            ($payload['status_code'] ?? '').
            ($payload['gross_amount'] ?? '').
            config('video-ai.midtrans.server_key')
        );

        return hash_equals($expected, $payload['signature_key'] ?? '');
    }
}
