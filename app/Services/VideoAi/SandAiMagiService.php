<?php

namespace App\Services\VideoAi;

use App\Models\VideoAiOrder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Generate video MAGI-2 lewat Sand.ai API.
 * Real-time $0,08/detik (jadi dalam hitungan menit),
 * Batch $0,05/detik (antre di server Sand.ai, tanpa janji jam pasti).
 * API key hanya dari environment variable SAND_AI_API_KEY.
 *
 * Catatan: sesuaikan bentuk payload dengan dokumentasi resmi
 * https://platform.sand.ai/docs sebelum produksi bila skema berubah.
 */
class SandAiMagiService
{
    public function configured(): bool
    {
        return ! empty(config('video-ai.sand_ai.api_key'));
    }

    private function client()
    {
        if (! $this->configured()) {
            throw new RuntimeException('SAND_AI_API_KEY belum diisi di .env server.');
        }

        return Http::withToken(config('video-ai.sand_ai.api_key'))
            ->baseUrl(config('video-ai.sand_ai.base_url'))
            ->acceptJson()
            ->timeout(120);
    }

    /** Badan permintaan generate: prompt + maks 9 foto + audio referensi (base64). */
    private function generationBody(VideoAiOrder $order): array
    {
        $parts = [['type' => 'text', 'text' => $order->prompt]];
        foreach (array_slice($order->photos ?? [], 0, 9) as $photo) {
            if (! empty($photo['path']) && Storage::exists($photo['path'])) {
                $mime = Storage::mimeType($photo['path']) ?: 'image/jpeg';
                $parts[] = ['type' => 'image', 'image' => [
                    'url' => 'data:'.$mime.';base64,'.base64_encode(Storage::get($photo['path'])),
                ]];
            }
        }

        // Audio referensi pelanggan sendiri. Batch API menerima audio
        // base64 data URI di parts[].audio.url; jalur real-time memakai
        // skema parts yang sama (cocokkan lagi dgn docs resmi saat tes).
        if (! empty($order->audio_path) && Storage::exists($order->audio_path)) {
            $mime = $order->audio_mime ?: (Storage::mimeType($order->audio_path) ?: 'audio/mpeg');
            $parts[] = ['type' => 'audio', 'audio' => [
                'url' => 'data:'.$mime.';base64,'.base64_encode(Storage::get($order->audio_path)),
            ]];
        }

        return [
            'model' => config('video-ai.sand_ai.model'),
            'parts' => $parts,
            'duration' => $order->duration_sec,
            // MAGI-2 selalu 1080p; rasio mengikuti pilihan pelanggan
            // (16:9, 9:16, 1:1, 4:3). Cocokkan nama field aspect_ratio
            // dengan dokumentasi resmi Sand.ai saat tes pertama.
            'resolution' => '1080p',
            'aspect_ratio' => $order->aspect_ratio ?? '9:16',
        ];
    }

    /** Jalur real-time (Playground/API langsung). Kembalikan job id. */
    public function submitRealtime(VideoAiOrder $order): string
    {
        $response = $this->client()->post('/v2/generations', $this->generationBody($order));
        if (! $response->successful()) {
            throw new RuntimeException('Sand.ai menolak generate: '.$response->body());
        }

        return (string) ($response->json('id') ?? $response->json('generation_id') ?? '');
    }

    /** Jalur batch: unggah JSONL satu permintaan, antre di server Sand.ai. */
    public function submitBatch(VideoAiOrder $order): string
    {
        $line = json_encode([
            'custom_id' => $order->code,
            'body' => $this->generationBody($order),
        ], JSON_UNESCAPED_UNICODE);

        $response = $this->client()
            ->attach('file', $line."\n", 'batch-'.$order->code.'.jsonl')
            ->post('/v2/batches', ['completionWindow' => '72h']);

        if (! $response->successful()) {
            throw new RuntimeException('Sand.ai menolak batch: '.$response->body());
        }

        return (string) ($response->json('id') ?? $response->json('batch_id') ?? '');
    }

    public function submit(VideoAiOrder $order): string
    {
        return $order->mode === 'batch'
            ? $this->submitBatch($order)
            : $this->submitRealtime($order);
    }

    /**
     * Cek status job. Kembalikan ['status' => proses|selesai|gagal, 'video_url' => ?string].
     */
    public function checkStatus(VideoAiOrder $order): array
    {
        $path = $order->mode === 'batch'
            ? '/v2/batches/'.$order->sandai_job_id.'/result'
            : '/v2/generations/'.$order->sandai_job_id;

        $response = $this->client()->get($path);
        if (! $response->successful()) {
            return ['status' => 'proses', 'video_url' => null];
        }

        $body = $response->body();
        if (preg_match('#https://[^\s"\']+\.mp4[^\s"\']*#', $body, $m)) {
            return ['status' => 'selesai', 'video_url' => $m[0]];
        }
        if (str_contains($body, '"failed"') || str_contains($body, 'batch_expired')) {
            return ['status' => 'gagal', 'video_url' => null];
        }

        return ['status' => 'proses', 'video_url' => null];
    }

    /** Unduh video hasil ke storage kita (jangan andalkan link sementara provider). */
    public function downloadResult(VideoAiOrder $order, string $videoUrl): string
    {
        $path = 'video-ai/results/'.$order->code.'.mp4';
        $contents = Http::timeout(300)->get($videoUrl)->body();
        Storage::put($path, $contents);

        return $path;
    }
}
