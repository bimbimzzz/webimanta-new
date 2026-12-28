<?php

use App\Http\Controllers\VideoAi\AdminOrderController;
use App\Http\Controllers\VideoAi\CustomerAuthController;
use App\Http\Controllers\VideoAi\MidtransWebhookController;
use App\Http\Controllers\VideoAi\OrderController;
use Illuminate\Support\Facades\Route;

// Rute BARU modul jasa generate video AI. Dimuat oleh satu baris tambahan
// di routes/web.php; rute dan tampilan website yang ada tidak diubah.
Route::prefix('video-ai')->name('video-ai.')->group(function () {
    Route::get('/', [OrderController::class, 'landing'])->name('landing');
    Route::post('/order', [OrderController::class, 'store'])->name('store');
    Route::get('/lacak/{code}', [OrderController::class, 'track'])->name('track');
    // Polling status halaman lacak: menanyakan Midtrans langsung.
    Route::get('/lacak/{code}/status', [OrderController::class, 'statusJson'])
        ->middleware('throttle:30,1')
        ->name('track.status');
    Route::get('/download/{code}', [OrderController::class, 'download'])->name('download');

    // Webhook Midtrans (tanpa CSRF: daftarkan pengecualian di bootstrap/app.php
    // bila Laravel menolak, lihat docs/video-ai/README.md).
    Route::post('/webhook/midtrans', MidtransWebhookController::class)->name('webhook.midtrans');

    // Akun pelanggan: daftar & login nomor WhatsApp + kata sandi / Google,
    // halaman akun berisi order milik pelanggan sendiri.
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
    Route::post('/login', [CustomerAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('customer.login.submit');
    // Pilihan Masuk dengan Google (OAuth). Callback ini yang didaftarkan
    // sebagai Authorized redirect URI di Google Cloud Console.
    Route::get('/login/google', [CustomerAuthController::class, 'redirectToGoogle'])
        ->middleware('throttle:20,1')
        ->name('customer.google');
    Route::get('/login/google/callback', [CustomerAuthController::class, 'googleCallback'])
        ->middleware('throttle:20,1')
        ->name('customer.google.callback');
    Route::get('/daftar', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
    Route::post('/daftar', [CustomerAuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('customer.register.submit');
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');
    Route::get('/akun', [CustomerAuthController::class, 'account'])->name('account');

    // Login admin tetap terpisah (token .env).
    Route::get('/admin', [AdminOrderController::class, 'index'])->name('admin');
    Route::get('/admin/login', [AdminOrderController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminOrderController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('admin.login.submit');
    Route::post('/admin/logout', [AdminOrderController::class, 'logout'])->name('admin.logout');
    Route::post('/admin/ulang/{code}', [AdminOrderController::class, 'regenerate'])->name('admin.regenerate');
    Route::post('/admin/cek/{code}', [AdminOrderController::class, 'refresh'])->name('admin.refresh');
});
