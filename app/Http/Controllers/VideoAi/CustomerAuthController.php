<?php

namespace App\Http\Controllers\VideoAi;

use App\Http\Controllers\Controller;
use App\Models\VideoAiCustomer;
use App\Models\VideoAiOrder;
use App\Services\VideoAi\WhatsAppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Akun pelanggan Video AI: daftar & login pakai nomor WhatsApp + kata
 * sandi, supaya pelanggan bisa lihat-lihat ordernya sendiri di dalam.
 * Login admin tetap terpisah di /video-ai/admin/login (token .env).
 */
class CustomerAuthController extends Controller
{
    public function showLogin()
    {
        if (VideoAiCustomer::current()) {
            return redirect()->route('video-ai.account');
        }

        return view('video-ai.customer-login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'whatsapp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'max:100'],
        ], [
            'whatsapp.required' => 'Isi nomor WhatsApp kamu dulu.',
            'password.required' => 'Isi kata sandi kamu dulu.',
        ]);

        $whatsapp = WhatsAppNotificationService::normalize($data['whatsapp']);
        $customer = $whatsapp
            ? VideoAiCustomer::where('whatsapp', $whatsapp)->first()
            : null;

        if (! $customer || ! Hash::check($data['password'], $customer->password)) {
            return back()
                ->withErrors(['whatsapp' => 'Nomor WhatsApp atau kata sandi salah. Coba lagi, atau daftar dulu kalau belum punya akun.'])
                ->onlyInput('whatsapp');
        }

        $this->startSession($request, $customer);

        return redirect()->route('video-ai.account')
            ->with('status', 'Selamat datang lagi, '.$customer->name.'!');
    }

    public function showRegister()
    {
        if (VideoAiCustomer::current()) {
            return redirect()->route('video-ai.account');
        }

        return view('video-ai.customer-register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'whatsapp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'max:100', 'confirmed'],
        ], [
            'name.required' => 'Isi nama kamu dulu.',
            'whatsapp.required' => 'Isi nomor WhatsApp kamu dulu.',
            'password.required' => 'Buat kata sandi dulu.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Ulangi kata sandinya belum sama.',
        ]);

        $whatsapp = WhatsAppNotificationService::normalize($data['whatsapp']);
        if (! $whatsapp) {
            return back()
                ->withErrors(['whatsapp' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.'])
                ->withInput();
        }
        if (VideoAiCustomer::where('whatsapp', $whatsapp)->exists()) {
            return back()
                ->withErrors(['whatsapp' => 'Nomor WhatsApp ini sudah terdaftar. Langsung login saja ya.'])
                ->onlyInput('name', 'whatsapp');
        }

        $customer = VideoAiCustomer::create([
            'name' => trim($data['name']),
            'whatsapp' => $whatsapp,
            // Kata sandi tidak pernah disimpan apa adanya.
            'password' => Hash::make($data['password']),
        ]);

        // Order tamu lama dengan nomor WA yang sama ikut masuk akun,
        // supaya riwayat pelanggan langsung kelihatan.
        VideoAiOrder::whereNull('customer_id')
            ->where('whatsapp', $whatsapp)
            ->update(['customer_id' => $customer->id]);

        $this->startSession($request, $customer);

        return redirect()->route('video-ai.account')
            ->with('status', 'Akun berhasil dibuat. Selamat datang, '.$customer->name.'!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('video_ai_customer_id');
        $request->session()->regenerate();

        return redirect()->route('video-ai.landing')
            ->with('status', 'Kamu sudah keluar. Sampai jumpa lagi!');
    }

    /** Halaman akun: daftar order milik pelanggan yang login. */
    public function account()
    {
        $customer = VideoAiCustomer::current();
        if (! $customer) {
            return redirect()->route('video-ai.customer.login');
        }

        return view('video-ai.customer-account', [
            'customer' => $customer,
            'orders' => $customer->orders()->get(),
        ]);
    }

    private function startSession(Request $request, VideoAiCustomer $customer): void
    {
        // Sesi diperbarui saat login (anti session fixation).
        $request->session()->regenerate();
        $request->session()->put('video_ai_customer_id', $customer->id);
        $customer->update(['last_login_at' => now()]);
    }
}
