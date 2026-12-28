<?php

namespace App\Http\Controllers\VideoAi;

use App\Http\Controllers\Controller;
use App\Jobs\VideoAi\GenerateVideoAiJob;
use App\Models\VideoAiCustomer;
use App\Models\VideoAiOrder;
use App\Services\VideoAi\MidtransQrisService;
use App\Services\VideoAi\PromptModerationService;
use App\Services\VideoAi\WhatsAppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
            'happywanPackages' => config('video-ai.happywan_packages'),
            'aspectRatios' => config('video-ai.aspect_ratios'),
            'defaultAspectRatio' => config('video-ai.default_aspect_ratio', '9:16'),
            'resolutions' => config('video-ai.resolutions'),
            'paymentMethods' => config('video-ai.payment_methods'),
            'defaultPaymentMethod' => config('video-ai.default_payment_method', 'qris'),
            // Pelanggan yang login: tombol header jadi Akun Saya dan
            // form order terisi nama + nomor WA akunnya.
            'customer' => VideoAiCustomer::current(),
        ]);
    }

    public function store(Request $request, PromptModerationService $moderation, MidtransQrisService $midtrans)
    {
        // Normalisasi metode pembayaran supaya variasi penulisan dari form
        // (mis. "VA-BCA", "bca", "Shopee Pay") tetap dikenali server.
        if ($request->filled('payment_method')) {
            $pm = strtolower(str_replace(['-', ' '], '_', trim((string) $request->input('payment_method'))));
            $aliases = [
                'bca' => 'va_bca', 'bni' => 'va_bni', 'bri' => 'va_bri',
                'mandiri' => 'va_mandiri', 'permata' => 'va_permata',
                'go_pay' => 'gopay', 'shopee_pay' => 'shopeepay', 'shopee' => 'shopeepay',
            ];
            $request->merge(['payment_method' => $aliases[$pm] ?? $pm]);
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:60'],
            // Opsional tapi dianjurkan: untuk notifikasi WA sudah bayar
            // & video jadi. Dinormalisasi 08xx -> 628xx sebelum disimpan.
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'template_id' => ['required', 'string'],
            'prompt' => ['nullable', 'string', 'max:2000'],
            'package_id' => ['nullable', 'string'],
            'duration_sec' => ['nullable', 'integer', 'min:5', 'max:45'],
            'mode' => ['nullable', 'in:realtime,batch'],
            // Pilihan model: MAGI-2 utama, HappyWan premium (fal.ai).
            'model' => ['nullable', 'in:magi-2,happywan'],
            'resolution' => ['nullable', 'in:480p,720p,1080p'],
            // Ukuran/rasio video: 16:9 YouTube, 9:16 TikTok/Reels,
            // 1:1 Feed, 4:3 Klasik.
            'aspect_ratio' => ['nullable', 'in:16:9,9:16,1:1,4:3'],
            // Metode pembayaran: QRIS, Virtual Account bank, e-wallet.
            'payment_method' => ['nullable', Rule::in(array_keys(config('video-ai.payment_methods', [])))],
            // Nama karakter per slot foto (maks 9), untuk pemetaan gambar.
            'character_names' => ['nullable', 'array', 'max:9'],
            'character_names.*' => ['nullable', 'string', 'max:40'],
            'previous_code' => ['nullable', 'string', 'max:20'],
            'photos' => ['nullable', 'array', 'max:9'],
            'photos.*' => ['image', 'max:10240'],
            // Audio referensi pelanggan sendiri: MP3/WAV maks 10 MB.
            'audio' => ['nullable', 'file', 'mimes:mp3,wav',
                'mimetypes:audio/mpeg,audio/wav,audio/x-wav,audio/wave',
                'max:'.config('video-ai.audio.max_kb', 10240)],
            // Wajib konfirmasi hak cipta hanya bila file audio benar-benar
            // diunggah. Tanpa audio field ini dikecualikan, karena rule
            // 'accepted' bersifat implicit dan tetap gagal bila field absen.
            'audio_rights' => [Rule::excludeUnless($request->hasFile('audio')), 'accepted'],
        ], [
            'customer_name.required' => 'Nama kamu wajib diisi.',
            'template_id.required' => 'Pilih template cerita dulu ya.',
            'payment_method.in' => 'Cara bayar yang dipilih tidak tersedia. Pilih QRIS, Virtual Account, GoPay, atau ShopeePay.',
            'model.in' => 'Model video yang dipilih tidak tersedia.',
            'resolution.in' => 'Resolusi yang dipilih tidak tersedia.',
            'aspect_ratio.in' => 'Ukuran video yang dipilih tidak tersedia.',
            'duration_sec.min' => 'Durasi minimal 5 detik.',
            'duration_sec.max' => 'Durasi maksimal 45 detik.',
            'photos.max' => 'Foto referensi maksimal 9.',
            'photos.*.image' => 'File referensi harus berupa gambar.',
            'audio.mimes' => 'Audio harus format MP3 atau WAV.',
            'audio.max' => 'Audio maksimal 10 MB.',
            'audio_rights.accepted' => 'Centang pernyataan hak cipta audio dulu ya.',
        ]);

        $whatsapp = WhatsAppNotificationService::normalize($data['whatsapp'] ?? null);
        if (! empty($data['whatsapp']) && ! $whatsapp) {
            return back()->withErrors(['whatsapp' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.'])->withInput();
        }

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
        $happywanPackages = config('video-ai.happywan_packages');
        $model = $data['model'] ?? 'magi-2';
        $resolution = '1080p'; // MAGI-2 selalu 1080p
        if (! empty($data['package_id']) && isset($happywanPackages[$data['package_id']])) {
            $package = $happywanPackages[$data['package_id']];
            [$duration, $mode, $price] = [$package['duration_sec'], 'realtime', $package['price_idr']];
            [$model, $resolution, $packageId] = ['happywan', $package['resolution'], $data['package_id']];
        } elseif (! empty($data['package_id']) && isset($packages[$data['package_id']])) {
            $package = $packages[$data['package_id']];
            [$duration, $mode, $price] = [$package['duration_sec'], $package['mode'], $package['price_idr']];
            [$model, $packageId] = ['magi-2', $data['package_id']];
        } elseif ($model === 'happywan') {
            $duration = $data['duration_sec'] ?? 30;
            $mode = 'realtime';
            $resolution = $data['resolution'] ?? '720p';
            $price = VideoAiOrder::priceForHappyWan($duration, $resolution);
            $packageId = 'geser-happywan';
        } else {
            $duration = min(30, $data['duration_sec'] ?? 30); // MAGI-2 maks 30 detik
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
        $names = $data['character_names'] ?? [];
        // Urutan gambar yang dikirim ke model = urutan slot yang terisi,
        // jadi penomoran Gambar 1..9 mengikuti urutan kirim tersebut.
        foreach ($slots as $i => $slot) {
            $file = $request->file('photos.'.$i);
            if (! $file) {
                continue;
            }
            $path = $file->storeAs('video-ai/photos/'.$code, ($i + 1).'.'.$file->getClientOriginalExtension());
            $photos[] = [
                'label' => $slot,
                'slot_index' => $i,
                'name' => trim($names[$i] ?? '') ?: null,
                'path' => $path,
            ];
        }
        if ($photos === [] && $previous) {
            $photos = $previous->photos ?? [];
        }

        // Pemetaan gambar -> karakter: prompt harus jelas gambar mana yang
        // sedang bicara. Peran utama bicara = karakter gambar tersebut.
        $characterMap = [];
        $mappingLines = [];
        foreach ($photos as $idx => $photo) {
            $n = $idx + 1;
            $role = $photo['label'] ?? ('Karakter '.$n);
            $name = $photo['name'] ?? trim($names[$photo['slot_index'] ?? $idx] ?? '');
            $characterMap[] = ['image' => $n, 'slot' => $role, 'name' => $name ?: null, 'role' => $role];
            $who = $name ? $role.' bernama '.$name : $role;
            $mappingLines[] = 'Gambar '.$n.' adalah '.$who.'. Saat '.$who.' bicara, '
                .'gunakan wajah, ekspresi, dan suara karakter Gambar '.$n
                .'; jangan tertukar dengan karakter gambar lain.';
        }
        if ($characterMap === [] && $previous?->character_map) {
            $characterMap = $previous->character_map;
            foreach ($characterMap as $entry) {
                $who = ($entry['name'] ?? null) ? $entry['role'].' bernama '.$entry['name'] : $entry['role'];
                $mappingLines[] = 'Gambar '.$entry['image'].' adalah '.$who.'. Saat '.$who.' bicara, '
                    .'gunakan wajah, ekspresi, dan suara karakter Gambar '.$entry['image']
                    .'; jangan tertukar dengan karakter gambar lain.';
            }
        }
        if ($mappingLines !== []) {
            $prompt .= "\n\nPemetaan gambar referensi ke karakter (wajib diikuti):\n"
                .implode("\n", $mappingLines)
                ."\nPeran utama yang bicara adalah karakter pada gambar yang disebut; "
                .'karakter lain hanya bereaksi, tidak ikut bicara pada giliran itu.';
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

        // Order saat login terhubung ke akun pelanggan; tamu tetap
        // bisa order dan melacak pakai kode order.
        $customer = VideoAiCustomer::current();
        if ($customer && ! $whatsapp) {
            $whatsapp = $customer->whatsapp;
        }

        $order = VideoAiOrder::create([
            'customer_id' => $customer?->id,
            'code' => $code,
            'customer_name' => $data['customer_name'],
            'whatsapp' => $whatsapp,
            'template_id' => $data['template_id'],
            'package_id' => $packageId,
            'prompt' => $prompt,
            'photos' => $photos,
            'character_map' => $characterMap,
            'model' => $model,
            'resolution' => $resolution,
            'aspect_ratio' => $data['aspect_ratio'] ?? config('video-ai.default_aspect_ratio', '9:16'),
            'audio_path' => $audioPath,
            'audio_original_name' => $audioName,
            'audio_mime' => $audioMime,
            'audio_size_kb' => $audioSizeKb,
            'audio_rights_confirmed' => (bool) $audioPath,
            'price_idr' => $price,
            'duration_sec' => $duration,
            'mode' => $mode,
            'payment_method' => $data['payment_method'] ?? config('video-ai.default_payment_method', 'qris'),
            'status' => 'menunggu_bayar',
            'series_code' => $previous?->series_code ?? ($previous ? $previous->code : $code),
            'episode' => $previous ? $previous->episode + 1 : 1,
            'previous_code' => $previous?->code,
        ]);

        // Terbitkan tagihan Midtrans sesuai metode pilihan pelanggan
        // (QRIS / Virtual Account / e-wallet). Bayar dulu, baru generate
        // jalan otomatis lewat webhook yang sama untuk semua metode.
        if ($midtrans->configured()) {
            try {
                $order->update(array_merge(
                    ['midtrans_order_id' => $order->code],
                    $midtrans->charge($order, $order->payment_method)
                ));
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

        return view('video-ai.track', [
            'order' => $order,
            // Header halaman lacak: Akun Saya bila login, Login bila belum.
            'customer' => VideoAiCustomer::current(),
        ]);
    }

    /**
     * Polling status dari halaman lacak (tiap 20 detik).
     * Bila masih menunggu bayar, tanyakan langsung ke Midtrans dan
     * perbarui order seperti webhook, supaya halaman berubah sendiri
     * setelah settlement walau webhook tidak sampai ke server.
     */
    public function statusJson(string $code, MidtransQrisService $midtrans, WhatsAppNotificationService $whatsapp)
    {
        $order = VideoAiOrder::where('code', $code)->firstOrFail();

        if ($order->status === 'menunggu_bayar' && ! $order->paid_at) {
            $midtransStatus = $midtrans->transactionStatus($order->code);

            if (in_array($midtransStatus, ['settlement', 'capture'], true)) {
                $order->update(['paid_at' => now(), 'status' => 'antre']);
                $whatsapp->sendPaid($order);
                $paymentTest = config('video-ai.midtrans.payment_test_mode')
                    && ! config('video-ai.midtrans.is_production');
                if (! $paymentTest) {
                    GenerateVideoAiJob::dispatch($order->id);
                }
            } elseif (in_array($midtransStatus, ['expire', 'cancel', 'deny'], true)) {
                $order->update(['status' => 'gagal']);
            }
        }

        return response()->json([
            'code' => $order->code,
            'status' => $order->status,
            'paid' => (bool) $order->paid_at,
        ]);
    }

    public function download(string $code)
    {
        $order = VideoAiOrder::where('code', $code)->firstOrFail();
        abort_unless($order->status === 'selesai' && $order->result_video_path
            && Storage::exists($order->result_video_path), 404, 'Video belum selesai.');

        return Storage::download($order->result_video_path, $order->code.'.mp4');
    }

}
