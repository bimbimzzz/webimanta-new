<?php

namespace App\Http\Controllers\VideoAi;

use App\Http\Controllers\Controller;
use App\Models\VideoAiCustomer;
use App\Models\VideoAiOrder;
use App\Services\VideoAi\WhatsAppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Akun pelanggan Video AI: daftar & login pakai nomor WhatsApp + kata
 * sandi atau akun Google, supaya pelanggan bisa lihat-lihat ordernya
 * sendiri di dalam.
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

        if (! $customer || ! $customer->password || ! Hash::check($data['password'], $customer->password)) {
            return back()
                ->withErrors(['whatsapp' => 'Nomor WhatsApp atau kata sandi salah. Coba lagi, atau daftar dulu kalau belum punya akun.'])
                ->onlyInput('whatsapp');
        }

        $this->startSession($request, $customer);

        return redirect()->route('video-ai.account')
            ->with('status', 'Selamat datang lagi, '.$customer->name.'!');
    }

    /**
     * Tombol Masuk dengan Google: arahkan pelanggan ke halaman login
     * Google (OAuth 2.0 authorization code + OpenID Connect, manual
     * tanpa Socialite karena paketnya belum terpasang di proyek ini).
     */
    public function redirectToGoogle(Request $request)
    {
        if (VideoAiCustomer::current()) {
            return redirect()->route('video-ai.account');
        }
        if (! $this->googleConfigured()) {
            return redirect()->route('video-ai.customer.login')
                ->withErrors(['google' => 'Login Google belum aktif. Admin belum mengisi kredensial Google di server, silakan login pakai nomor WhatsApp dulu.']);
        }

        // State acak anti-CSRF: dicocokkan lagi saat Google kembali.
        $state = Str::random(40);
        $request->session()->put('video_ai_google_state', $state);

        $query = http_build_query([
            'client_id' => config('video-ai.google.client_id'),
            'redirect_uri' => $this->googleRedirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    /** Google kembali ke sini membawa code; tukar jadi profil pelanggan. */
    public function googleCallback(Request $request)
    {
        $expectedState = (string) $request->session()->pull('video_ai_google_state', '');
        $state = (string) $request->query('state', '');

        if ($request->query('error') || ! $request->query('code')
            || $expectedState === '' || ! hash_equals($expectedState, $state)) {
            return $this->googleFailed('Login Google dibatalkan atau tidak valid. Coba lagi, atau login pakai nomor WhatsApp.');
        }
        if (! $this->googleConfigured()) {
            return $this->googleFailed('Login Google belum aktif. Admin belum mengisi kredensial Google di server, silakan login pakai nomor WhatsApp dulu.');
        }

        try {
            $token = Http::timeout(20)->acceptJson()->asForm()->post(
                'https://oauth2.googleapis.com/token',
                [
                    'client_id' => config('video-ai.google.client_id'),
                    'client_secret' => config('video-ai.google.client_secret'),
                    'code' => $request->query('code'),
                    'grant_type' => 'authorization_code',
                    'redirect_uri' => $this->googleRedirectUri(),
                ]
            );
            $accessToken = $token->successful() ? $token->json('access_token') : null;

            $profile = $accessToken
                ? Http::timeout(20)->acceptJson()->withToken($accessToken)
                    ->get('https://openidconnect.googleapis.com/v1/userinfo')
                : null;
        } catch (\Throwable $e) {
            Log::warning('[VideoAI Google] Gagal menghubungi Google: '.$e->getMessage());

            return $this->googleFailed('Login Google sedang bermasalah. Coba lagi sebentar, atau login pakai nomor WhatsApp.');
        }

        $googleId = $profile && $profile->successful() ? (string) $profile->json('sub', '') : '';
        $email = $profile && $profile->successful()
            ? Str::lower(trim((string) $profile->json('email', '')))
            : '';
        $emailVerified = $profile && $profile->successful()
            && filter_var($profile->json('email_verified'), FILTER_VALIDATE_BOOLEAN);

        if ($googleId === '' || $email === '' || ! $emailVerified) {
            Log::warning('[VideoAI Google] Profil Google tidak lengkap / email belum terverifikasi.');

            return $this->googleFailed('Akun Google kamu belum bisa dipakai login di sini. Pastikan email Google sudah terverifikasi, atau login pakai nomor WhatsApp.');
        }

        // 1) Akun yang sudah terhubung Google ini. 2) Akun lama dengan
        // email yang sama dihubungkan. 3) Pelanggan baru dibuat otomatis.
        $customer = VideoAiCustomer::where('google_id', $googleId)->first()
            ?? VideoAiCustomer::where('email', $email)->first();

        if ($customer && $customer->google_id && $customer->google_id !== $googleId) {
            return $this->googleFailed('Email ini sudah terhubung ke akun Google lain. Login pakai nomor WhatsApp, atau hubungi admin.');
        }

        $name = Str::limit(trim((string) $profile->json('name', '')), 60, '');
        if ($customer) {
            $customer->update([
                'google_id' => $googleId,
                'email' => $email,
                'name' => $customer->name ?: ($name ?: Str::before($email, '@')),
            ]);
        } else {
            $customer = VideoAiCustomer::create([
                'name' => $name ?: Str::limit(Str::before($email, '@'), 60, ''),
                'email' => $email,
                'google_id' => $googleId,
                // Akun Google tidak wajib nomor WA / kata sandi.
                'whatsapp' => null,
                'password' => null,
            ]);
        }

        $this->startSession($request, $customer);

        return redirect()->route('video-ai.account')
            ->with('status', 'Selamat datang, '.$customer->name.'! Kamu masuk pakai Google.');
    }

    private function googleConfigured(): bool
    {
        return filled(config('video-ai.google.client_id'))
            && filled(config('video-ai.google.client_secret'));
    }

    private function googleRedirectUri(): string
    {
        return filled(config('video-ai.google.redirect_uri'))
            ? config('video-ai.google.redirect_uri')
            : route('video-ai.customer.google.callback');
    }

    private function googleFailed(string $message)
    {
        return redirect()->route('video-ai.customer.login')
            ->withErrors(['google' => $message]);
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
