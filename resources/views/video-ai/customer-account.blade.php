<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Akun Saya — Video AI Webimanta</title>
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>body{font-family:'Plus Jakarta Sans',sans-serif}</style>
</head>
<body class="min-h-screen bg-gradient-to-b from-[#eaf3ff] to-white text-slate-800">
<header class="bg-white/90 backdrop-blur border-b border-blue-50 sticky top-0 z-10">
  <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
    <a href="{{ route('video-ai.landing') }}" class="flex items-center gap-2">
      <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta" class="h-8 w-8">
      <span class="text-xl font-extrabold text-[#004aad]">webimanta</span>
      <span class="text-sm text-slate-500 hidden sm:inline">{{ config('video-ai.brand') }}</span>
    </a>
    <div class="flex items-center gap-2">
      <a href="{{ route('video-ai.landing') }}#order"
         class="rounded-xl bg-[#004aad] hover:bg-[#003a8c] text-white text-sm font-extrabold px-4 py-2.5 transition">
        + Buat Video Baru
      </a>
      <form method="POST" action="{{ route('video-ai.customer.logout') }}">
        @csrf
        <button type="submit" class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-sm font-bold px-4 py-2.5 transition">
          Keluar
        </button>
      </form>
    </div>
  </div>
</header>

<main class="max-w-5xl mx-auto px-4 py-8" x-data="{ saring: 'semua' }">
  <h1 class="text-3xl font-extrabold">Halo, {{ $customer->name }}!</h1>
  @if($customer->whatsapp)
    <p class="text-slate-500 mt-1">Nomor WhatsApp: <span class="font-bold text-slate-700">+{{ $customer->whatsapp }}</span></p>
  @endif
  @if($customer->email)
    <p class="text-slate-500 mt-1">Email Google: <span class="font-bold text-slate-700">{{ $customer->email }}</span></p>
  @endif

  @if(session('status'))
    <div class="mt-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm font-semibold">{{ session('status') }}</div>
  @endif

  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6">
    <div class="bg-white rounded-2xl border border-blue-50 shadow-sm p-4 text-center">
      <div class="text-2xl font-extrabold text-[#004aad]">{{ $orders->count() }}</div>
      <div class="text-xs font-bold text-slate-500">Total Order</div>
    </div>
    <div class="bg-white rounded-2xl border border-blue-50 shadow-sm p-4 text-center">
      <div class="text-2xl font-extrabold text-amber-500">{{ $orders->where('status', 'menunggu_bayar')->count() }}</div>
      <div class="text-xs font-bold text-slate-500">Menunggu Bayar</div>
    </div>
    <div class="bg-white rounded-2xl border border-blue-50 shadow-sm p-4 text-center">
      <div class="text-2xl font-extrabold text-[#00a8cc]">{{ $orders->whereIn('status', ['antre', 'proses'])->count() }}</div>
      <div class="text-xs font-bold text-slate-500">Sedang Dibuat</div>
    </div>
    <div class="bg-white rounded-2xl border border-blue-50 shadow-sm p-4 text-center">
      <div class="text-2xl font-extrabold text-emerald-500">{{ $orders->where('status', 'selesai')->count() }}</div>
      <div class="text-xs font-bold text-slate-500">Video Jadi</div>
    </div>
  </div>

  <div class="flex flex-wrap gap-2 mt-7">
    @foreach(['semua' => 'Semua', 'menunggu_bayar' => 'Menunggu Bayar', 'dibuat' => 'Sedang Dibuat', 'selesai' => 'Video Jadi'] as $kunci => $label)
      <button type="button" @click="saring = '{{ $kunci }}'"
              :class="saring === '{{ $kunci }}' ? 'bg-[#004aad] text-white border-[#004aad]' : 'bg-white text-slate-600 border-slate-200'"
              class="rounded-full border px-4 py-2 text-sm font-bold transition">{{ $label }}</button>
    @endforeach
  </div>

  @if($orders->isEmpty())
    <div class="mt-6 bg-white rounded-3xl border border-dashed border-blue-200 p-10 text-center">
      <div class="text-xl font-extrabold">Belum ada order</div>
      <p class="text-slate-500 mt-1 mb-5">Buat video pertamamu sekarang, hasilnya muncul di sini.</p>
      <a href="{{ route('video-ai.landing') }}#order"
         class="inline-block rounded-xl bg-[#004aad] hover:bg-[#003a8c] text-white font-extrabold px-6 py-3 transition">
        Buat Video Sekarang
      </a>
    </div>
  @else
    <div class="space-y-3 mt-5">
      @foreach($orders as $order)
        @php
          $grup = in_array($order->status, ['antre', 'proses']) ? 'dibuat' : $order->status;
          $badge = [
              'menunggu_bayar' => 'bg-amber-100 text-amber-700',
              'antre' => 'bg-sky-100 text-sky-700',
              'proses' => 'bg-sky-100 text-sky-700',
              'selesai' => 'bg-emerald-100 text-emerald-700',
              'gagal' => 'bg-red-100 text-red-600',
          ][$order->status] ?? 'bg-slate-100 text-slate-600';
        @endphp
        <div x-show="saring === 'semua' || saring === '{{ $grup }}'"
             class="bg-white rounded-2xl border border-blue-50 shadow-sm p-5 flex flex-col sm:flex-row sm:items-center gap-4">
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <span class="font-extrabold">{{ $order->code }}</span>
              <span class="rounded-full px-3 py-0.5 text-xs font-extrabold {{ $badge }}">{{ $order->statusLabel() }}</span>
              @if($order->episode > 1)
                <span class="rounded-full bg-violet-100 text-violet-700 px-3 py-0.5 text-xs font-extrabold">Episode {{ $order->episode }}</span>
              @endif
            </div>
            <div class="text-sm text-slate-500 mt-1">
              {{ $order->modelLabel() }} · {{ $order->duration_sec }} detik · {{ $order->aspectRatioLabel() }}
              · {{ $order->created_at?->format('d M Y, H:i') }} WIB
            </div>
            <div class="font-extrabold text-[#004aad] mt-1">Rp{{ number_format($order->price_idr, 0, ',', '.') }}</div>
          </div>
          <div class="flex flex-wrap gap-2 shrink-0">
            @if($order->status === 'menunggu_bayar')
              <a href="{{ route('video-ai.track', $order->code) }}"
                 class="rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-extrabold px-4 py-2.5 transition">Bayar Sekarang</a>
            @endif
            @if($order->status === 'selesai')
              <a href="{{ route('video-ai.download', $order->code) }}"
                 class="rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-extrabold px-4 py-2.5 transition">Download Video</a>
            @endif
            <a href="{{ route('video-ai.track', $order->code) }}"
               class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-sm font-bold px-4 py-2.5 transition">Lacak</a>
          </div>
        </div>
      @endforeach
    </div>
  @endif

  <p class="text-center text-sm text-slate-400 mt-8">
    <a href="{{ route('video-ai.landing') }}" class="font-semibold text-slate-500">&larr; Kembali ke Video AI</a>
  </p>
</main>
</body>
</html>
