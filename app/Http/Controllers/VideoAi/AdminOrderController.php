<?php

namespace App\Http\Controllers\VideoAi;

use App\Http\Controllers\Controller;
use App\Jobs\VideoAi\GenerateVideoAiJob;
use App\Models\VideoAiOrder;
use App\Services\VideoAi\FalHappyWanService;
use App\Services\VideoAi\MidtransQrisService;
use App\Services\VideoAi\SandAiMagiService;
use App\Services\VideoAi\WhatsAppNotificationService;
use Illuminate\Http\Request;

/**
 * Admin khusus pemilik. Dilindungi token dari .env (VIDEO_AI_ADMIN_TOKEN),
 * karena website yang ada belum punya login admin dan tidak boleh dirombak.
 */
class AdminOrderController extends Controller
{
    private function guard(Request $request): bool
    {
        $token = config('video-ai.admin_token');

        return $token && hash_equals($token, (string) $request->session()->get('video_ai_admin'));
    }

    public function index(Request $request)
    {
        if (! $this->guard($request)) {
            return view('video-ai.admin', ['orders' => null, 'locked' => true]);
        }

        $whatsapp = app(WhatsAppNotificationService::class);
        $orders = VideoAiOrder::latest()->limit(100)->get();
        foreach ($orders as $order) {
            // Tombol kirim WA manual (wa.me, pesan terisi) sebagai cadangan
            // bila WA API belum terhubung.
            $event = $order->status === 'selesai' ? 'selesai' : ($order->paid_at ? 'lunas' : null);
            $order->wa_manual_url = $event ? $whatsapp->manualLink($order, $event) : null;
            $order->wa_manual_label = $event === 'selesai' ? 'Kirim WA video jadi' : 'Kirim WA sudah bayar';
        }

        return view('video-ai.admin', [
            'locked' => false,
            'orders' => $orders,
            'whatsappConfigured' => $whatsapp->configured(),
            'sandAiConfigured' => app(SandAiMagiService::class)->configured(),
            'falConfigured' => app(FalHappyWanService::class)->configured(),
            'midtransConfigured' => app(MidtransQrisService::class)->configured(),
            'midtransProduction' => (bool) config('video-ai.midtrans.is_production'),
            'paymentTestMode' => (bool) config('video-ai.midtrans.payment_test_mode')
                && ! config('video-ai.midtrans.is_production'),
        ]);
    }

    public function login(Request $request)
    {
        $token = config('video-ai.admin_token');
        if ($token && hash_equals($token, (string) $request->input('token'))) {
            $request->session()->put('video_ai_admin', $token);
        }

        return redirect()->route('video-ai.admin');
    }

    /** Tombol ulang generate dari admin. */
    public function regenerate(Request $request, string $code)
    {
        abort_unless($this->guard($request), 403);
        $order = VideoAiOrder::where('code', $code)->firstOrFail();
        $order->update(['status' => 'antre']);
        GenerateVideoAiJob::dispatch($order->id);

        return redirect()->route('video-ai.admin');
    }

    /** Cek status job provider (Sand.ai/fal.ai) dan unduh hasil bila selesai. */
    public function refresh(Request $request, string $code, SandAiMagiService $sandAi, FalHappyWanService $fal, WhatsAppNotificationService $whatsapp)
    {
        abort_unless($this->guard($request), 403);
        $order = VideoAiOrder::where('code', $code)->firstOrFail();
        $isHappyWan = ($order->model ?? 'magi-2') === 'happywan';
        if ($isHappyWan ? $order->provider_job_id : $order->sandai_job_id) {
            $service = $isHappyWan ? $fal : $sandAi;
            $result = $service->checkStatus($order);
            if ($result['status'] === 'selesai' && $result['video_url']) {
                $order->update([
                    'result_video_path' => $service->downloadResult($order, $result['video_url']),
                    'status' => 'selesai',
                    'finished_at' => now(),
                ]);
                // Kabari pelanggan videonya jadi + tautan download.
                $whatsapp->sendFinished($order);
            } elseif ($result['status'] === 'gagal') {
                $order->update(['status' => 'gagal']);
            }
        }

        return redirect()->route('video-ai.admin');
    }
}
