<?php

namespace App\Services\VideoAi;

use App\Models\VideoAiOrder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Generate video HappyWan (Alibaba) lewat fal.ai, model premium.
 * Tarif: 480p $0,05/detik, 720p $0,10/detik, 1080p $0,20/detik, maks 45 detik.
 * API key hanya dari environment variable FAL_API_KEY (header Authorization: Key).
 * Antrean fal.ai: submit ke queue.fal.run, simpan request_id, poll status.
 *
 * Catatan: sesuaikan nama field payload dengan dokumentasi resmi fal.ai
 * (https://fal.ai/models/alibaba/happy-wan) sebelum produksi bila berubah.
 */
class FalHappyWanService
{
    public function configured(): bool
    {
        return ! empty(config('video-ai.fal.api_key'));
    }

    private function client()
    {
        if (! $this->configured()) {
            throw new RuntimeException('FAL_API_KEY belum diisi di .env server.');
        }

        return Http::withHeaders(['Authorization' => 'Key '.config('video-ai.fal.api_key')])
            ->baseUrl(config('video-ai.fal.base_url'))
            ->acceptJson()
            ->timeout(120);
    }

    private function dataUri(string $path, ?string $mime = null): string
    {
        $mime = $mime ?: (Storage::mimeType($path) ?: 'application/octet-stream');

        return 'data:'.$mime.';base64,'.base64_encode(Storage::get($path));
    }

    /** Kirim generate; prompt sudah memuat pemetaan Gambar N -> karakter. */
    public function submit(VideoAiOrder $order): string
    {
        $images = [];
        foreach (array_slice($order->photos ?? [], 0, 9) as $photo) {
            if (! empty($photo['path']) && Storage::exists($photo['path'])) {
                $images[] = $this->dataUri($photo['path']);
            }
        }
        $hasAudio = ! empty($order->audio_path) && Storage::exists($order->audio_path);

        $body = [
            'prompt' => $order->prompt,
            'duration' => (int) $order->duration_sec,
            'resolution' => $order->resolution ?? '720p',
            // Rasio pilihan pelanggan: 16:9, 9:16, 1:1, atau 4:3.
            'aspect_ratio' => $order->aspect_ratio ?? '9:16',
        ];
        if ($images !== []) {
            $body['image_urls'] = $images;
        }
        if ($hasAudio) {
            $body['audio_url'] = $this->dataUri($order->audio_path, $order->audio_mime);
        }

        $endpoint = ($images !== [] || $hasAudio)
            ? config('video-ai.fal.model_reference')
            : config('video-ai.fal.model_text');

        $response = $this->client()->post('/'.$endpoint, $body);
        if (! $response->successful()) {
            throw new RuntimeException('fal.ai menolak generate HappyWan: '.$response->body());
        }

        return (string) ($response->json('request_id') ?? '');
    }

    /** Cek status antrean fal.ai. */
    public function checkStatus(VideoAiOrder $order): array
    {
        $endpoint = config('video-ai.fal.model_reference');
        $response = $this->client()->get('/'.$endpoint.'/requests/'.$order->provider_job_id.'/status');
        if (! $response->successful()) {
            // Coba endpoint text-to-video bila reference tidak ditemukan.
            $endpoint = config('video-ai.fal.model_text');
            $response = $this->client()->get('/'.$endpoint.'/requests/'.$order->provider_job_id.'/status');
        }
        if (! $response->successful()) {
            return ['status' => 'proses', 'video_url' => null];
        }
        $status = strtoupper((string) $response->json('status'));
        if (in_array($status, ['FAILED', 'ERROR'], true)) {
            return ['status' => 'gagal', 'video_url' => null];
        }
        if ($status !== 'COMPLETED') {
            return ['status' => 'proses', 'video_url' => null];
        }
        $result = $this->client()->get('/'.$endpoint.'/requests/'.$order->provider_job_id);
        $url = $result->json('video.url') ?? $result->json('output.video.url');
        if (! $url && preg_match('#https://[^\s"\']+\.mp4[^\s"\']*#', $result->body(), $m)) {
            $url = $m[0];
        }

        return $url
            ? ['status' => 'selesai', 'video_url' => $url]
            : ['status' => 'proses', 'video_url' => null];
    }

    public function downloadResult(VideoAiOrder $order, string $videoUrl): string
    {
        $path = 'video-ai/results/'.$order->code.'.mp4';
        Storage::put($path, Http::timeout(300)->get($videoUrl)->body());

        return $path;
    }
}
