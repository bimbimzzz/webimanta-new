<?php

// Modul Jasa Generate Video AI (tambahan, tidak mengubah website yang ada).
// Semua kunci API dibaca dari environment variable server (.env),
// TIDAK PERNAH ditulis di kode dan tidak di-commit ke GitHub.

return [
    'brand' => env('VIDEO_AI_BRAND', 'VideoGerak AI'),

    // Token halaman admin (isi di .env server). Kosong = admin terkunci.
    'admin_token' => env('VIDEO_AI_ADMIN_TOKEN'),

    // Login pelanggan dengan Google (OAuth 2.0 / OpenID Connect manual,
    // tanpa paket Socialite). Buat OAuth client tipe Web application di
    // Google Cloud Console, lalu isi tiga nilai ini di .env server.
    // GOOGLE_REDIRECT_URI harus sama persis dengan Authorized redirect URI
    // yang didaftarkan di Google. Bila kosong, alamat callback route
    // /video-ai/login/google/callback dipakai otomatis. Panduan lengkap:
    // docs/video-ai/README.md bagian "Login Google".
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect_uri' => env('GOOGLE_REDIRECT_URI'),
    ],

    'sand_ai' => [
        'api_key' => env('SAND_AI_API_KEY'),
        'model' => env('SAND_AI_MODEL', 'magi-2'),
        'base_url' => env('SAND_AI_BASE_URL', 'https://platform.sand.ai'),
        // Tarif resmi MAGI-2 1080p: real-time $0,08/detik, batch $0,05/detik.
        'rate_realtime_usd' => 0.08,
        'rate_batch_usd' => 0.05,
        'max_duration_sec' => 30,
    ],

    // HappyWan (Alibaba) lewat fal.ai, pilihan model PREMIUM di samping
    // MAGI-2. Tarif fal.ai: 480p $0,05/detik, 720p $0,10/detik,
    // 1080p $0,20/detik, maks 45 detik sekali generate.
    // API key hanya dari environment variable FAL_API_KEY.
    'fal' => [
        'api_key' => env('FAL_API_KEY'),
        'base_url' => env('FAL_BASE_URL', 'https://queue.fal.run'),
        // Endpoint fal.ai; reference-to-video bila ada foto/audio referensi,
        // text-to-video bila prompt saja. Cocokkan dgn docs fal.ai saat tes.
        'model_reference' => env('FAL_HAPPYWAN_MODEL_REFERENCE', 'alibaba/happy-wan/reference-to-video'),
        'model_text' => env('FAL_HAPPYWAN_MODEL_TEXT', 'alibaba/happy-wan/text-to-video'),
        'rates_usd' => ['480p' => 0.05, '720p' => 0.10, '1080p' => 0.20],
        'max_duration_sec' => 45,
    ],

    // Kurs & margin HappyWan: harga = (modal + cadangan ulang 25% +
    // target untung Rp20.000 per 30 detik) / (1 - biaya QRIS 0,7%),
    // dibulatkan ke atas per Rp1.000. Kurs dicek 28 Des 2026.
    'pricing' => [
        'usd_idr' => (int) env('VIDEO_AI_USD_IDR', 18453),
        'retry_reserve' => 0.25,
        'profit_per_30_idr' => 20000,
        'qris_fee' => 0.007,
    ],

    // Paket HappyWan premium (harga hasil rumus di atas).
    'happywan_packages' => [
        'hw-hemat' => ['name' => 'HappyWan Hemat', 'duration_sec' => 30, 'resolution' => '480p', 'price_idr' => 55000, 'note' => '30 detik, dialog rapi, resolusi 480p'],
        'hw-jernih' => ['name' => 'HappyWan Jernih', 'duration_sec' => 30, 'resolution' => '720p', 'price_idr' => 90000, 'note' => '30 detik kualitas 720p, wajah konsisten'],
        'hw-panjang' => ['name' => 'HappyWan Panjang', 'duration_sec' => 45, 'resolution' => '720p', 'price_idr' => 135000, 'note' => '45 detik sekali jadi, tanpa sambung klip'],
        'hw-premium' => ['name' => 'HappyWan Premium', 'duration_sec' => 30, 'resolution' => '1080p', 'price_idr' => 160000, 'note' => '30 detik Full HD 1080p'],
    ],

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        // false = sandbox (uang simulasi), true = production (uang asli).
        'is_production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
        // Mode tes pembayaran: order lunas ditandai terbayar, tetapi generate
        // video TIDAK dijalankan. Hanya berlaku saat sandbox; di production
        // flag ini diabaikan supaya order pelanggan asli tetap diproses.
        // Panduan: docs/video-ai/TES-MIDTRANS.md
        'payment_test_mode' => filter_var(env('VIDEO_AI_PAYMENT_TEST', false), FILTER_VALIDATE_BOOLEAN),
    ],

    // Pilihan metode pembayaran Midtrans Core API (selain QRIS ada
    // Virtual Account bank + e-wallet). expiry_minutes: QRIS/e-wallet
    // 30 menit, VA 24 jam supaya pelanggan sempat transfer.
    // Catatan: channel harus aktif di akun Midtrans BosssBimo;
    // sandbox aktif secara bawaan, production Core API perlu aktivasi.
    'payment_methods' => [
        'qris' => ['label' => 'QRIS', 'group' => 'QRIS', 'note' => 'Semua e-wallet & m-banking', 'expiry_minutes' => 30],
        'va_bca' => ['label' => 'VA BCA', 'group' => 'Virtual Account', 'bank' => 'bca', 'note' => 'Transfer Virtual Account BCA', 'expiry_minutes' => 1440],
        'va_bni' => ['label' => 'VA BNI', 'group' => 'Virtual Account', 'bank' => 'bni', 'note' => 'Transfer Virtual Account BNI', 'expiry_minutes' => 1440],
        'va_bri' => ['label' => 'VA BRI', 'group' => 'Virtual Account', 'bank' => 'bri', 'note' => 'Transfer Virtual Account BRI', 'expiry_minutes' => 1440],
        'va_mandiri' => ['label' => 'VA Mandiri', 'group' => 'Virtual Account', 'bank' => 'mandiri', 'note' => 'Mandiri Bill Payment', 'expiry_minutes' => 1440],
        'va_permata' => ['label' => 'VA Permata', 'group' => 'Virtual Account', 'bank' => 'permata', 'note' => 'Transfer Virtual Account Permata', 'expiry_minutes' => 1440],
        'gopay' => ['label' => 'GoPay', 'group' => 'E-Wallet', 'note' => 'Scan QR / buka aplikasi GoPay', 'expiry_minutes' => 30],
        'shopeepay' => ['label' => 'ShopeePay', 'group' => 'E-Wallet', 'note' => 'Buka aplikasi ShopeePay', 'expiry_minutes' => 30],
    ],
    'default_payment_method' => 'qris',

    // Notifikasi WhatsApp pelanggan (sudah bayar & video selesai).
    // Otomatis HANYA bila layanan WhatsApp API terhubung/berbayar
    // (mis. Fonnte/Wablas) diisi di .env. Bila kosong, notifikasi dicatat
    // di log dan admin mengirim manual lewat tombol wa.me di admin.
    'whatsapp' => [
        'api_url' => env('WHATSAPP_API_URL'),
        'api_token' => env('WHATSAPP_API_TOKEN'),
        // fonnte | wablas | generic
        'driver' => env('WHATSAPP_DRIVER', 'fonnte'),
    ],

    // Paket tetap. Harga 30 detik antre Rp55.000 = modal batch ±Rp27.680
    // + cadangan generate ulang 25% + target untung Rp20.000 + biaya QRIS.
    'packages' => [
        'coba' => ['name' => 'Coba Dulu', 'duration_sec' => 10, 'mode' => 'realtime', 'price_idr' => 35000, 'note' => 'Jadi dalam hitungan menit'],
        'standar' => ['name' => 'Standar', 'duration_sec' => 15, 'mode' => 'realtime', 'price_idr' => 49000, 'note' => 'Paket utama, jadi dalam hitungan menit'],
        'hemat' => ['name' => 'Hemat Antre', 'duration_sec' => 30, 'mode' => 'batch', 'price_idr' => 55000, 'note' => 'Antre beberapa jam s.d. 1x24 jam'],
        'ekspres' => ['name' => 'Ekspres', 'duration_sec' => 30, 'mode' => 'realtime', 'price_idr' => 89000, 'note' => '30 detik, jadi dalam hitungan menit'],
    ],

    // Geser durasi (slider) 5-30 detik: harga mengikuti durasi.
    // Antre: 30 detik = Rp55.000. Ekspres: 30 detik = Rp89.000.
    'slider' => [
        'min_sec' => 5,
        'max_sec' => 30,
        'price_at_30' => ['batch' => 55000, 'realtime' => 89000],
    ],

    // Audio referensi milik pelanggan sendiri (opsional, 1 file per order).
    // MP3/WAV maks 10 MB; disarankan maks 30 detik mengikuti durasi klip.
    // Pelanggan wajib menyatakan audio miliknya/berizin (hak cipta).
    'audio' => [
        'max_kb' => 10240,
        'mimes' => ['mp3', 'wav'],
    ],

    // Pilihan ukuran/rasio video seperti platform video AI.
    // Rasio dikirim ke API MAGI-2 (Sand.ai) dan HappyWan (fal.ai)
    // sebagai aspect_ratio, dicatat di database order.
    'aspect_ratios' => [
        '16:9' => 'YouTube',
        '9:16' => 'TikTok / Reels',
        '1:1' => 'Feed',
        '4:3' => 'Klasik',
    ],
    'default_aspect_ratio' => '9:16',

    // Pilihan resolusi. MAGI-2 selalu 1080p (mengikuti model);
    // HappyWan resolusinya dipilih pelanggan.
    'resolutions' => ['480p', '720p', '1080p'],

    // 9 slot foto referensi berlabel (untuk cerita bersambung, wajah konsisten).
    'photo_slots' => [
        'Pemeran utama', 'Pasangan', 'Keluarga', 'Teman', 'Lokasi',
        'Kostum', 'Properti', 'Suasana', 'Cadangan',
    ],

    // Template siap klik, termasuk drama clickbait.
    'templates' => [
        'foto-bergerak' => ['name' => 'Foto Jadi Bergerak', 'hook' => 'Foto diam jadi hidup!', 'prompt' => 'Foto referensi menjadi video bergerak alami, ekspresi hidup, gerakan halus, kualitas sinematik 1080p.'],
        'ulang-tahun' => ['name' => 'Ucapan Ulang Tahun', 'hook' => 'Ucapan yang tidak akan dilupakan', 'prompt' => 'Tokoh dari foto referensi tersenyum dan mengucapkan selamat ulang tahun dengan hangat, latar pesta sederhana, suasana ceria.'],
        'promosi-produk' => ['name' => 'Promosi Produk', 'hook' => 'Produkmu tampil seperti iklan TV', 'prompt' => 'Produk dari foto referensi ditampilkan menarik seperti iklan, kamera bergerak halus mengelilingi produk, pencahayaan studio.'],
        'nyanyi' => ['name' => 'Nyanyi', 'hook' => 'Foto kamu jadi penyanyi', 'prompt' => 'Tokoh dari foto referensi bernyanyi penuh penghayatan di panggung kecil, lampu hangat, gerakan mengikuti irama.'],
        'drama-cinta' => ['name' => 'Drama Cinta', 'hook' => 'DIA PERGI SAAT AKU PALING BUTUH DIA…', 'prompt' => 'Drama cinta Indonesia: tokoh utama dari foto referensi ditinggal pergi kekasihnya di saat paling membutuhkan, adegan emosional, dialog Bahasa Indonesia, sinematik.'],
        'drama-ceo' => ['name' => 'Drama CEO', 'hook' => 'BOS DINGIN ITU TERNYATA MANTANKU?!', 'prompt' => 'Drama CEO Indonesia: karyawan baru bertemu bos dingin yang ternyata mantan kekasihnya, tatapan tegang di kantor mewah, dialog Bahasa Indonesia, sinematik.'],
        'drama-keluarga' => ['name' => 'Drama Keluarga', 'hook' => 'IBU MENYEMBUNYIKAN RAHASIA 20 TAHUN', 'prompt' => 'Drama keluarga Indonesia: rahasia lama ibu akhirnya terungkap di meja makan, semua terdiam, dialog Bahasa Indonesia, emosional dan sinematik.'],
        'cerita-bersambung' => ['name' => 'Cerita Bersambung', 'hook' => 'EPISODE 1: PINTU YANG TAK BOLEH DIBUKA', 'prompt' => 'Cerita bersambung misteri Indonesia episode pembuka: tokoh utama menemukan pintu yang tidak boleh dibuka, diakhiri cliffhanger, dialog Bahasa Indonesia, sinematik.'],
        'bebas' => ['name' => 'Prompt Bebas', 'hook' => 'Tulis ceritamu sendiri', 'prompt' => ''],
    ],

    // Moderasi prompt: kata terlarang ditolak sebelum pembayaran.
    'blocked_words' => [
        'porno', 'pornografi', 'telanjang', 'bugil', 'seks', 'mesum', 'bokep',
        'nude', 'naked', 'porn', 'sex', 'erotis', 'judi', 'togel', 'slot gacor',
        'bunuh diri', 'membunuh', 'darah berceceran', 'sadis',
    ],
];
