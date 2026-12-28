<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin — {{ config('video-ai.brand') }}</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: { extend: { colors: { webimanta: '#004aad', langit: '#00a8cc' } } }
  }
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

<header class="sticky top-0 z-20 border-b border-blue-100 bg-white/95 backdrop-blur">
  <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-4 py-3 sm:px-6">
    <a href="{{ route('video-ai.landing') }}" class="flex items-center gap-2.5" title="Lihat halaman Video AI">
      <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta" class="h-9 w-9">
      <span class="text-xl font-extrabold tracking-tight text-webimanta">webimanta</span>
      <span class="hidden border-l border-slate-300 pl-2.5 text-sm font-bold text-slate-500 sm:inline">{{ config('video-ai.brand') }}</span>
    </a>
    <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-extrabold uppercase tracking-wide text-webimanta">Dashboard Admin</span>
    <div class="ml-auto flex items-center gap-2">
      <a href="{{ route('video-ai.landing') }}"
         class="rounded-xl border border-blue-200 px-3.5 py-2 text-sm font-bold text-webimanta transition hover:bg-sky-50">
        Lihat Video AI
      </a>
      <form method="POST" action="{{ route('video-ai.admin.logout') }}">
        @csrf
        <button type="submit"
                class="rounded-xl bg-webimanta px-3.5 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-langit">
          Keluar
        </button>
      </form>
    </div>
  </div>
</header>

<main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8"
      x-data="{ cari: '', status: 'semua' }">

  @if (session('status'))
    <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
      {{ session('status') }}
    </div>
  @endif

  @if ($paymentTestMode)
    <div class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-bold text-amber-800">
      MODE TES PEMBAYARAN AKTIF — order yang lunas di sandbox tidak di-generate.
      Matikan VIDEO_AI_PAYMENT_TEST sebelum jualan sungguhan.
    </div>
  @endif

  {{-- Ringkasan order --}}
  <section class="grid grid-cols-2 gap-3 lg:grid-cols-5">
    @php
      $ringkasan = [
        ['label' => 'Total order', 'nilai' => $orders->count(), 'kelas' => 'text-webimanta'],
        ['label' => 'Sudah lunas', 'nilai' => $orders->whereNotNull('paid_at')->count(), 'kelas' => 'text-emerald-600'],
        ['label' => 'Menunggu bayar', 'nilai' => $orders->whereNull('paid_at')->count(), 'kelas' => 'text-amber-600'],
        ['label' => 'Video selesai', 'nilai' => $orders->where('status', 'selesai')->count(), 'kelas' => 'text-sky-600'],
        ['label' => 'Gagal', 'nilai' => $orders->where('status', 'gagal')->count(), 'kelas' => 'text-red-600'],
      ];
    @endphp
    @foreach ($ringkasan as $kartu)
      <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-xs font-extrabold uppercase tracking-wide text-slate-400">{{ $kartu['label'] }}</p>
        <p class="mt-1 text-3xl font-extrabold {{ $kartu['kelas'] }}">{{ $kartu['nilai'] }}</p>
      </div>
    @endforeach
  </section>

  {{-- Status layanan --}}
  <section class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    @php
      $layanan = [
        ['nama' => 'MAGI-2 (Sand.ai)', 'ok' => $sandAiConfigured,
         'ok_teks' => 'API key terisi', 'belum' => 'Belum diisi di .env'],
        ['nama' => 'HappyWan (fal.ai)', 'ok' => $falConfigured,
         'ok_teks' => 'API key terisi', 'belum' => 'Belum diisi di .env'],
        ['nama' => 'Midtrans (QRIS/VA/E-Wallet)', 'ok' => $midtransConfigured,
         'ok_teks' => $midtransProduction ? 'PRODUCTION · uang asli' : 'SANDBOX · uang simulasi',
         'belum' => 'Belum diisi di .env'],
        ['nama' => 'Notifikasi WhatsApp', 'ok' => $whatsappConfigured,
         'ok_teks' => 'WA API terhubung', 'belum' => 'Belum terhubung · pakai tombol WA manual'],
      ];
    @endphp
    @foreach ($layanan as $item)
      <div class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ $item['ok'] ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
        <div>
          <p class="text-sm font-extrabold text-slate-800">{{ $item['nama'] }}</p>
          <p class="mt-0.5 text-sm {{ $item['ok'] ? 'text-emerald-600' : 'text-amber-700' }} font-semibold">
            {{ $item['ok'] ? $item['ok_teks'] : $item['belum'] }}
          </p>
        </div>
      </div>
    @endforeach
  </section>
  <p class="mt-3 text-xs text-slate-400">Pantau sisa saldo Sand.ai/fal.ai dan top-up sebelum habis supaya order pelanggan tidak berhenti di tengah.</p>

  {{-- Cari + saring --}}
  <section class="mt-6 rounded-3xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
      <h2 class="text-lg font-extrabold text-slate-900">Order pelanggan</h2>
      <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-500">100 order terbaru</span>
      <div class="ml-auto flex w-full flex-wrap gap-2 sm:w-auto">
        <input type="search" x-model="cari" placeholder="Cari kode, nama, atau nomor WA…"
               class="min-w-0 flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-webimanta focus:ring-4 focus:ring-sky-100 sm:w-72 sm:flex-none">
        <select x-model="status"
                class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm font-semibold outline-none transition focus:border-webimanta focus:ring-4 focus:ring-sky-100">
          <option value="semua">Semua status</option>
          <option value="menunggu-bayar">Menunggu bayar</option>
          <option value="antre">Antre</option>
          <option value="proses">Proses</option>
          <option value="selesai">Selesai</option>
          <option value="gagal">Gagal</option>
        </select>
      </div>
    </div>

    @if ($orders->isEmpty())
      <div class="px-5 py-14 text-center">
        <p class="text-lg font-extrabold text-slate-700">Belum ada order</p>
        <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">
          Order pelanggan dari halaman Video AI akan muncul di sini lengkap dengan status bayar dan tombol aksinya.
        </p>
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full min-w-[1180px] text-left text-sm">
          <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
              <th class="px-4 py-3 font-extrabold">Kode</th>
              <th class="px-4 py-3 font-extrabold">Pelanggan</th>
              <th class="px-4 py-3 font-extrabold">Paket</th>
              <th class="px-4 py-3 font-extrabold">Karakter</th>
              <th class="px-4 py-3 font-extrabold">Harga</th>
              <th class="px-4 py-3 font-extrabold">Pembayaran</th>
              <th class="px-4 py-3 font-extrabold">Status</th>
              <th class="px-4 py-3 font-extrabold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach ($orders as $o)
              @php
                $statusFilter = $o->paid_at ? $o->status : 'menunggu-bayar';
                $badge = match ($o->status) {
                  'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                  'gagal' => 'bg-red-50 text-red-700 ring-red-200',
                  'proses' => 'bg-sky-50 text-sky-700 ring-sky-200',
                  'antre' => 'bg-blue-50 text-blue-700 ring-blue-200',
                  default => 'bg-amber-50 text-amber-700 ring-amber-200',
                };
              @endphp
              <tr class="align-top transition hover:bg-sky-50/50"
                  data-cari="{{ Str::lower($o->code.' '.$o->customer_name.' '.($o->whatsapp ?? '')) }}"
                  x-show="(status === 'semua' || status === '{{ $statusFilter }}') && (cari.trim() === '' || $el.dataset.cari.includes(cari.trim().toLowerCase()))">
                <td class="px-4 py-3.5">
                  <span class="font-mono font-extrabold text-webimanta">{{ $o->code }}</span>
                  <span class="mt-0.5 block text-xs text-slate-400">Episode {{ $o->episode }}</span>
                </td>
                <td class="px-4 py-3.5">
                  <span class="font-bold text-slate-800">{{ $o->customer_name }}</span>
                  <span class="mt-0.5 block text-xs text-slate-500">{{ $o->whatsapp ?? 'WA tidak diisi' }}</span>
                  @if ($o->wa_paid_notified_at)
                    <span class="mt-1 block text-xs font-semibold text-emerald-600">WA lunas terkirim</span>
                  @endif
                  @if ($o->wa_finished_notified_at)
                    <span class="block text-xs font-semibold text-emerald-600">WA selesai terkirim</span>
                  @endif
                </td>
                <td class="px-4 py-3.5">
                  <span class="font-semibold text-slate-700">{{ $o->template_id }}</span>
                  <span class="mt-0.5 block text-xs text-slate-500">
                    {{ $o->modelLabel() }} · {{ $o->aspectRatioLabel() }}<br>
                    {{ $o->duration_sec }} detik / {{ $o->mode }}
                  </span>
                  @if ($o->audio_path)
                    <span class="mt-1 block text-xs text-slate-500">
                      Audio: {{ $o->audio_original_name ?? 'audio' }}
                      ({{ number_format(($o->audio_size_kb ?? 0) / 1024, 1, ',', '.') }} MB, hak cipta dikonfirmasi)
                    </span>
                  @endif
                </td>
                <td class="px-4 py-3.5 text-xs leading-relaxed text-slate-600">
                  @forelse ($o->character_map ?? [] as $c)
                    Gambar {{ $c['image'] }} = {{ $c['role'] }}{{ ($c['name'] ?? null) ? ' ('.$c['name'].')' : '' }}<br>
                  @empty
                    —
                  @endforelse
                </td>
                <td class="whitespace-nowrap px-4 py-3.5 font-extrabold text-slate-800">
                  Rp{{ number_format($o->price_idr, 0, ',', '.') }}
                </td>
                <td class="px-4 py-3.5">
                  @if ($o->paid_at)
                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-extrabold text-emerald-700 ring-1 ring-emerald-200">LUNAS</span>
                    <span class="mt-1 block text-xs text-slate-500">{{ $o->paid_at->format('d/m/Y H:i') }}</span>
                  @else
                    <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-extrabold text-amber-700 ring-1 ring-amber-200">BELUM BAYAR</span>
                  @endif
                  <span class="mt-1 block text-xs font-semibold text-slate-600">{{ $o->paymentMethodLabel() }}</span>
                  @if ($o->va_number)
                    <span class="block font-mono text-xs text-slate-500">VA {{ $o->va_number }}</span>
                  @elseif ($o->bill_key)
                    <span class="block font-mono text-xs text-slate-500">Biller {{ $o->biller_code }} · Key {{ $o->bill_key }}</span>
                  @endif
                </td>
                <td class="px-4 py-3.5">
                  <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-extrabold ring-1 {{ $badge }}">
                    {{ Str::upper(str_replace('-', ' ', $o->status)) }}
                  </span>
                </td>
                <td class="px-4 py-3.5">
                  <div class="flex flex-wrap gap-1.5">
                    <form method="POST" action="{{ route('video-ai.admin.refresh', $o->code) }}">
                      @csrf
                      <button type="submit" class="rounded-lg border border-blue-200 px-2.5 py-1.5 text-xs font-extrabold text-webimanta transition hover:bg-sky-50">
                        Cek status
                      </button>
                    </form>
                    <form method="POST" action="{{ route('video-ai.admin.regenerate', $o->code) }}"
                          x-on:submit="if (!confirm('Ulang generate order {{ $o->code }}? Ini memakai saldo API lagi.')) $event.preventDefault()">
                      @csrf
                      <button type="submit" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-extrabold text-slate-600 transition hover:bg-slate-50">
                        Ulang generate
                      </button>
                    </form>
                    @if ($o->wa_manual_url)
                      <a href="{{ $o->wa_manual_url }}" target="_blank" rel="noopener"
                         class="rounded-lg bg-emerald-600 px-2.5 py-1.5 text-xs font-extrabold text-white transition hover:bg-emerald-500">
                        {{ $o->wa_manual_label }} (manual)
                      </a>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-400"
         x-show="cari.trim() !== '' || status !== 'semua'" x-cloak>
        Menampilkan order yang cocok dengan pencarian/saringan. Kosongkan pencarian untuk melihat semua.
      </p>
    @endif
  </section>

  <footer class="flex flex-wrap items-center justify-between gap-2 px-1 py-6 text-xs text-slate-400">
    <span>Webimanta Solusi Digital · Dashboard khusus pemilik</span>
    <a href="{{ route('video-ai.landing') }}" class="font-bold text-webimanta hover:text-langit">← Halaman Video AI</a>
  </footer>
</main>

<style>[x-cloak]{display:none!important}</style>
</body>
</html>
