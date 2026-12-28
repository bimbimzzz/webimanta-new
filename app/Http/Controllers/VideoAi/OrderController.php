<?php

namespace App\Http\Controllers\VideoAi;

use App\Http\Controllers\Controller;
use App\Jobs\VideoAi\GenerateVideoAiJob;
use App\Models\VideoAiOrder;
use App\Services\VideoAi\MidtransQrisService;
use App\Services\VideoAi\PromptModerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function landing()
    {
        return view('video-ai.landing', [
            'packages' => config('video-ai.packages'),
            'templates' => config('video-ai.templates'),
            'photoSlots' => config('video-ai.photo_slots'),
            'slider' => config('video-ai.slider'),
        ]);
    }

    public function store(Request $request, PromptModerationService $moderation, MidtransQrisService $midtrans)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:16'],
            'template_id' => ['required', 'string'],
            'prompt' => ['nullable', 'string', 'max:2000'],
            'package_id' => ['nullable', 'string'],
            'duration_sec' => ['nullable', 'integer', 'min:5', 'max:30'],
            'mode' => ['nullable', 'in:realtime,batch'],
            'previous_code' => ['nullable', 'string', 'max:20'],
            'photos' => ['nullable', 'array', 'max:9'],
            'photos.*' => ['image', 'max:10240'],
            // Audio referensi pelanggan sendiri: MP3/WAV maks 10 MB.
            'audio' => ['nullable', 'file', 'mimes:mp3,wav',
                'mimetypes:audio/mpeg,audio/wav,audio/x-wav,audio/wave',
                'max:'.config('video-ai.audio.max_kb', 10240)],
            // Wajib konfirmasi hak cipta bila mengunggah audio.
            'audio_rights' => ['required_with:audio', 'accepted'],
        ]);

        $templates = config('video-ai.templates');
        abort_unless(isset($templates[$data['template_id']]), 422, 'Template tidak dikenal.');

        $prompt = trim(($templates[$data['template_id']]['prompt'] ?? '').' '.($data['prompt'] ?? ''));
        if ($prompt === '') {
            return back()->withErrors(['prompt' => 'Tulis prompt ceritamu dulu.'])->withInput();
        }
        // Moderasi sebelum pembayaran: prompt terlarang ditolak, saldo tidak terbuang.
        if ($moderation->check($prompt)) {
            return back()->withErrors(['prompt' => 'Prompt mengandung kata yang dilarang. Ubah ceritamu ya.'])->withInput();
        }

        // Harga ditentukan server, bukan dari browser.
        $packages = config('video-ai.packages');
        if (! empty($data['package_id']) && isset($packages[$data['package_id']])) {
            $package = $packages[$data['package_id']];
            [$duration, $mode, $price] = [$package['duration_sec'], $package['mode'], $package['price_idr']];
            $packageId = $data['package_id'];
        } else {
            $duration = $data['duration_sec'] ?? 30;
            $mode = $data['mode'] ?? 'batch';
            $price = VideoAiOrder::priceForSlider($duration, $mode);
            $packageId = 'geser';
        }

        $code = 'VID-'.strtoupper(Str::random(6));

        // Sambung Episode: warisi foto episode sebelumnya supaya wajah konsisten.
        $previous = ! empty($data['previous_code'])
            ? VideoAiOrder::where('code', $data['previous_code'])->first()
            : null;

        $photos = [];
        $slots = config('video-ai.photo_slots');
        foreach ($request->file('photos', []) as $i => $file) {
            $path = $file->storeAs('video-ai/photos/'.$code, ($i + 1).'.'.$file->getClientOriginalExtension());
            $photos[] = ['label' => $slots[$i] ?? 'Foto '.($i + 1), 'path' => $path];
        }
        if ($photos === [] && $previous) {
            $photos = $previous->photos ?? [];
        }

        // Simpan audio referensi di storage; database hanya menyimpan
        // path + metadata. Nama file dibuat server, bukan nama pelanggan.
        $audioPath = $audioName = $audioMime = null;
        $audioSizeKb = null;
        if ($request->hasFile('audio')) {
            $audio = $request->file('audio');
            $audioMime = $audio->getMimeType();
            $ext = $audioMime === 'audio/mpeg' ? 'mp3' : 'wav';
            $audioPath = $audio->storeAs('video-ai/audio/'.$code, 'referensi.'.$ext);
            $audioName = $audio->getClientOriginalName();
            $audioSizeKb = (int) ceil($audio->getSize() / 1024);
        }

        $order = VideoAiOrder::create([
            'code' => $code,
            'customer_name' => $data['customer_name'],
            'whatsapp' => $data['whatsapp'] ?? null,
            'template_id' => $data['template_id'],
            'package_id' => $packageId,
            'prompt' => $prompt,
            'photos' => $photos,
            'audio_path' => $audioPath,
            'audio_original_name' => $audioName,
            'audio_mime' => $audioMime,
            'audio_size_kb' => $audioSizeKb,
            'audio_rights_confirmed' => (bool) $audioPath,
            'price_idr' => $price,
            'duration_sec' => $duration,
            'mode' => $mode,
            'status' => 'menunggu_bayar',
            'series_code' => $previous?->series_code ?? ($previous ? $previous->code : $code),
            'episode' => $previous ? $previous->episode + 1 : 1,
            'previous_code' => $previous?->code,
        ]);

        // Terbitkan QRIS Midtrans. Bayar dulu, baru generate jalan (webhook).
        if ($midtrans->configured()) {
            try {
                $order->update([
                    'midtrans_order_id' => $order->code,
                    'qris_url' => $midtrans->chargeQris($order),
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('video-ai.track', $order->code);
    }

    /** Lacak & download: hasil TIDAK dikirim lewat WhatsApp, download dari web. */
    public function track(string $code)
    {
        $order = VideoAiOrder::where('code', $code)->firstOrFail();

        return view('video-ai.track', ['order' => $order]);
    }

    public function download(string $code)
    {
        $order = VideoAiOrder::where('code', $code)->firstOrFail();
        abort_unless($order->status === 'selesai' && $order->result_video_path
            && Storage::exists($order->result_video_path), 404, 'Video belum selesai.');

        return Storage::download($order->result_video_path, $order->code.'.mp4');
    }

    /** Garansi generate ulang 1x gratis per order. */
    public function retry(string $code)
    {
        $order = VideoAiOrder::where('code', $code)->firstOrFail();
        if ($order->paid_at && ! $order->retry_used && in_array($order->status, ['selesai', 'gagal'])) {
            $order->update(['retry_used' => true, 'status' => 'antre', 'result_video_path' => null]);
            GenerateVideoAiJob::dispatch($order->id);
        }

        return redirect()->route('video-ai.track', $order->code);
    }
}
