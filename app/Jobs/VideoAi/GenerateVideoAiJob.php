<?php

namespace App\Jobs\VideoAi;

use App\Models\VideoAiOrder;
use App\Services\VideoAi\FalHappyWanService;
use App\Services\VideoAi\SandAiMagiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Jalan otomatis begitu pembayaran QRIS terkonfirmasi webhook Midtrans.
 * Model mengikuti pilihan pelanggan: MAGI-2 (Sand.ai) atau HappyWan (fal.ai).
 */
class GenerateVideoAiJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $orderId) {}

    public function handle(SandAiMagiService $sandAi, FalHappyWanService $fal): void
    {
        $order = VideoAiOrder::find($this->orderId);
        if (! $order || $order->status === 'selesai') {
            return;
        }

        try {
            if (($order->model ?? 'magi-2') === 'happywan') {
                $jobId = $fal->submit($order);
                $order->update(['provider_job_id' => $jobId, 'status' => 'proses']);
            } else {
                $jobId = $sandAi->submit($order);
                $order->update([
                    'sandai_job_id' => $jobId,
                    'provider_job_id' => $jobId,
                    'status' => $order->mode === 'batch' ? 'antre' : 'proses',
                ]);
            }
        } catch (\Throwable $e) {
            $order->update(['status' => 'gagal']);
            report($e);
        }
    }
}
