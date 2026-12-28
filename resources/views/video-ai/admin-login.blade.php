<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin — {{ config('video-ai.brand') }}</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: { extend: { colors: { webimanta: '#004aad', langit: '#00a8cc' } } }
  }
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-sky-50 via-white to-blue-100 font-sans text-slate-800 antialiased">

<main class="mx-auto flex min-h-screen w-full max-w-md flex-col items-center justify-center px-4 py-10">
  <a href="{{ route('video-ai.landing') }}" class="mb-6 flex items-center gap-3" title="Kembali ke halaman Video AI">
    <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta" class="h-11 w-11">
    <span class="text-2xl font-extrabold tracking-tight text-webimanta">webimanta</span>
    <span class="border-l border-slate-300 pl-3 text-sm font-bold text-slate-500">{{ config('video-ai.brand') }}</span>
  </a>

  <section class="w-full rounded-3xl border border-blue-100 bg-white p-7 shadow-xl shadow-blue-900/10 sm:p-9"
           x-data="{ lihat: false, memuat: false }">
    <p class="text-xs font-extrabold uppercase tracking-widest text-langit">Dashboard pemilik</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Login Admin</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-500">
      Masukkan token/kata sandi admin untuk melihat order, status pembayaran,
      dan mengirim notifikasi WhatsApp ke pelanggan.
    </p>

    @if (session('status'))
      <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
        {{ session('status') }}
      </div>
    @endif

    @if (! $tokenConfigured)
      <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800">
        VIDEO_AI_ADMIN_TOKEN belum diisi di file .env server. Isi dulu, lalu
        jalankan <span class="font-mono">php artisan config:clear</span>.
      </div>
    @endif

    @if ($errors->any())
      <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700" role="alert">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('video-ai.admin.login.submit') }}" class="mt-6 space-y-5"
          x-on:submit="memuat = true">
      @csrf
      <div>
        <label for="token" class="mb-2 block text-sm font-bold text-slate-700">Token / kata sandi admin</label>
        <div class="relative">
          <input id="token" name="token" required autocomplete="current-password" autofocus
                 x-bind:type="lihat ? 'text' : 'password'"
                 placeholder="Tempel token dari .env"
                 class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 pr-24 text-base outline-none transition placeholder:text-slate-400 focus:border-webimanta focus:ring-4 focus:ring-sky-100">
          <button type="button" x-on:click="lihat = !lihat"
                  class="absolute inset-y-0 right-2 my-auto h-9 rounded-xl px-3 text-sm font-bold text-webimanta transition hover:bg-sky-50"
                  x-text="lihat ? 'Sembunyi' : 'Lihat'">Lihat</button>
        </div>
        <p class="mt-2 text-xs leading-relaxed text-slate-400">
          Token ini sama dengan isi <span class="font-mono font-semibold">VIDEO_AI_ADMIN_TOKEN</span> di .env.
          Jangan dibagikan ke pelanggan.
        </p>
      </div>

      <button type="submit" x-bind:disabled="memuat"
              class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-webimanta to-langit px-5 py-3.5 text-base font-extrabold text-white shadow-lg shadow-blue-600/25 transition hover:brightness-110 disabled:cursor-wait disabled:opacity-70">
        <svg x-show="memuat" x-cloak class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
        </svg>
        <span x-text="memuat ? 'Memeriksa token…' : 'Masuk Dashboard'">Masuk Dashboard</span>
      </button>
    </form>

    <a href="{{ route('video-ai.landing') }}"
       class="mt-6 block text-center text-sm font-bold text-webimanta transition hover:text-langit">
      ← Kembali ke halaman Video AI
    </a>
  </section>

  <p class="mt-6 text-center text-xs text-slate-400">Webimanta Solusi Digital · khusus pemilik</p>
</main>

<style>[x-cloak]{display:none!important}</style>
</body>
</html>
