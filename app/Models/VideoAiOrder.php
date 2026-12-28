<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoAiOrder extends Model
{
    protected $table = 'video_ai_orders';

    protected $guarded = [];

    protected $casts = [
        'photos' => 'array',
        'retry_used' => 'boolean',
        'audio_rights_confirmed' => 'boolean',
        'paid_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public static function priceForSlider(int $durationSec, string $mode): int
    {
        $slider = config('video-ai.slider');
        $durationSec = max($slider['min_sec'], min($slider['max_sec'], $durationSec));
        $at30 = $slider['price_at_30'][$mode] ?? $slider['price_at_30']['batch'];

        return (int) (round(($at30 * $durationSec / 30) / 1000) * 1000);
    }
}
