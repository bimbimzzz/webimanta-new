<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ============================================================
// DATA PRODUK — Konfigurasi semua produk SaaS
// ============================================================
$products = [
    'gajiku' => [
        'slug'     => 'gajiku',
        'name'     => 'Gajiku',
        'badge'    => 'Aplikasi HRIS',
        'icon'     => '💼',
        'tagline'  => 'Solusi HR & Penggajian terintegrasi untuk pengelolaan karyawan, absensi, dan slip gaji digital.',
        'color'    => '#4f46e5',
        'domain'   => 'gajiku.webimanta.id',
        'url'      => 'https://gajiku.webimanta.id',
        'features' => [
            'Absensi Online GPS & Selfie',
            'Penghitungan Gaji Otomatis',
            'Manajemen Cuti & Reimbursement',
            'Slip Gaji Digital (PDF)',
            'Terintegrasi Mobile App Android',
        ],
    ],
    'ticketku' => [
        'slug'     => 'ticketku',
        'name'     => 'Ticketku',
        'badge'    => 'Sistem E-Ticketing',
        'icon'     => '🎟️',
        'tagline'  => 'Manajemen tiket pintar untuk wisata & event dengan validasi QR Code secara instan.',
        'color'    => '#0ea5e9',
        'domain'   => 'ticketku.webimanta.id',
        'url'      => 'https://ticketku.webimanta.id',
        'features' => [
            'Penjualan Tiket Online & Offline',
            'Validasi Cepat via QR Code',
            'Manajemen Kuota & Vouchering',
            'Laporan Pengunjung Real-time',
            'Terintegrasi Mobile App Android',
        ],
    ],
    'kasirku' => [
        'slug'     => 'kasirku',
        'name'     => 'Kasirku',
        'badge'    => 'Point of Sale (POS)',
        'icon'     => '🛒',
        'tagline'  => 'Aplikasi kasir digital untuk transaksi cepat, inventori real-time, dan laporan keuangan.',
        'color'    => '#f59e0b',
        'domain'   => 'kasirku.webimanta.id',
        'url'      => 'https://kasirku.webimanta.id',
        'features' => [
            'Transaksi Offline & Online',
            'Manajemen Inventori & Stok',
            'Dukungan QRIS & E-Wallet',
            'Laporan Penjualan Harian & Bulanan',
            'Terintegrasi Mobile App Android',
        ],
    ],
    'laundryku' => [
        'slug'     => 'laundryku',
        'name'     => 'Laundryku',
        'badge'    => 'Manajemen Laundry',
        'icon'     => '🧺',
        'tagline'  => 'Sistem manajemen laundry kiloan & satuan dengan tracking cucian dan notifikasi otomatis.',
        'color'    => '#06b6d4',
        'domain'   => 'laundry.webimanta.id',
        'url'      => 'https://laundry.webimanta.id',
        'features' => [
            'Input Order Kiloan & Satuan',
            'Tracking Status Cucian',
            'Notifikasi Selesai ke Pelanggan',
            'Laporan Pendapatan Harian',
            'Multi-Cabang & Multi-Kasir',
        ],
    ],
    'apotekku' => [
        'slug'     => 'apotekku',
        'name'     => 'Apotekku',
        'badge'    => 'Manajemen Apotek',
        'icon'     => '💊',
        'tagline'  => 'Sistem apotek digital untuk stok obat, resep dokter, dan alert kedaluwarsa otomatis.',
        'color'    => '#10b981',
        'domain'   => 'apotik.webimanta.id',
        'url'      => 'https://apotik.webimanta.id',
        'features' => [
            'Manajemen Stok Obat',
            'Pencatatan Resep Dokter',
            'Alert Kedaluwarsa Otomatis',
            'Laporan Penjualan Apotek',
            'Integrasi BPJS & Asuransi',
        ],
    ],
];

// ============================================================
// MAIN ROUTES
// ============================================================

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/privacy-policy', function () {
    return view('privacy');
})->name('privacy');

Route::get('/terms-conditions', function () {
    return view('terms');
})->name('terms');

Route::get('/tanya-ai', function () {
    return view('tanya-ai');
})->name('tanya-ai');

Route::get('/chatbot', function () {
    return view('chatbot');
})->name('chatbot');

// ============================================================
// PRODUCT ACCESS GATE ROUTES
// ============================================================
Route::get('/produk/{slug}', function (string $slug) use ($products) {
    if (!isset($products[$slug])) {
        abort(404);
    }

    $product = $products[$slug];

    // Build other products list (exclude current)
    $otherProducts = collect($products)
        ->filter(fn($p) => $p['slug'] !== $slug)
        ->map(fn($p) => ['slug' => $p['slug'], 'name' => $p['name'], 'icon' => $p['icon']])
        ->values()
        ->toArray();

    return view('product-access', compact('product', 'otherProducts'));
})->name('product.access');

// ============================================================
// PROXY CHAT API — Menghindari CORS antara browser & N8N
// Browser -> Laravel (same origin) -> N8N (server-to-server)
// ============================================================
Route::post('/api/chat', function (Request $request) {
    $webhookUrl = env('N8N_CHAT_WEBHOOK_URL');

    if (!$webhookUrl) {
        return response()->json(['error' => 'Webhook not configured'], 500);
    }

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(30)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post($webhookUrl, [
                'chatInput' => $request->input('chatInput', ''),
                'sessionId' => $request->input('sessionId', 'default'),
                'action'    => 'sendMessage',
            ]);

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json(['error' => 'AI service error: ' . $response->status()], 502);

    } catch (\Exception $e) {
        return response()->json(['error' => 'Connection failed: ' . $e->getMessage()], 500);
    }
})->name('chat.proxy');

// Tambahan: modul jasa generate video AI (file rute baru, website lama tidak diubah).
require __DIR__ . '/video-ai.php';
