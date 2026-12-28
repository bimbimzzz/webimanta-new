<?php

namespace App\Http\Controllers\VideoAi;

use App\Http\Controllers\Controller;
use App\Jobs\VideoAi\GenerateVideoAiJob;
use App\Models\VideoAiOrder;
use App\Services\VideoAi\MidtransQrisService;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    /** Notifikasi Midtrans: verifikasi signature, lalu generate jalan otomatis. */
    public function __invoke(Request $request, MidtransQrisService $midtrans)
    {
        $payload = $request->all();
        if (! $midtrans->verifySignature($payload)) {
            return response()->json(['message' => 'signature tidak valid'], 403);
        }

        $order = VideoAiOrder::where('code', $payload['order_id'] ?? '')->first();
        if (! $order) {
            return response()->json(['message' => 'order tidak ditemukan'], 404);
        }

        $status = $payload['transaction_status'] ?? '';
        if (in_array($status, ['settlement', 'capture']) && ! $order->paid_at) {
            $order->update(['paid_at' => now(), 'status' => 'antre']);
            GenerateVideoAiJob::dispatch($order->id);
        } elseif (in_array($status, ['expire', 'cancel', 'deny'])) {
            $order->update(['status' => 'gagal']);
        }

        return response()->json(['message' => 'ok']);
    }
}
