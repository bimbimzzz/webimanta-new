<?php

namespace App\Services\VideoAi;

use App\Models\VideoAiOrder;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * QRIS Midtrans (akun BosssBimo yang sudah aktif).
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

    /** Buat tagihan QRIS, kembalikan URL gambar QR untuk ditampilkan ke pelanggan. */
    public function chargeQris(VideoAiOrder $order): string
    {
        if (! $this->configured()) {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum diisi di .env server.');
        }

        $response = Http::withBasicAuth(config('video-ai.midtrans.server_key'), '')
            ->acceptJson()
            ->post($this->baseUrl().'/v2/charge', [
                'payment_type' => 'qris',
                'transaction_details' => [
                    'order_id' => $order->code,
                    'gross_amount' => $order->price_idr,
                ],
                'customer_details' => ['first_name' => $order->customer_name],
                // Batas bayar 30 menit; hitung mundur di halaman lacak
                // dihitung dari created_at order + 30 menit.
                'custom_expiry' => [
                    'expiry_duration' => 30,
                    'unit' => 'minute',
                ],
                'item_details' => [[
                    'id' => $order->package_id ?? 'geser',
                    'price' => $order->price_idr,
                    'quantity' => 1,
                    'name' => "Video AI {$order->duration_sec} detik",
                ]],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Midtrans menolak tagihan: '.$response->body());
        }

        foreach ($response->json('actions', []) as $action) {
            if (($action['name'] ?? '') === 'generate-qr-code') {
                return $action['url'];
            }
        }

        throw new RuntimeException('Midtrans tidak mengembalikan QR code.');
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
