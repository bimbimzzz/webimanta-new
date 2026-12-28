<?php

namespace App\Http\Controllers\VideoAi;

use App\Http\Controllers\Controller;
use App\Jobs\VideoAi\GenerateVideoAiJob;
use App\Models\VideoAiOrder;
use App\Services\VideoAi\SandAiMagiService;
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

        return view('video-ai.admin', [
            'locked' => false,
            'orders' => VideoAiOrder::latest()->limit(100)->get(),
            'sandAiConfigured' => app(SandAiMagiService::class)->configured(),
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

    /** Cek status job Sand.ai dan unduh hasil ke storage bila selesai. */
    public function refresh(Request $request, string $code, SandAiMagiService $sandAi)
    {
        abort_unless($this->guard($request), 403);
        $order = VideoAiOrder::where('code', $code)->firstOrFail();
        if ($order->sandai_job_id) {
            $result = $sandAi->checkStatus($order);
            if ($result['status'] === 'selesai' && $result['video_url']) {
                $order->update([
                    'result_video_path' => $sandAi->downloadResult($order, $result['video_url']),
                    'status' => 'selesai',
                    'finished_at' => now(),
                ]);
            } elseif ($result['status'] === 'gagal') {
                $order->update(['status' => 'gagal']);
            }
        }

        return redirect()->route('video-ai.admin');
    }
}
