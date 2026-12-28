<?php

namespace App\Services\VideoAi;

use App\Models\VideoAiOrder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Notifikasi WhatsApp ke pelanggan Video AI (sudah bayar & video selesai).
 *
 * Pengiriman OTOMATIS butuh layanan WhatsApp API yang terhubung/berbayar
 * (mis. Fonnte atau Wablas) yang dikonfigurasi lewat .env:
 *   WHATSAPP_API_URL, WHATSAPP_API_TOKEN, WHATSAPP_DRIVER=fonnte|wablas|generic
 * Bila belum dikonfigurasi, notifikasi hanya dicatat di log dan admin
 * memakai tombol "Kirim WA manual" (wa.me) di halaman admin.
 * Video TIDAK dikirim lewat WhatsApp; pesan hanya berisi kode order,
 * status, dan tautan lacak/download di web.
 */
class WhatsAppNotificationService
{
    /** Normalisasi nomor Indonesia: 08xx / +62 8xx / 8xx -> 628xx. */
    public static function normalize(?string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return preg_match('/^628\d{7,11}$/', $digits) ? $digits : null;
    }

    public function configured(): bool
    {
        return filled(config('video-ai.whatsapp.api_url'))
            && filled(config('video-ai.whatsapp.api_token'));
    }

    public function messageFor(VideoAiOrder $order, string $event): string
    {
        $brand = config('video-ai.brand', 'VideoGerak AI');
        $trackUrl = route('video-ai.track', $order->code);

        if ($event === 'selesai') {
            return "Halo {$order->customer_name}, videomu sudah jadi! 🎬\n"
                ."Kode order: {$order->code}\n"
                ."Status: selesai\n"
                ."Download videonya di sini: {$trackUrl}\n"
                ."Terima kasih sudah order di {$brand}.";
        }

        return "Halo {$order->customer_name}, pembayaran Video AI kamu sudah diterima ✅\n"
            ."Kode order: {$order->code}\n"
            .'Total: Rp'.number_format($order->price_idr, 0, ',', '.')."\n"
            ."Status: antre, video sedang dibuat. Kami kabari lagi kalau sudah jadi.\n"
            ."Lacak ordermu di sini: {$trackUrl}";
    }

    /** Tautan wa.me untuk kirim manual dari admin (pesan sudah terisi). */
    public function manualLink(VideoAiOrder $order, string $event): ?string
    {
        $number = self::normalize($order->whatsapp);
        if (! $number) {
            return null;
        }

        return 'https://wa.me/'.$number.'?text='.urlencode($this->messageFor($order, $event));
    }

    public function sendPaid(VideoAiOrder $order): bool
    {
        return $this->send($order, 'lunas', 'wa_paid_notified_at');
    }

    public function sendFinished(VideoAiOrder $order): bool
    {
        return $this->send($order, 'selesai', 'wa_finished_notified_at');
    }

    private function send(VideoAiOrder $order, string $event, string $sentColumn): bool
    {
        $number = self::normalize($order->whatsapp);
        if (! $number) {
            return false; // pelanggan tidak mengisi nomor WA
        }
        if ($order->{$sentColumn}) {
            return false; // sudah pernah terkirim, jangan dobel
        }

        $message = $this->messageFor($order, $event);

        if (! $this->configured()) {
            // Belum ada layanan WA API: catat di log, admin kirim manual
            // lewat tombol wa.me di halaman admin.
            Log::info('[VideoAI WA] Notifikasi belum terkirim otomatis (WHATSAPP_API_URL/WHATSAPP_API_TOKEN belum diisi). Kirim manual dari admin.', [
                'code' => $order->code, 'event' => $event, 'whatsapp' => $number, 'message' => $message,
            ]);

            return false;
        }

        try {
            $driver = config('video-ai.whatsapp.driver', 'fonnte');
            $request = Http::timeout(15)->acceptJson()
                ->withHeaders(['Authorization' => config('video-ai.whatsapp.api_token')]);
            $url = config('video-ai.whatsapp.api_url');

            $response = match ($driver) {
                // Fonnte: POST form target+message, header Authorization: token
                'fonnte' => $request->asForm()->post($url, ['target' => $number, 'message' => $message]),
                // Wablas: POST JSON phone+message, header Authorization: token
                'wablas' => $request->post($url, ['phone' => $number, 'message' => $message]),
                // Generik: JSON lengkap + Bearer, untuk gateway WA lain.
                default => Http::timeout(15)->acceptJson()
                    ->withToken(config('video-ai.whatsapp.api_token'))
                    ->post($url, ['to' => $number, 'phone' => $number, 'target' => $number, 'message' => $message]),
            };

            if ($response->successful()) {
                $order->update([$sentColumn => now()]);
                Log::info('[VideoAI WA] Notifikasi terkirim.', ['code' => $order->code, 'event' => $event]);

                return true;
            }

            Log::warning('[VideoAI WA] Gateway WA menolak notifikasi.', [
                'code' => $order->code, 'event' => $event,
                'status' => $response->status(), 'body' => mb_substr($response->body(), 0, 300),
            ]);
        } catch (\Throwable $e) {
            // Notifikasi gagal tidak boleh menggagalkan webhook/order.
            Log::warning('[VideoAI WA] Gagal mengirim notifikasi: '.$e->getMessage(), [
                'code' => $order->code, 'event' => $event,
            ]);
        }

        return false;
    }
}
