{{-- Tombol Masuk dengan Google (login & daftar pelanggan).
     Bila kredensial Google belum diisi di .env, tombol tetap tampil dan
     rute /video-ai/login/google memberi pesan jelas belum aktif. --}}
<a href="{{ route('video-ai.customer.google') }}"
   class="w-full flex items-center justify-center gap-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300 text-slate-700 font-extrabold py-3.5 transition">
  <svg class="h-5 w-5 shrink-0" viewBox="0 0 48 48" aria-hidden="true">
    <path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 8 3l5.7-5.7C34.3 6.1 29.3 4 24 4 13 4 4 13 4 24s9 20 20 20 20-9 20-20c0-1.3-.1-2.7-.4-3.9z"/>
    <path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 8 3l5.7-5.7C34.3 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
    <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
    <path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C36.9 39.2 44 34 44 24c0-1.3-.1-2.7-.4-3.9z"/>
  </svg>
  Masuk dengan Google
</a>
<div class="flex items-center gap-3 my-5" aria-hidden="true">
  <span class="h-px flex-1 bg-slate-200"></span>
  <span class="text-xs font-bold text-slate-400">ATAU PAKAI NOMOR WHATSAPP</span>
  <span class="h-px flex-1 bg-slate-200"></span>
</div>
