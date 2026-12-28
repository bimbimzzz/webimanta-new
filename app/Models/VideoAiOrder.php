<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoAiOrder extends Model
{
    protected $table = 'video_ai_orders';

    protected $guarded = [];

    protected $casts = [
        'photos' => 'array',
        'character_map' => 'array',
        'retry_used' => 'boolean',
        'audio_rights_confirmed' => 'boolean',
        'paid_at' => 'datetime',
        'finished_at' => 'datetime',
        'wa_paid_notified_at' => 'datetime',
        'wa_finished_notified_at' => 'datetime',
        'payment_expires_at' => 'datetime',
    ];

    /** Akun pelanggan pemilik order (kosong untuk order tamu). */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(VideoAiCustomer::class, 'customer_id');
    }

    public function statusLabel(): string
    {
        return [
            'menunggu_bayar' => 'Menunggu Bayar',
            'antre' => 'Antre Dibuat',
            'proses' => 'Sedang Dibuat',
            'selesai' => 'Video Jadi',
            'gagal' => 'Gagal',
        ][$this->status] ?? str_replace('_', ' ', (string) $this->status);
    }

    public static function priceForSlider(int $durationSec, string $mode): int
    {
        $slider = config('video-ai.slider');
        $durationSec = max($slider['min_sec'], min($slider['max_sec'], $durationSec));
        $at30 = $slider['price_at_30'][$mode] ?? $slider['price_at_30']['batch'];

        return (int) (round(($at30 * $durationSec / 30) / 1000) * 1000);
    }

    /** Harga HappyWan: modal fal.ai + cadangan ulang 25% + untung target. */
    public static function priceForHappyWan(int $durationSec, string $resolution): int
    {
        $fal = config('video-ai.fal');
        $pricing = config('video-ai.pricing');
        $durationSec = max(5, min($fal['max_duration_sec'], $durationSec));
        $rate = $fal['rates_usd'][$resolution] ?? $fal['rates_usd']['720p'];
        $modal = $rate * $durationSec * $pricing['usd_idr'];
        $profit = $pricing['profit_per_30_idr'] * $durationSec / 30;
        $total = ($modal * (1 + $pricing['retry_reserve']) + $profit) / (1 - $pricing['qris_fee']);

        return (int) (ceil($total / 1000) * 1000);
    }

    /** Label metode pembayaran, mis. "VA BCA" / "QRIS" / "GoPay". */
    public function paymentMethodLabel(): string
    {
        $method = $this->payment_method ?? config('video-ai.default_payment_method', 'qris');

        return config('video-ai.payment_methods')[$method]['label'] ?? strtoupper((string) $method);
    }

    public function isVirtualAccount(): bool
    {
        return str_starts_with((string) ($this->payment_method ?? ''), 'va_');
    }

    public function modelLabel(): string
    {
        return ($this->model ?? 'magi-2') === 'happywan'
            ? 'HappyWan '.($this->resolution ?? '720p')
            : 'MAGI-2 1080p';
    }

    /** Label rasio, mis. "9:16 · TikTok / Reels". */
    public function aspectRatioLabel(): string
    {
        $ratio = $this->aspect_ratio ?? config('video-ai.default_aspect_ratio', '9:16');
        $label = config('video-ai.aspect_ratios')[$ratio] ?? null;

        return $label ? $ratio.' · '.$label : $ratio;
    }
}
