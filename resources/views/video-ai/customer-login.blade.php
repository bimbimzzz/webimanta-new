<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Pelanggan — Video AI Webimanta</title>
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>body{font-family:'Plus Jakarta Sans',sans-serif}</style>
</head>
<body class="min-h-screen bg-gradient-to-b from-[#eaf3ff] to-white text-slate-800 flex items-center justify-center px-4 py-10">
<div class="w-full max-w-md">
  <a href="{{ route('video-ai.landing') }}" class="flex items-center gap-2 justify-center mb-6">
    <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta" class="h-9 w-9">
    <span class="text-2xl font-extrabold text-[#004aad]">webimanta</span>
    <span class="text-sm text-slate-500">{{ config('video-ai.brand') }}</span>
  </a>

  <div class="bg-white rounded-3xl shadow-xl shadow-blue-100 border border-blue-50 p-7" x-data="{ lihat: false }">
    <h1 class="text-2xl font-extrabold text-center">Login Pelanggan</h1>
    <p class="text-center text-slate-500 mt-1 mb-6">Masuk untuk melihat order dan videomu.</p>

    @if(session('status'))
      <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm font-semibold">{{ session('status') }}</div>
    @endif
    @if($errors->any())
      <div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-600 px-4 py-3 text-sm font-semibold">{{ $errors->first() }}</div>
    @endif

    @include('video-ai.partials.google-button')

    <form method="POST" action="{{ route('video-ai.customer.login.submit') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-bold mb-1.5" for="whatsapp">Nomor WhatsApp</label>
        <input id="whatsapp" name="whatsapp" type="tel" required maxlength="20" autocomplete="tel"
               value="{{ old('whatsapp') }}" placeholder="08xxxxxxxxxx"
               class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-[#00a8cc] focus:ring-2 focus:ring-[#00a8cc]/30">
      </div>
      <div>
        <label class="block text-sm font-bold mb-1.5" for="password">Kata Sandi</label>
        <div class="relative">
          <input id="password" name="password" required maxlength="100" autocomplete="current-password"
                 :type="lihat ? 'text' : 'password'" placeholder="Kata sandi kamu"
                 class="w-full rounded-xl border border-slate-200 px-4 py-3 pr-20 outline-none focus:border-[#00a8cc] focus:ring-2 focus:ring-[#00a8cc]/30">
          <button type="button" @click="lihat = !lihat"
                  class="absolute right-3 top-1/2 -translate-y-1/2 text-sm font-bold text-[#004aad]"
                  x-text="lihat ? 'Sembunyi' : 'Lihat'"></button>
        </div>
      </div>
      <button type="submit"
              class="w-full rounded-xl bg-[#004aad] hover:bg-[#003a8c] text-white font-extrabold py-3.5 transition">
        Masuk
      </button>
    </form>

    <p class="text-center text-sm text-slate-500 mt-5">
      Belum punya akun?
      <a href="{{ route('video-ai.customer.register') }}" class="font-bold text-[#004aad]">Daftar gratis</a>
    </p>
    <p class="text-center text-sm text-slate-400 mt-2">
      Order tanpa akun tetap bisa dilacak pakai kode order.
    </p>
  </div>

  <p class="text-center mt-5">
    <a href="{{ route('video-ai.landing') }}" class="text-sm font-semibold text-slate-500">&larr; Kembali ke Video AI</a>
  </p>
</div>
</body>
</html>
