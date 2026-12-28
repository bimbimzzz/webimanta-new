<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
<title>Lacak &amp; Download {{ $order->code }}</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:Inter,system-ui,sans-serif;background:#f8fafc;color:#0f172a}
main{max-width:720px;margin:auto;padding:24px 20px}
h1{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;letter-spacing:-.02em;font-size:clamp(30px,6vw,48px)}
.card{background:#fff;border:1px solid #e2e8f0;border-radius:24px;box-shadow:0 10px 30px rgba(15,23,42,.08);padding:26px}
.btn{display:inline-block;background:linear-gradient(90deg,#004aad,#00a8cc);border:0;border-radius:999px;padding:14px 28px;font-weight:700;color:#fff;text-decoration:none;box-shadow:0 8px 20px rgba(0,168,204,.30)}
button{background:#fff;border:1.5px solid #bcd7f5;color:#004aad;border-radius:999px;padding:12px 22px;font:inherit;font-weight:800;cursor:pointer}
.muted{color:#64748b}
header{background:rgba(255,255,255,.85);backdrop-filter:blur(12px);border-bottom:1px solid rgba(226,232,240,.8);position:sticky;top:0;z-index:20}
.header-in{max-width:1140px;margin:auto;padding:12px 20px;display:flex;justify-content:space-between;align-items:center;gap:16px}
.logo{display:inline-flex;align-items:center;gap:10px;text-decoration:none}
.logo-icon{width:40px;height:40px}
.logo-text{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;font-size:1.35rem;color:#004aad}
.nav{display:flex;gap:26px;align-items:center;font-family:"Plus Jakarta Sans",sans-serif;font-weight:500;font-size:.95rem}
.nav a{text-decoration:none;color:#1e293b}
.nav a:hover{color:#004aad}
.nav a.active{color:#004aad;font-weight:800}
footer{margin-top:60px;background:#090d16;color:#cbd5e1}
.footer-in{max-width:1140px;margin:auto;padding:34px 20px;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;font-size:14px}
footer .logo-text{color:#fff}
footer a{color:#cbd5e1;text-decoration:none}
footer a:hover{color:#00a8cc}
@media (max-width:860px){.nav a:not(.active){display:none}}
</style>
</head>
<body>
<header>
  <div class="header-in">
    <a href="{{ url('/') }}" class="logo" title="Kembali ke Webimanta">
      <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta" class="logo-icon">
      <span class="logo-text">webimanta</span>
    </a>
    <nav class="nav">
      <a href="{{ url('/#tentang') }}">Tentang</a>
      <a href="{{ url('/#produk') }}">Produk</a>
      <a href="{{ url('/#jasa-web') }}">Jasa Web</a>
      <a href="{{ url('/#keunggulan') }}">Keunggulan</a>
      <a href="{{ url('/#kontak') }}">Kontak</a>
      <a href="{{ route('video-ai.landing') }}" class="active">Video AI</a>
      <a href="{{ url('/') }}">← Kembali ke Webimanta</a>
    </nav>
  </div>
</header>
<main>
  <h1>Order {{ $order->code }}</h1>
  <div class="card">
    <p><strong>{{ $order->customer_name }}</strong> · Episode {{ $order->episode }} · {{ $order->duration_sec }} detik ·
       {{ $order->mode === 'batch' ? 'Hemat Antre' : 'Ekspres' }} · Rp{{ number_format($order->price_idr, 0, ',', '.') }}</p>
    <p>Status: <strong>{{ str_replace('_', ' ', $order->status) }}</strong></p>

    @if($order->status === 'menunggu_bayar')
      @if($order->qris_url)
        <p>Bayar pakai QRIS ini (e-wallet / m-banking apa saja). Begitu pembayaran masuk, generate langsung jalan otomatis.</p>
        <p><img src="{{ $order->qris_url }}" alt="QRIS" style="max-width:280px;width:100%"></p>
      @else
        <p class="muted">QRIS belum terbit. Hubungi admin dengan kode order ini.</p>
      @endif
    @elseif(in_array($order->status, ['antre', 'proses']))
      <p>Video sedang dibuat{{ $order->mode === 'batch' ? ' (antre, estimasi beberapa jam s.d. 1x24 jam)' : '' }}.
         Simpan kode order ini dan buka lagi halaman ini untuk download.</p>
    @elseif($order->status === 'selesai')
      <p>Hasil video tidak dikirim lewat WhatsApp. Download langsung di sini, bisa diulang kapan saja pakai kode order ini.</p>
      <p><a class="btn" href="{{ route('video-ai.download', $order->code) }}">Download Video Sekarang</a></p>
    @elseif($order->status === 'gagal')
      <p>Generate gagal. Kamu masih punya garansi ulang 1x gratis.</p>
    @endif

    @if($order->paid_at && ! $order->retry_used && in_array($order->status, ['selesai', 'gagal']))
      <form method="POST" action="{{ route('video-ai.retry', $order->code) }}">
        @csrf
        <button type="submit">Generate Ulang Gratis 1x</button>
      </form>
    @endif

    <p class="muted">Mau lanjut cerita? Order lagi dan isi kode <strong>{{ $order->code }}</strong> di kolom
       Sambung Episode — foto episode ini dipakai lagi supaya wajah tokoh tetap sama.</p>
    <p><a href="{{ route('video-ai.landing') }}">← Buat video / episode berikutnya</a></p>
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
      <a href="{{ url('/') }}">← Kembali ke Webimanta</a>
    </div>
    <div>&copy; 2026 Webimanta Solusi Digital</div>
  </div>
</footer>
</body>
</html>
