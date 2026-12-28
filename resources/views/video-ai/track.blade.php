<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
<title>{{ $order->status === 'menunggu_bayar' ? 'Bayar' : 'Lacak' }} Order {{ $order->code }} — Video AI Webimanta</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Inter,system-ui,sans-serif;color:#0f172a;
  background:
    radial-gradient(900px 420px at 85% -80px,rgba(0,168,204,.20),transparent 60%),
    radial-gradient(760px 420px at -10% 120px,rgba(0,74,173,.16),transparent 60%),
    linear-gradient(180deg,#eef6ff 0%,#f8fafc 340px)}
main{width:100%;max-width:1200px;margin:0 auto;padding:34px 1.5rem 10px}
h1{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;letter-spacing:-.02em;font-size:clamp(28px,5vw,42px);margin:0 0 6px}
.sub{color:#475569;margin:0 0 24px}
.grid{display:grid;grid-template-columns:1.15fr .85fr;gap:22px;align-items:start}
.card{background:#fff;border:1px solid #dbeafe;border-radius:26px;box-shadow:0 18px 44px rgba(0,74,173,.12);padding:28px}
.card + .card{margin-top:22px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;background:linear-gradient(90deg,#004aad,#00a8cc);border:0;border-radius:999px;padding:15px 30px;font-weight:800;color:#fff;text-decoration:none;box-shadow:0 10px 24px rgba(0,168,204,.32);cursor:pointer;font:inherit}
.btn:hover{filter:brightness(1.06)}
.btn-ghost{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:#fff;border:1.5px solid #bcd7f5;color:#004aad;border-radius:999px;padding:13px 24px;font:inherit;font-weight:800;cursor:pointer;text-decoration:none}
.btn-ghost:hover{background:#eff6ff}
.muted{color:#64748b}
header{background:rgba(255,255,255,.88);backdrop-filter:blur(12px);border-bottom:1px solid rgba(219,234,254,.9);position:sticky;top:0;z-index:20}
.header-in{width:100%;max-width:1200px;margin:0 auto;padding:12px 1.5rem;display:flex;justify-content:space-between;align-items:center;gap:16px}
.logo{display:inline-flex;align-items:center;gap:10px;text-decoration:none}
.logo-icon{width:40px;height:40px}
.logo-text{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;font-size:1.35rem;color:#004aad}
.nav{display:flex;gap:2.25rem;align-items:center;font-family:"Plus Jakarta Sans",sans-serif;font-weight:500;font-size:.95rem}
.nav a{text-decoration:none;color:#1e293b}
.nav a:hover{color:#00a8cc}
.menu-toggle{display:none;background:none;border:none;cursor:pointer;padding:0}
.menu-toggle span{display:block;width:25px;height:3px;background-color:#004aad;margin:5px 0;transition:all .3s cubic-bezier(.4,0,.2,1)}
.nav-link{position:relative;padding:.5rem 0}
.nav-link::after{content:'';position:absolute;bottom:0;left:0;width:0;height:2px;background-color:#00a8cc;transition:all .3s cubic-bezier(.4,0,.2,1)}
.nav-link:hover::after,.nav-link.active::after{width:100%}
.btn-sm{padding:10px 20px;font-size:.85rem}

.nav a.active{color:#004aad;font-weight:800}
footer{margin-top:60px;background:#090d16;color:#cbd5e1}
.footer-in{width:100%;max-width:1200px;margin:0 auto;padding:34px 1.5rem;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;font-size:14px}
footer .logo-text{color:#fff}
footer a{color:#cbd5e1;text-decoration:none}
footer a:hover{color:#00a8cc}

/* Status */
.status-pill{display:inline-flex;align-items:center;gap:9px;padding:8px 16px;border-radius:999px;font-weight:800;font-size:.92rem}
.status-pill .dot{width:10px;height:10px;border-radius:50%;flex:none}
.pill-wait{background:#fff7e6;color:#92600a;border:1px solid #f5d48a}
.pill-wait .dot{background:#f59e0b;animation:pulse 1.4s ease-in-out infinite}
.pill-work{background:#e8f4ff;color:#004aad;border:1px solid #a9d3f7}
.pill-work .dot{background:#00a8cc;animation:pulse 1.4s ease-in-out infinite}
.pill-done{background:#e9f9ef;color:#12703c;border:1px solid #9fe3b8}
.pill-done .dot{background:#22c55e}
.pill-fail{background:#fdecec;color:#a11d1d;border:1px solid #f3b3b3}
.pill-fail .dot{background:#ef4444}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(245,158,11,.45)}50%{box-shadow:0 0 0 7px rgba(245,158,11,0)}}
.pill-work .dot{animation-name:pulse-blue}
@keyframes pulse-blue{0%,100%{box-shadow:0 0 0 0 rgba(0,168,204,.45)}50%{box-shadow:0 0 0 7px rgba(0,168,204,0)}}

/* QRIS */
.qris-head{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}
.qris-badge{display:inline-flex;align-items:center;gap:10px}
.qris-word{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;font-size:1.7rem;letter-spacing:.02em;color:#0f172a}
.qris-word b{color:#e11d48}
.qris-scan{color:#475569;font-weight:600;font-size:.95rem}
.countdown{text-align:right}
.countdown small{display:block;color:#64748b;font-weight:600}
.countdown strong{font-family:"Plus Jakarta Sans",sans-serif;font-size:1.45rem;color:#004aad;font-variant-numeric:tabular-nums}
.countdown.expired strong{color:#dc2626}
.qr-frame{position:relative;width:min(340px,86vw);margin:24px auto 8px;padding:22px;background:#fff;border-radius:22px;box-shadow:0 14px 36px rgba(15,23,42,.12)}
.qr-frame img{display:block;width:100%;height:auto}
.qr-frame::before,.qr-frame::after,.qr-corner::before,.qr-corner::after{content:"";position:absolute;width:34px;height:34px;border:4px solid #004aad}
.qr-frame::before{top:-4px;left:-4px;border-right:0;border-bottom:0;border-radius:18px 0 0 0}
.qr-frame::after{top:-4px;right:-4px;border-left:0;border-bottom:0;border-radius:0 18px 0 0}
.qr-corner::before{bottom:-4px;left:-4px;border-right:0;border-top:0;border-radius:0 0 0 18px}
.qr-corner::after{bottom:-4px;right:-4px;border-left:0;border-top:0;border-radius:0 0 18px 0}
.total{text-align:center;margin:16px 0 2px}
.total small{display:block;color:#64748b;font-weight:700;letter-spacing:.06em;text-transform:uppercase;font-size:.78rem}
.total strong{font-family:"Plus Jakarta Sans",sans-serif;font-size:clamp(34px,6vw,46px);font-weight:800;color:#004aad;letter-spacing:-.02em}
.pay-note{text-align:center;color:#475569;margin:8px auto 0;max-width:460px}
.center{text-align:center}
.actions{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:22px}

/* Virtual Account / e-wallet */
.va-box{text-align:center;margin:24px auto 8px;max-width:520px;background:linear-gradient(180deg,#eff6ff,#fff);border:1.5px solid #bfdbfe;border-radius:22px;padding:26px 22px;box-shadow:0 14px 36px rgba(0,74,173,.12)}
.va-bank{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;font-size:1.15rem;color:#004aad;letter-spacing:.02em}
.va-label{color:#64748b;font-weight:700;font-size:.82rem;letter-spacing:.06em;text-transform:uppercase;margin-top:14px}
.va-number{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;font-size:clamp(26px,5.4vw,38px);letter-spacing:.06em;color:#0f172a;word-break:break-all;margin:4px 0 12px;font-variant-numeric:tabular-nums}
.va-box .copy-btn{font-size:1rem;padding:12px 26px}

/* Kode order */
.code-box{display:flex;align-items:center;justify-content:space-between;gap:12px;background:#eff6ff;border:1.5px dashed #93c5fd;border-radius:16px;padding:14px 18px;margin-top:18px}
.code-box small{display:block;color:#64748b;font-weight:700}
.code-box strong{font-family:"Plus Jakarta Sans",sans-serif;font-size:1.25rem;letter-spacing:.04em;color:#004aad}
.copy-btn{background:#fff;border:1.5px solid #bcd7f5;color:#004aad;border-radius:999px;padding:9px 16px;font:inherit;font-weight:800;cursor:pointer;white-space:nowrap}
.copy-btn:hover{background:#dbeafe}

/* Langkah */
.steps{display:grid;gap:14px;margin:6px 0 0;padding:0;list-style:none}
.steps li{display:flex;gap:14px;align-items:flex-start}
.step-num{flex:none;width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#004aad,#00a8cc);color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 14px rgba(0,168,204,.35)}
.steps b{display:block}
.steps span{color:#475569}

/* Ringkasan */
.summary h2,.steps-card h2{font-family:"Plus Jakarta Sans",sans-serif;font-size:1.2rem;margin:0 0 16px}
.rows{display:grid;gap:0}
.row{display:flex;justify-content:space-between;gap:18px;padding:11px 0;border-bottom:1px solid #eef2f7}
.row:last-child{border-bottom:0}
.row dt{color:#64748b;font-weight:600}
.row dd{margin:0;font-weight:700;text-align:right}
.row.total-row{border-top:2px solid #dbeafe;margin-top:6px;padding-top:16px}
.row.total-row dd{font-family:"Plus Jakarta Sans",sans-serif;font-size:1.35rem;color:#004aad}

/* Progres status */
.progress{display:flex;align-items:flex-start;margin:26px 0 6px}
.p-step{flex:1;text-align:center;position:relative;color:#94a3b8;font-weight:700;font-size:.88rem}
.p-step .ball{width:40px;height:40px;margin:0 auto 8px;border-radius:50%;background:#e2e8f0;color:#64748b;display:flex;align-items:center;justify-content:center;font-weight:800;position:relative;z-index:1}
.p-step::before{content:"";position:absolute;top:20px;left:-50%;width:100%;height:4px;background:#e2e8f0;border-radius:4px}
.p-step:first-child::before{display:none}
.p-step.done{color:#12703c}
.p-step.done .ball{background:#22c55e;color:#fff}
.p-step.done::before{background:#22c55e}
.p-step.now{color:#004aad}
.p-step.now .ball{background:linear-gradient(135deg,#004aad,#00a8cc);color:#fff;box-shadow:0 0 0 6px rgba(0,168,204,.18)}
.p-step.now::before{background:linear-gradient(90deg,#22c55e,#00a8cc)}
.big-icon{width:84px;height:84px;margin:6px auto 16px;border-radius:50%;display:flex;align-items:center;justify-content:center}
.big-icon.ok{background:#e9f9ef;color:#16a34a;box-shadow:0 12px 28px rgba(34,197,94,.25)}
.big-icon.work{background:#e8f4ff;color:#004aad;box-shadow:0 12px 28px rgba(0,168,204,.25)}
.big-icon.fail{background:#fdecec;color:#dc2626;box-shadow:0 12px 28px rgba(239,68,68,.22)}
.spinner{width:40px;height:40px;border-radius:50%;border:5px solid #bfdbfe;border-top-color:#004aad;animation:spin 1s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.hero-title{font-family:"Plus Jakarta Sans",sans-serif;font-size:clamp(24px,4vw,32px);font-weight:800;margin:0 0 8px;text-align:center}
.hero-text{color:#475569;text-align:center;max-width:520px;margin:0 auto}
.download-btn{font-size:1.1rem;padding:18px 38px}
.next-ep{margin-top:22px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:18px;padding:18px;text-align:center;color:#475569}
@media (max-width:900px){.grid{grid-template-columns:1fr}}
@media (max-width:768px){
  .header-in{height:70px;padding-top:0;padding-bottom:0}
  .nav{position:fixed;top:70px;left:-100%;width:100%;height:calc(100vh - 70px);height:calc(100dvh - 70px);background-color:#fff;flex-direction:column;justify-content:flex-start;align-items:center;padding-top:3rem;gap:2rem;transition:all .3s cubic-bezier(.4,0,.2,1);box-shadow:0 10px 30px rgba(15,23,42,.12);z-index:20}
  .nav.active{left:0}
  .menu-toggle{display:block}
  .menu-toggle.active span:nth-child(1){transform:rotate(45deg) translate(6px,6px)}
  .menu-toggle.active span:nth-child(2){opacity:0}
  .menu-toggle.active span:nth-child(3){transform:rotate(-45deg) translate(5px,-5px)}
}
@media (max-width:560px){.card{padding:22px 18px}.countdown{text-align:left}}
@media (max-width:576px){main{padding-left:1.25rem;padding-right:1.25rem}.header-in,.footer-in{padding-left:1.25rem;padding-right:1.25rem}}
</style>
</head>
<body>
<header>
  <div class="header-in">
    <a href="{{ url('/') }}" class="logo" title="Kembali ke Webimanta">
      <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta" class="logo-icon">
      <span class="logo-text">webimanta</span>
    </a>
    <nav class="nav" id="navLinks">
      <a href="{{ url('/#tentang') }}" class="nav-link">Tentang</a>
      <a href="{{ url('/#produk') }}" class="nav-link">Produk</a>
      <a href="{{ route('video-ai.landing') }}" class="nav-link active">Video AI</a>
      @if(!empty($customer))
        <a class="btn btn-sm" href="{{ route('video-ai.account') }}">Akun Saya</a>
      @else
        <a class="btn btn-sm" href="{{ route('video-ai.customer.login') }}">Login</a>
      @endif
    </nav>
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle Menu Navigation" aria-controls="navLinks" aria-expanded="false">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>
</header>

@php
    $status = $order->status;
    $packages = array_merge(config('video-ai.packages', []), config('video-ai.happywan_packages', []));
    $packageName = $packages[$order->package_id]['name']
        ?? (str_starts_with((string) $order->package_id, 'geser') ? 'Pilihan Durasi Sendiri' : 'Video AI');
    $modeLabel = $order->mode === 'batch' ? 'Hemat Antre' : 'Ekspres';
    $resolution = $order->resolution ?? '1080p';
    $statusMap = [
        'menunggu_bayar' => ['Menunggu pembayaran', 'pill-wait'],
        'antre' => ['Lunas — masuk antrean', 'pill-work'],
        'proses' => ['Lunas — video sedang dibuat', 'pill-work'],
        'selesai' => ['Selesai — siap download', 'pill-done'],
        'gagal' => ['Ada kendala', 'pill-fail'],
    ];
    [$statusLabel, $statusClass] = $statusMap[$status] ?? [str_replace('_', ' ', $status), 'pill-work'];
    // Batas bayar dari Midtrans: QRIS/e-wallet 30 menit, VA 24 jam.
    // Order lama sebelum kolom ini ada: anggap QRIS 30 menit.
    $expiresAt = $order->payment_expires_at ?? $order->created_at?->copy()->addMinutes(30);
    $payMethod = $order->payment_method ?? 'qris';
    $payLabel = $order->paymentMethodLabel();
    $isVa = $order->isVirtualAccount();
    $isEwallet = in_array($payMethod, ['gopay', 'shopeepay'], true);
    $bankName = strtoupper((string) ($order->payment_bank ?? ''));
    $stepNow = ['menunggu_bayar' => 1, 'antre' => 2, 'proses' => 2, 'selesai' => 3, 'gagal' => 2][$status] ?? 1;
@endphp

<main>
  <h1>{{ $status === 'menunggu_bayar' ? 'Selesaikan Pembayaran' : 'Lacak Order Kamu' }}</h1>
  <p class="sub">Halo <strong>{{ $order->customer_name }}</strong>, ini halaman order videomu. Simpan kode order di bawah untuk membuka halaman ini lagi kapan saja.</p>

  <div class="grid">
    <div>
      <section class="card">
        <span class="status-pill {{ $statusClass }}"><span class="dot"></span>{{ $statusLabel }}</span>

        <div class="progress" aria-label="Progres order">
          <div class="p-step {{ $stepNow > 1 ? 'done' : 'now' }}">
            <div class="ball">@if($stepNow > 1)<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>@else 1 @endif</div>
            Bayar
          </div>
          <div class="p-step {{ $stepNow > 2 ? 'done' : ($stepNow === 2 ? 'now' : '') }}">
            <div class="ball">@if($stepNow > 2)<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>@else 2 @endif</div>
            Video Dibuat
          </div>
          <div class="p-step {{ $stepNow === 3 ? 'now' : '' }}">
            <div class="ball">3</div>
            Download
          </div>
        </div>

        @if($status === 'menunggu_bayar')
          <div class="qris-head">
            <div class="qris-badge">
              @if($payMethod === 'qris')
                <span class="qris-word"><b>Q</b>RIS</span>
                <span class="qris-scan">Scan untuk bayar</span>
              @elseif($isVa)
                <span class="qris-word">Virtual Account {{ $bankName }}</span>
              @else
                <span class="qris-word">{{ $payLabel }}</span>
                <span class="qris-scan">{{ $order->qris_url ? 'Scan QR atau buka aplikasi' : 'Buka aplikasi untuk bayar' }}</span>
              @endif
            </div>
            @if($expiresAt)
              <div class="countdown" id="countdown" data-expires="{{ $expiresAt->timestamp }}">
                <small>Selesaikan dalam</small>
                <strong id="countdown-text">--:--</strong>
              </div>
            @endif
          </div>

          @if($isVa && ($order->va_number || $order->bill_key))
            <div class="va-box">
              <div class="va-bank">{{ $payLabel }} — Webimanta Solusi Digital</div>
              @if($order->va_number)
                <div class="va-label">Nomor Virtual Account</div>
                <div class="va-number" id="va-number">{{ $order->va_number }}</div>
                <button type="button" class="copy-btn" data-copy="{{ $order->va_number }}">Salin Nomor VA</button>
              @else
                {{-- Mandiri Bill Payment: dua kode --}}
                <div class="va-label">Kode Perusahaan (Biller Code)</div>
                <div class="va-number">{{ $order->biller_code }}</div>
                <button type="button" class="copy-btn" data-copy="{{ $order->biller_code }}">Salin Kode Perusahaan</button>
                <div class="va-label">Kode Bayar (Bill Key)</div>
                <div class="va-number">{{ $order->bill_key }}</div>
                <button type="button" class="copy-btn" data-copy="{{ $order->bill_key }}">Salin Kode Bayar</button>
              @endif
            </div>
            <div class="total">
              <small>Total Bayar (harus persis)</small>
              <strong>Rp{{ number_format($order->price_idr, 0, ',', '.') }}</strong>
            </div>
            <p class="pay-note">Transfer tepat sebesar total di atas sebelum batas waktu habis. Begitu pembayaran masuk, video langsung dibuat otomatis — tidak perlu konfirmasi manual.</p>
          @elseif($order->qris_url || $order->payment_action_url)
            @if($order->qris_url)
              <div class="qr-frame"><span class="qr-corner"></span>
                <img src="{{ $order->qris_url }}" alt="Kode QR {{ $payLabel }} untuk order {{ $order->code }}">
              </div>
            @endif
            <div class="total">
              <small>Total Bayar</small>
              <strong>Rp{{ number_format($order->price_idr, 0, ',', '.') }}</strong>
            </div>
            @if($order->payment_action_url)
              <div class="actions">
                <a class="btn" href="{{ $order->payment_action_url }}">Buka Aplikasi {{ $payLabel }}</a>
              </div>
            @endif
            <p class="pay-note">
              @if($payMethod === 'qris')
                Bayar pakai e-wallet atau m-banking apa saja yang mendukung QRIS.
              @else
                Selesaikan pembayaran di aplikasi {{ $payLabel }}.
              @endif
              Begitu pembayaran masuk, video langsung dibuat otomatis — tidak perlu konfirmasi manual.
            </p>
          @else
            <p class="hero-text" style="margin-top:22px">Instruksi bayar {{ $payLabel }} belum terbit untuk order ini. Hubungi admin dengan kode order di bawah, nanti dibantu.</p>
          @endif

          <div class="actions">
            <button type="button" class="btn" onclick="window.videoAiCheckStatus && window.videoAiCheckStatus(true)">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 3v6h-6"/></svg>
              Cek Status Pembayaran
            </button>
          </div>
          <p class="muted center" style="margin:14px 0 0">Sudah bayar? Halaman ini memperbarui statusnya sendiri, atau tekan tombol di atas.</p>

        @elseif(in_array($status, ['antre', 'proses']))
          <div class="big-icon work"><div class="spinner"></div></div>
          <h2 class="hero-title">Pembayaran Diterima, Video Sedang Dibuat</h2>
          <p class="hero-text">
            @if($order->mode === 'batch')
              Order kamu masuk antrean hemat, estimasi selesai beberapa jam sampai 1x24 jam. Sabar antre, hasil maksimal.
            @else
              Video ekspres kamu sedang diproses, biasanya selesai dalam hitungan menit.
            @endif
            Buka lagi halaman ini dengan kode ordermu untuk download hasilnya.
          </p>
          <div class="actions">
            <button type="button" class="btn" onclick="window.videoAiCheckStatus && window.videoAiCheckStatus(true)">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 3v6h-6"/></svg>
              Cek Status Video
            </button>
          </div>

        @elseif($status === 'selesai')
          <div class="big-icon ok">
            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          </div>
          <h2 class="hero-title">Videomu Sudah Jadi!</h2>
          <p class="hero-text">Hasil video tidak dikirim lewat WhatsApp. Download langsung di sini — bisa diulang kapan saja pakai kode order ini.</p>
          <div class="actions">
            <a class="btn download-btn" href="{{ route('video-ai.download', $order->code) }}">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m7 11 5 5 5-5"/><path d="M4 21h16"/></svg>
              Download Video Sekarang
            </a>
          </div>

        @elseif($status === 'gagal')
          <div class="big-icon fail">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 7v6"/><circle cx="12" cy="17" r="0.5" fill="currentColor"/><circle cx="12" cy="12" r="9.2"/></svg>
          </div>
          <h2 class="hero-title">Ada Kendala Saat Membuat Video</h2>
          <p class="hero-text">Maaf, generate untuk order ini gagal. Hubungi admin dengan kode ordermu, nanti dibantu pengecekan.</p>
          <div class="actions">
            <a class="btn" target="_blank" href="https://wa.me/628563020305?text={{ urlencode('Halo Webimanta, order Video AI saya '.$order->code.' statusnya gagal. Mohon dibantu pengecekan.') }}">Hubungi Admin via WhatsApp</a>
          </div>
        @endif

        <div class="code-box">
          <div>
            <small>Kode Order</small>
            <strong id="order-code">{{ $order->code }}</strong>
          </div>
          <button type="button" class="copy-btn" id="copy-code">Salin Kode</button>
        </div>
      </section>

      @if($status === 'menunggu_bayar')
        <section class="card steps-card">
          <h2>Cara Bayar</h2>
          <ol class="steps">
            @if($isVa)
              <li><span class="step-num">1</span><div><b>Buka m-banking / ATM / internet banking {{ $bankName }}</b><span>Pilih menu Transfer lalu Virtual Account{{ $payMethod === 'va_mandiri' ? ' / Bayar / Multipayment' : '' }}. Bisa juga dari bank lain lewat transfer antarbank ke nomor VA di atas.</span></div></li>
              <li><span class="step-num">2</span><div><b>Masukkan nomor VA di atas</b><span>{{ $payMethod === 'va_mandiri' ? 'Masukkan kode perusahaan lalu kode bayar (bill key).' : 'Tempel nomor Virtual Account yang sudah kamu salin.' }} Pastikan nama penerima Webimanta dan nominalnya <strong>Rp{{ number_format($order->price_idr, 0, ',', '.') }}</strong>, lalu konfirmasi dengan PIN.</span></div></li>
            @elseif($isEwallet)
              <li><span class="step-num">1</span><div><b>Buka aplikasi {{ $payLabel }}</b><span>Tekan tombol Buka Aplikasi di atas{{ $order->qris_url ? ', atau scan kode QR memakai aplikasi '.$payLabel : '' }}.</span></div></li>
              <li><span class="step-num">2</span><div><b>Selesaikan pembayaran</b><span>Pastikan nominalnya <strong>Rp{{ number_format($order->price_idr, 0, ',', '.') }}</strong>, lalu konfirmasi dengan PIN {{ $payLabel }}.</span></div></li>
            @else
              <li><span class="step-num">1</span><div><b>Buka aplikasi pembayaran</b><span>E-wallet atau m-banking apa saja yang punya fitur QRIS.</span></div></li>
              <li><span class="step-num">2</span><div><b>Scan kode QR di atas</b><span>Pastikan nominalnya <strong>Rp{{ number_format($order->price_idr, 0, ',', '.') }}</strong>, lalu selesaikan pembayaran.</span></div></li>
            @endif
            <li><span class="step-num">3</span><div><b>Video langsung dibuat</b><span>Status di halaman ini berubah otomatis. Hasilnya download dari halaman ini juga.</span></div></li>
          </ol>
        </section>
      @endif
    </div>

    <aside>
      <section class="card summary">
        <h2>Ringkasan Order</h2>
        <dl class="rows">
          <div class="row"><dt>Paket</dt><dd>{{ $packageName }}</dd></div>
          <div class="row"><dt>Model</dt><dd>{{ $order->modelLabel() }}</dd></div>
          <div class="row"><dt>Resolusi</dt><dd>{{ $resolution }}</dd></div>
          <div class="row"><dt>Rasio</dt><dd>{{ $order->aspectRatioLabel() }}</dd></div>
          <div class="row"><dt>Durasi</dt><dd>{{ $order->duration_sec }} detik</dd></div>
          <div class="row"><dt>Mode</dt><dd>{{ $modeLabel }}</dd></div>
          <div class="row"><dt>Episode</dt><dd>Episode {{ $order->episode }}</dd></div>
          <div class="row"><dt>Nama</dt><dd>{{ $order->customer_name }}</dd></div>
          <div class="row"><dt>Cara Bayar</dt><dd>{{ $payLabel }}</dd></div>
          <div class="row total-row"><dt>Total</dt><dd>Rp{{ number_format($order->price_idr, 0, ',', '.') }}</dd></div>
        </dl>
      </section>

      <div class="next-ep">
        Mau lanjut cerita? Order lagi dan isi kode <strong>{{ $order->code }}</strong> di kolom
        Sambung Episode — foto episode ini dipakai lagi supaya wajah tokoh tetap sama.
        <div class="actions" style="margin-top:16px">
          <a class="btn-ghost" href="{{ route('video-ai.landing') }}">Buat Video / Episode Berikutnya</a>
        </div>
      </div>
    </aside>
  </div>
</main>

<footer>
  <div class="footer-in">
    <a href="{{ url('/') }}" class="logo" title="Kembali ke Webimanta">
      <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta" class="logo-icon">
      <span class="logo-text">webimanta</span>
    </a>
    <div>
      <a href="https://webimanta.id" target="_blank">webimanta.id</a> ·
      <a href="https://wa.me/628563020305?text=Halo%20Webimanta,%20saya%20ingin%20bertanya%20tentang%20jasa%20Video%20AI." target="_blank">WhatsApp 0856 3020 305</a> ·
      @if(!empty($customer))
        <a href="{{ route('video-ai.account') }}">Akun Saya</a>
      @else
        <a href="{{ route('video-ai.customer.login') }}">Login</a>
      @endif
    </div>
    <div>&copy; 2026 Webimanta Solusi Digital</div>
  </div>
</footer>

<script>
(function () {
  var copyBtn = document.getElementById('copy-code');
  if (copyBtn) {
    copyBtn.addEventListener('click', function () {
      var code = document.getElementById('order-code').textContent.trim();
      function done() {
        copyBtn.textContent = 'Tersalin';
        setTimeout(function () { copyBtn.textContent = 'Salin Kode'; }, 2000);
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(done, done);
      } else {
        var ta = document.createElement('textarea');
        ta.value = code;
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
        done();
      }
    });
  }

  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var value = btn.getAttribute('data-copy');
      var original = btn.textContent;
      function done() {
        btn.textContent = 'Tersalin';
        setTimeout(function () { btn.textContent = original; }, 2000);
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(value).then(done, done);
      } else {
        var ta = document.createElement('textarea');
        ta.value = value;
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
        done();
      }
    });
  });

  var countdown = document.getElementById('countdown');
  if (countdown) {
    var expires = parseInt(countdown.getAttribute('data-expires'), 10) * 1000;
    var text = document.getElementById('countdown-text');
    function tick() {
      var left = Math.floor((expires - Date.now()) / 1000);
      if (left <= 0) {
        text.textContent = '00:00';
        countdown.classList.add('expired');
        countdown.querySelector('small').textContent = 'Batas bayar habis, cek status atau buat order baru';
        return;
      }
      var h = Math.floor(left / 3600), m = Math.floor(left % 3600 / 60), s = left % 60;
      var pad = function (n) { return (n < 10 ? '0' : '') + n; };
      text.textContent = (h > 0 ? pad(h) + ':' : '') + pad(m) + ':' + pad(s);
      setTimeout(tick, 1000);
    }
    tick();
  }

  @if(in_array($status, ['menunggu_bayar', 'antre', 'proses']))
  // Polling status tiap 20 detik ke endpoint yang menanyakan Midtrans
  // langsung, jadi halaman berubah sendiri setelah settlement walau
  // webhook tidak sampai. Bila status berubah, muat ulang tampilan.
  var currentStatus = @json($status);
  var statusUrl = @json(route('video-ai.track.status', $order->code));
  var checking = false;
  window.videoAiCheckStatus = function (manual) {
    if (checking) { return; }
    checking = true;
    fetch(statusUrl, { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        checking = false;
        if (data && data.status && data.status !== currentStatus) {
          location.reload();
        } else if (manual) {
          location.reload();
        }
      })
      .catch(function () {
        checking = false;
        if (manual) { location.reload(); }
      });
  };
  setInterval(function () {
    if (!document.hidden) { window.videoAiCheckStatus(false); }
  }, 20000);
  @endif
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Mobile Menu Toggle (sama seperti homepage)
  const menuToggle = document.getElementById('menuToggle');
  const navLinks = document.getElementById('navLinks');
  if (menuToggle && navLinks) {
    menuToggle.addEventListener('click', function() {
      const open = navLinks.classList.toggle('active');
      menuToggle.classList.toggle('active', open);
      menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    navLinks.querySelectorAll('a').forEach(function(link) {
      link.addEventListener('click', function() {
        menuToggle.classList.remove('active');
        navLinks.classList.remove('active');
        menuToggle.setAttribute('aria-expanded', 'false');
      });
    });
    window.addEventListener('resize', function() {
      if (window.innerWidth > 768) {
        menuToggle.classList.remove('active');
        navLinks.classList.remove('active');
        menuToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }
});
</script>
</body>
</html>
