<?php

namespace App\Jobs\VideoAi;

use App\Models\VideoAiOrder;
use App\Services\VideoAi\SandAiMagiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Jalan otomatis begitu pembayaran QRIS terkonfirmasi webhook Midtrans.
 * Pelanggan bayar -> generate langsung jalan, tanpa BosssBimo pencet apa pun.
 */
class GenerateVideoAiJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $orderId) {}

    public function handle(SandAiMagiService $sandAi): void
    {
        $order = VideoAiOrder::find($this->orderId);
        if (! $order || $order->status === 'selesai') {
            return;
        }

        try {
            $jobId = $sandAi->submit($order);
            $order->update([
                'sandai_job_id' => $jobId,
                'status' => $order->mode === 'batch' ? 'antre' : 'proses',
            ]);
        } catch (\Throwable $e) {
            $order->update(['status' => 'gagal']);
            report($e);
        }
    }
}
