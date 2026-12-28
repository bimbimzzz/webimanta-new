<?php

use App\Http\Controllers\VideoAi\AdminOrderController;
use App\Http\Controllers\VideoAi\MidtransWebhookController;
use App\Http\Controllers\VideoAi\OrderController;
use Illuminate\Support\Facades\Route;

// Rute BARU modul jasa generate video AI. Dimuat oleh satu baris tambahan
// di routes/web.php; rute dan tampilan website yang ada tidak diubah.
Route::prefix('video-ai')->name('video-ai.')->group(function () {
    Route::get('/', [OrderController::class, 'landing'])->name('landing');
    Route::post('/order', [OrderController::class, 'store'])->name('store');
    Route::get('/lacak/{code}', [OrderController::class, 'track'])->name('track');
    Route::get('/download/{code}', [OrderController::class, 'download'])->name('download');

    // Webhook Midtrans (tanpa CSRF: daftarkan pengecualian di bootstrap/app.php
    // bila Laravel menolak, lihat docs/video-ai/README.md).
    Route::post('/webhook/midtrans', MidtransWebhookController::class)->name('webhook.midtrans');

    Route::get('/admin', [AdminOrderController::class, 'index'])->name('admin');
    Route::get('/admin/login', [AdminOrderController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminOrderController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('admin.login.submit');
    Route::post('/admin/logout', [AdminOrderController::class, 'logout'])->name('admin.logout');
    Route::post('/admin/ulang/{code}', [AdminOrderController::class, 'regenerate'])->name('admin.regenerate');
    Route::post('/admin/cek/{code}', [AdminOrderController::class, 'refresh'])->name('admin.refresh');
});
