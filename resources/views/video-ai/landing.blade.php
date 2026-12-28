<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('video-ai.brand') }} — Jasa Generate Video AI</title>
<meta name="description" content="Upload foto, pilih cerita drama, bayar QRIS, Virtual Account, atau e-wallet, video AI 1080p dibuatkan otomatis. Hasil download langsung dari web.">
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --ink:#0f172a; --muted:#64748b; --line:#e2e8f0; --bg:#f8fafc; --card:#ffffff;
  --brand:#004aad; --brand2:#00a8cc; --accent:#f59e0b; --ok:#16a34a;
  --radius:20px; --shadow:0 10px 30px rgba(15,23,42,.08);
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;font-family:Inter,system-ui,-apple-system,sans-serif;color:var(--ink);background:var(--bg);line-height:1.55}
h1,h2,h3,.logo,.price{font-family:"Plus Jakarta Sans",Inter,sans-serif;letter-spacing:-.02em}
a{color:inherit}
.wrap{width:100%;max-width:1200px;margin:0 auto;padding:0 1.5rem}

/* Header Webimanta */
header{position:sticky;top:0;z-index:20;background:rgba(255,255,255,.85);backdrop-filter:blur(12px);border-bottom:1px solid rgba(226,232,240,.8)}
.header-in{display:flex;justify-content:space-between;align-items:center;gap:16px;padding-top:12px;padding-bottom:12px}
.logo{display:inline-flex;align-items:center;gap:10px;text-decoration:none}
.logo-icon{width:40px;height:40px}
.logo-text{font-family:"Plus Jakarta Sans",Inter,sans-serif;font-weight:800;font-size:1.35rem;color:#004aad;letter-spacing:-.02em}
.logo-sub{font-size:12px;font-weight:700;color:#64748b;border-left:1px solid var(--line);padding-left:10px}
.nav{display:flex;gap:2.25rem;align-items:center;font-family:"Plus Jakarta Sans",Inter,sans-serif;font-weight:500;font-size:.95rem}
.nav a{text-decoration:none;color:#1e293b}
.nav a:hover{color:#00a8cc}
.menu-toggle{display:none;background:none;border:none;cursor:pointer;padding:0}
.menu-toggle span{display:block;width:25px;height:3px;background-color:#004aad;margin:5px 0;transition:all .3s cubic-bezier(.4,0,.2,1)}
.nav-link{position:relative;padding:.5rem 0}
.nav-link::after{content:'';position:absolute;bottom:0;left:0;width:0;height:2px;background-color:#00a8cc;transition:all .3s cubic-bezier(.4,0,.2,1)}
.nav-link:hover::after,.nav-link.active::after{width:100%}

.nav a.active{color:#004aad;font-weight:800}
.nav a.tanya{color:#26a5e4;font-weight:700}
.btn{display:inline-block;background:linear-gradient(90deg,var(--brand),var(--brand2));color:#fff!important;text-decoration:none;
  border:0;border-radius:999px;padding:13px 26px;font:inherit;font-weight:700;cursor:pointer;box-shadow:0 8px 20px rgba(0,168,204,.30)}
.btn:hover{filter:brightness(1.07)}
.btn-ghost{background:#fff;color:var(--ink)!important;border:1px solid var(--line);box-shadow:none}
.btn-sm{padding:10px 20px}

/* Hero */
.hero{background:radial-gradient(900px 420px at 15% -10%,#004aad 0,transparent 60%),radial-gradient(800px 400px at 90% 0,#00a8cc 0,transparent 55%),linear-gradient(135deg,#090d16,#002d5b);color:#fff}
.hero-in{padding-top:64px;padding-bottom:56px;text-align:center}
.pill{display:inline-block;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25);border-radius:999px;padding:6px 14px;font-size:13px;font-weight:600}
.hero h1{font-size:clamp(34px,6vw,60px);line-height:1.05;margin:18px auto 14px;max-width:820px;font-weight:800}
.hero h1 .grad{background:linear-gradient(90deg,#fbbf24,#f472b6);-webkit-background-clip:text;background-clip:text;color:transparent}
.hero h1 .sub{display:block;font-size:clamp(24px,4vw,40px);line-height:1.15;margin-top:12px}
.hero p{color:#cbd5e1;font-size:18px;max-width:680px;margin:0 auto 26px}
.hero-cta{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.trust{display:flex;gap:10px 28px;justify-content:center;flex-wrap:wrap;margin-top:28px;color:#e2e8f0;font-size:14px;font-weight:600}
.trust span::before{content:"✓ ";color:#4ade80;font-weight:800}
.hero-posters{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin:34px auto 4px;max-width:980px}
.hero-posters figure{margin:0;position:relative;border-radius:18px;overflow:hidden;box-shadow:0 18px 42px rgba(0,0,0,.38);border:1px solid rgba(255,255,255,.22)}
.hero-posters img{display:block;width:100%;aspect-ratio:4/3;object-fit:cover}
.hero-posters figcaption{position:absolute;left:10px;bottom:10px;background:rgba(15,23,42,.78);color:#fff;font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;font-size:13px;border-radius:999px;padding:5px 12px}

/* Sections */
section{padding:52px 0 8px}
.sec-head{text-align:center;max-width:680px;margin:0 auto 28px}
.sec-head h2{font-size:clamp(26px,4vw,38px);margin:0 0 8px;font-weight:800}
.sec-head p{color:var(--muted);margin:0}
.eyebrow{color:var(--brand);font-weight:800;font-size:13px;text-transform:uppercase;letter-spacing:.12em}

/* Template cards */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px}
.tcard{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);padding:0;overflow:hidden;cursor:pointer;box-shadow:var(--shadow);transition:.15s}
.tcard:hover{transform:translateY(-3px);border-color:#bcd7f5}
.tcard.selected{border:2px solid var(--brand);box-shadow:0 12px 28px rgba(0,74,173,.18)}
.tcard .poster{display:block;width:100%;aspect-ratio:4/3;object-fit:cover;background:#002d5b}
.tcard .tbody{padding:18px 20px 20px}
.tcard .tag{display:inline-block;background:#e6f6fa;color:var(--brand);font-size:12px;font-weight:700;border-radius:999px;padding:3px 10px;margin-bottom:10px}
.tcard .hook{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;font-size:19px;line-height:1.25}
.tcard .name{color:var(--muted);font-size:14px;margin-top:6px}

/* Pricing */
.pricing{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px;align-items:stretch}
.pcard{position:relative;background:var(--card);border:1px solid var(--line);border-radius:24px;padding:26px 24px;box-shadow:var(--shadow);cursor:pointer;transition:.15s;display:flex;flex-direction:column}
.pcard:hover{transform:translateY(-3px)}
.pcard.selected{border:2px solid var(--brand)}
.pcard.popular{border:2px solid var(--brand);background:linear-gradient(180deg,#e6f6fa,#fff 55%)}
.badge{position:absolute;top:-14px;left:50%;transform:translateX(-50%);background:linear-gradient(90deg,var(--brand),var(--brand2));color:#fff;
  font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;border-radius:999px;padding:6px 16px;white-space:nowrap;box-shadow:0 6px 16px rgba(0,74,173,.35)}
.pname{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;font-size:20px}
.pmode{color:var(--muted);font-size:14px;margin:2px 0 14px}
.price{font-size:38px;font-weight:800;line-height:1}
.price small{font-size:14px;color:var(--muted);font-weight:600}
.pnote{color:var(--muted);font-size:14px;margin:10px 0 16px}
.feats{list-style:none;margin:0 0 22px;padding:16px 0 0;border-top:1px solid var(--line);display:grid;gap:9px;font-size:14.5px}
.feats li::before{content:"✓";color:var(--ok);font-weight:800;margin-right:9px}
.feats li.off{color:#94a3b8}
.feats li.off::before{content:"—";color:#cbd5e1}
.pcard .btn{margin-top:auto;text-align:center;width:100%}
.pcard:not(.popular) .btn{background:#fff;color:var(--brand)!important;border:1.5px solid #bcd7f5;box-shadow:none}
.pay-note{text-align:center;color:var(--muted);font-size:14px;margin-top:18px}

/* Steps */
.steps{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}
.step{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);padding:22px;box-shadow:var(--shadow)}
.step .num{width:38px;height:38px;border-radius:12px;background:#e6f6fa;color:var(--brand);font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;
  display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px}
.step h3{margin:0 0 6px;font-size:17px}
.step p{margin:0;color:var(--muted);font-size:14.5px}

/* Compare table */
.table-box{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow);overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:640px;font-size:14.5px}
th,td{padding:14px 16px;text-align:left;border-bottom:1px solid var(--line)}
th{font-family:"Plus Jakarta Sans",sans-serif}
td.yes{color:var(--ok);font-weight:800}
td.no{color:#cbd5e1}
tr:last-child td{border-bottom:0}

/* Order form */
.order-grid{display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start}
form.order{background:var(--card);border:1px solid var(--line);border-radius:24px;box-shadow:var(--shadow);padding:26px}
label{font-weight:700;display:block;margin:18px 0 7px;font-size:15px}
label:first-of-type{margin-top:0}
input[type=text],input[type=tel],textarea,select{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font:inherit;background:#fff}
input:focus,textarea:focus,select:focus{outline:2px solid #bcd7f5;border-color:var(--brand)}
input[type=range]{width:100%;accent-color:var(--brand);height:36px}
.note{color:var(--muted);font-size:13.5px}
.settings-box{border:1.5px solid var(--line);border-radius:18px;padding:6px 18px 18px;margin-top:18px;background:#f8fafc}
.settings-box label:first-of-type{margin-top:14px}
.choice-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-top:4px}
.choice-grid.res-grid{grid-template-columns:repeat(3,1fr)}
.choice-grid.pay-grid{grid-template-columns:repeat(4,1fr)}
.pay-group{font-weight:800;color:var(--brand);margin:16px 0 2px;font-size:13px;letter-spacing:.04em;text-transform:uppercase}
.choice{position:relative;display:flex;flex-direction:column;align-items:center;gap:7px;border:1.5px solid var(--line);border-radius:14px;
  padding:14px 8px 11px;background:#fff;cursor:pointer;font-weight:700;font-size:14px;margin:0;text-align:center;transition:border-color .15s,background .15s}
.choice small{color:var(--muted);font-weight:600;font-size:12px;line-height:1.25}
.choice input{position:absolute;opacity:0;pointer-events:none}
.choice:has(input:checked){border-color:var(--brand);background:#e6f6fa;box-shadow:0 0 0 2px #bcd7f5 inset}
.choice:has(input:disabled){opacity:.45;cursor:not-allowed}
.ratio-icon{display:block;border:2.5px solid var(--brand);border-radius:5px;background:linear-gradient(135deg,#dbeafe,#e6f6fa)}
.ratio-16-9{width:46px;height:26px}
.ratio-9-16{width:26px;height:46px}
.ratio-1-1{width:36px;height:36px}
.ratio-4-3{width:44px;height:33px}
@media (max-width:560px){.choice-grid{grid-template-columns:repeat(2,1fr)}.choice-grid.res-grid{grid-template-columns:repeat(3,1fr)}.choice-grid.pay-grid{grid-template-columns:repeat(2,1fr)}}
.slots{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px}
.slot{border:1.5px dashed #cbd5e1;border-radius:14px;padding:11px;font-size:13px;font-weight:600;background:#f8fafc}
.slot input{width:100%;margin-top:7px;font-size:12px}
.slot input[type=text]{padding:8px 10px;border:1.5px solid var(--line);border-radius:9px;font-size:13px}
.slot-preview{width:100%;height:92px;object-fit:cover;border-radius:10px;margin-top:8px;display:none}
.slot.filled{border-style:solid;border-color:#9fc8ee;background:#e6f6fa}
.prompt-preview{background:#0b1220;color:#dbeafe;border-radius:14px;padding:14px 16px;font-size:13.5px;white-space:pre-wrap;word-break:break-word;max-height:220px;overflow:auto}
.audio-box{border:1.5px dashed #9fc8ee;border-radius:14px;padding:14px;background:#e6f6fa}
.audio-box input[type=file]{width:100%;font-size:14px}
.check{display:flex;gap:10px;align-items:flex-start;font-weight:600;font-size:14px;margin-top:12px}
.check input{margin-top:3px;width:18px;height:18px;accent-color:var(--brand)}
.check[hidden]{display:none}
.err{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;border-radius:12px;padding:13px 16px;font-weight:600;margin-bottom:16px}
.summary{position:sticky;top:86px;background:linear-gradient(180deg,#002d5b,#090d16);color:#fff;border-radius:24px;padding:24px;box-shadow:var(--shadow)}
.summary h3{margin:0 0 14px;font-size:18px}
.sum-row{display:flex;justify-content:space-between;gap:14px;padding:9px 0;border-bottom:1px solid rgba(255,255,255,.14);font-size:14.5px}
.sum-row span:first-child{color:#cbd5e1}
.sum-total{display:flex;justify-content:space-between;align-items:baseline;padding:16px 0 4px}
.sum-total .price{font-size:32px}
.summary .btn{width:100%;margin-top:16px;text-align:center}
.summary .note{color:#7dd3e8}

/* FAQ */
.faq{max-width:820px;margin:auto;display:grid;gap:12px}
details{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:18px 20px;box-shadow:var(--shadow)}
summary{font-family:"Plus Jakarta Sans",sans-serif;font-weight:700;cursor:pointer}
details p{color:var(--muted);margin:10px 0 0}

/* Footer Webimanta */
footer{margin-top:60px;background:#090d16;color:#cbd5e1}
.footer-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:36px;padding:52px 0 34px}
.footer .logo-text{color:#fff}
.footer-desc{color:#94a3b8;font-size:14.5px;max-width:340px;margin:14px 0 0}
.footer-title{font-family:"Plus Jakarta Sans",Inter,sans-serif;color:#fff;font-size:16px;margin:4px 0 16px}
.footer-links{list-style:none;margin:0;padding:0;display:grid;gap:11px;font-size:14.5px}
.footer-links a{color:#cbd5e1;text-decoration:none}
.footer-links a:hover{color:#00a8cc}
.footer-bottom{border-top:1px solid rgba(255,255,255,.08);padding:22px 0 96px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;font-size:13.5px;color:rgba(255,255,255,.45)}
.footer-bottom a{color:rgba(255,255,255,.6);text-decoration:none}
.footer-bottom a:hover{color:#00a8cc}
.footer-bottom-links{display:flex;gap:22px}
.sticky-cta{display:none}
@@media (max-width:860px){
  .hero-posters{grid-template-columns:repeat(2,1fr)}
  .order-grid{grid-template-columns:1fr}
  .summary{position:static}
  .footer-grid{grid-template-columns:1fr}
  .logo-sub{display:none}
  .sticky-cta{display:block;position:fixed;left:1.25rem;right:1.25rem;bottom:14px;z-index:30;text-align:center}
  .sticky-cta .btn{display:block;width:100%;padding:16px}
}
@@media (max-width:768px){
  .header-in{height:70px;padding-top:0;padding-bottom:0}
  .nav{position:fixed;top:70px;left:-100%;width:100%;height:calc(100vh - 70px);height:calc(100dvh - 70px);background-color:#fff;flex-direction:column;justify-content:flex-start;align-items:center;padding-top:3rem;gap:2rem;transition:all .3s cubic-bezier(.4,0,.2,1);box-shadow:0 10px 30px rgba(15,23,42,.12);z-index:20}
  .nav.active{left:0}
  .menu-toggle{display:block}
  .menu-toggle.active span:nth-child(1){transform:rotate(45deg) translate(6px,6px)}
  .menu-toggle.active span:nth-child(2){opacity:0}
  .menu-toggle.active span:nth-child(3){transform:rotate(-45deg) translate(5px,-5px)}
}
@@media (max-width:576px){
  .wrap{padding:0 1.25rem}
}
</style>
</head>
<body>

<header>
  <div class="wrap header-in">
    <a href="{{ url('/') }}" class="logo" title="Kembali ke Webimanta">
      <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta" class="logo-icon">
      <span class="logo-text">webimanta</span>
      <span class="logo-sub">{{ config('video-ai.brand') }}</span>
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

<div class="hero">
  <div class="wrap hero-in">
    <span class="pill">Jasa Generate Video AI · Kualitas 1080p</span>
    <h1>Video AI 1080p cuma <span class="grad">Rp1.833 per detik!</span><span class="sub">Kamu bisa buat video dramamu sendiri</span></h1>
    <p>Upload foto, pilih cerita, bayar QRIS, Virtual Account, atau e-wallet — video dibuatkan otomatis. Sabar antre, hasil maksimal, cuma Rp55 ribu untuk 30 detik penuh suara. Hasil download langsung dari web ini.</p>
    <div class="hero-cta">
      <a class="btn" href="#order">Buat Video Sekarang</a>
      <a class="btn btn-ghost" href="#paket">Lihat Paket &amp; Harga</a>
    </div>
    <div class="trust">
      <span>Bayar QRIS, Virtual Account bank, GoPay, ShopeePay</span>
      <span>Tanpa langganan, bayar per video</span>
    </div>
    <div class="hero-posters" aria-label="Contoh poster cerita drama">
      <figure><img src="{{ asset('images/video-ai/drama-cinta.svg') }}" alt="Poster Drama Cinta"><figcaption>Drama Cinta</figcaption></figure>
      <figure><img src="{{ asset('images/video-ai/drama-ceo.svg') }}" alt="Poster Drama CEO"><figcaption>Drama CEO</figcaption></figure>
      <figure><img src="{{ asset('images/video-ai/drama-keluarga.svg') }}" alt="Poster Drama Keluarga"><figcaption>Drama Keluarga</figcaption></figure>
      <figure><img src="{{ asset('images/video-ai/cerita-bersambung.svg') }}" alt="Poster Cerita Bersambung"><figcaption>Cerita Bersambung</figcaption></figure>
    </div>
  </div>
</div>

<section id="cerita">
  <div class="wrap">
    <div class="sec-head">
      <div class="eyebrow">Template Siap Klik</div>
      <h2>Pilih cerita clickbait-nya</h2>
      <p>Tidak perlu pintar bikin prompt. Klik cerita yang kamu suka, sisanya kami yang racik.</p>
    </div>
    <div class="grid" id="templates">
      @foreach($templates as $id => $t)
        <div class="tcard" data-template="{{ $id }}" data-name="{{ $t['name'] }}" data-prompt="{{ $t['prompt'] }}">
          <img class="poster" src="{{ asset('images/video-ai/' . $id . '.svg') }}" alt="Poster {{ $t['name'] }}" loading="lazy">
          <div class="tbody">
            <span class="tag">{{ $t['name'] }}</span>
            <div class="hook">{{ $t['hook'] }}</div>
            <div class="name">Klik untuk pakai cerita ini</div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section id="paket">
  <div class="wrap">
    <div class="sec-head">
      <div class="eyebrow">Paket &amp; Harga</div>
      <h2>Murah karena sabar, cepat kalau mau ekspres</h2>
      <p>Semua paket hasil video 1080p, download dari web. Tanpa langganan.</p>
    </div>

    <div class="pricing" id="packages">
      @foreach($packages as $id => $p)
        <div class="pcard {{ $id === 'hemat' ? 'popular' : '' }}" data-package="{{ $id }}" data-name="{{ $p['name'] }}"
             data-price="{{ $p['price_idr'] }}" data-duration="{{ $p['duration_sec'] }}" data-mode="{{ $p['mode'] }}">
          @if($id === 'hemat')<div class="badge">Paling Laris</div>@endif
          @if($id === 'standar')<div class="badge">Paket Utama</div>@endif
          <div class="pname">{{ $p['name'] }}</div>
          <div class="pmode">{{ $p['duration_sec'] }} detik · {{ $p['mode'] === 'batch' ? 'Hemat Antre' : 'Ekspres' }}</div>
          <div class="price">Rp{{ number_format($p['price_idr'], 0, ',', '.') }} <small>/ video</small></div>
          <p class="pnote">{{ $p['note'] }}</p>
          <ul class="feats">
            <li>Video {{ $p['duration_sec'] }} detik kualitas 1080p</li>
            <li>Maks 9 foto referensi</li>
            <li>Template drama clickbait</li>
            <li>Sambung Episode, wajah tetap sama</li>
            <li>Download hasil dari web</li>
            @if($p['mode'] === 'batch')
              <li class="off">Jadi dalam hitungan menit</li>
            @else
              <li>Jadi dalam hitungan menit</li>
            @endif
          </ul>
          <a class="btn" href="#order">Pilih {{ $p['name'] }}</a>
        </div>
      @endforeach
    </div>
    <p class="pay-note">Pembayaran via Midtrans — QRIS, Virtual Account BCA/BNI/BRI/Mandiri/Permata, GoPay, dan ShopeePay. Begitu pembayaran masuk, generate langsung jalan otomatis.</p>
  </div>
</section>

<section id="paket-happywan">
  <div class="wrap">
    <div class="sec-head">
      <div class="eyebrow">Model Premium</div>
      <h2>HappyWan: dialog lebih rapi, sampai 45 detik</h2>
      <p>Pilihan premium di samping MAGI-2. Wajah dari foto referensi tetap konsisten, sekali buat langsung 45 detik penuh, cerita mengalir tanpa putus.</p>
    </div>
    <div class="pricing" id="packages-happywan">
      @foreach($happywanPackages as $id => $p)
        <div class="pcard {{ $id === 'hw-jernih' ? 'popular' : '' }}" data-package="{{ $id }}" data-name="{{ $p['name'] }}"
             data-price="{{ $p['price_idr'] }}" data-duration="{{ $p['duration_sec'] }}" data-mode="realtime"
             data-model="happywan" data-resolution="{{ $p['resolution'] }}">
          @if($id === 'hw-jernih')<div class="badge">Premium Favorit</div>@endif
          <div class="pname">{{ $p['name'] }}</div>
          <div class="pmode">{{ $p['duration_sec'] }} detik · HappyWan {{ $p['resolution'] }}</div>
          <div class="price">Rp{{ number_format($p['price_idr'], 0, ',', '.') }} <small>/ video</small></div>
          <p class="pnote">{{ $p['note'] }}</p>
          <ul class="feats">
            <li>Video {{ $p['duration_sec'] }} detik kualitas {{ $p['resolution'] }}</li>
            <li>Dialog rapi, wajah konsisten dari foto</li>
            <li>Maks 9 foto referensi + nama karakter</li>
            <li>Sambung Episode, wajah tetap sama</li>
            <li>Download hasil dari web</li>
          </ul>
          <a class="btn" href="#order">Pilih {{ $p['name'] }}</a>
        </div>
      @endforeach
    </div>
    <p class="pay-note">MAGI-2 tetap pilihan utama paling hemat 1080p. HappyWan untuk yang mau durasi lebih panjang dan dialog premium.</p>
  </div>
</section>

<section id="cara">
  <div class="wrap">
    <div class="sec-head">
      <div class="eyebrow">Cara Order</div>
      <h2>Empat langkah, video jadi</h2>
    </div>
    <div class="steps">
      <div class="step"><div class="num">1</div><h3>Pilih cerita &amp; paket</h3><p>Klik template drama atau tulis ceritamu sendiri, lalu pilih durasi dan paket.</p></div>
      <div class="step"><div class="num">2</div><h3>Upload foto referensi</h3><p>Maks 9 foto berlabel: pemeran, pasangan, lokasi, kostum, sampai suasana.</p></div>
      <div class="step"><div class="num">3</div><h3>Bayar</h3><p>Pilih QRIS, Virtual Account bank, GoPay, atau ShopeePay. Generate langsung jalan setelah bayar.</p></div>
      <div class="step"><div class="num">4</div><h3>Download dari web</h3><p>Simpan kode ordermu. Hasil video di-download dari web, bisa diulang kapan saja.</p></div>
    </div>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="sec-head">
      <div class="eyebrow">Perbandingan</div>
      <h2>Antre atau ekspres?</h2>
      <p>Hasil videonya sama persis. Bedanya cuma kecepatan dan harga.</p>
    </div>
    <div class="table-box">
      <table>
        <tr><th>Fitur</th><th>Hemat Antre</th><th>Ekspres</th></tr>
        <tr><td>Harga 30 detik</td><td><strong>Rp55.000</strong></td><td><strong>Rp89.000</strong></td></tr>
        <tr><td>Kecepatan</td><td>Antre, beberapa jam s.d. 1x24 jam</td><td>Hitungan menit</td></tr>
        <tr><td>Kualitas 1080p</td><td class="yes">✓</td><td class="yes">✓</td></tr>
        <tr><td>Maks 9 foto referensi</td><td class="yes">✓</td><td class="yes">✓</td></tr>
        <tr><td>Template drama clickbait</td><td class="yes">✓</td><td class="yes">✓</td></tr>
        <tr><td>Sambung Episode</td><td class="yes">✓</td><td class="yes">✓</td></tr>
        <tr><td>Download hasil dari web</td><td class="yes">✓</td><td class="yes">✓</td></tr>
      </table>
    </div>
  </div>
</section>

<section id="order">
  <div class="wrap">
    <div class="sec-head">
      <div class="eyebrow">Order</div>
      <h2>Buat video kamu sekarang</h2>
      <p>Isi form di bawah, pilih cara bayar, video langsung dibuatkan.</p>
    </div>

    @if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif

    <div class="order-grid">
      <form class="order" method="POST" action="{{ route('video-ai.store') }}" enctype="multipart/form-data" id="orderForm">
        @csrf
        <input type="hidden" name="template_id" id="template_id" value="drama-cinta">
        <input type="hidden" name="package_id" id="package_id" value="hemat">

        <label>Nama kamu</label>
        <input type="text" name="customer_name" required maxlength="60" placeholder="Nama panggilan saja cukup" value="{{ $customer->name ?? old('customer_name') }}">
        <label>Nomor WhatsApp (dianjurkan, untuk notifikasi sudah bayar &amp; video jadi)</label>
        <input type="tel" name="whatsapp" maxlength="20" placeholder="08xxxxxxxxxx" autocomplete="tel" value="{{ isset($customer) && $customer && $customer->whatsapp ? '0'.substr($customer->whatsapp, 2) : old('whatsapp') }}">
        <p class="note">Isi nomor WA aktifmu, nanti kami kabari lewat WhatsApp begitu pembayaran diterima dan saat videomu selesai. Videonya tetap di-download dari web ini.</p>
        <label>Tambahan cerita (opsional)</label>
        <textarea name="prompt" rows="3" maxlength="2000" placeholder="Mis. tokohnya memakai kebaya merah, latar stasiun malam hari"></textarea>

        <div class="settings-box">
          <label>Pilih model</label>
          <select name="model" id="model">
            <option value="magi-2">MAGI-2 — utama, 1080p paling hemat, maks 30 detik</option>
            <option value="happywan">HappyWan — premium, dialog rapi, maks 45 detik</option>
          </select>

          <label>Resolusi</label>
          <div class="choice-grid res-grid" id="resolutionChoices">
            @foreach($resolutions as $res)
              <label class="choice">
                <input type="radio" name="resolution" value="{{ $res }}" @checked($res === '1080p')>
                <span>{{ $res }}</span>
                <small>{{ $res === '480p' ? 'Paling hemat' : ($res === '720p' ? 'Jernih' : 'Full HD') }}</small>
              </label>
            @endforeach
          </div>
          <p class="note" id="resolutionNote">MAGI-2 selalu 1080p, resolusi mengikuti model. Pilih HappyWan untuk resolusi 480p/720p/1080p.</p>

          <label>Ukuran / rasio video</label>
          <div class="choice-grid" id="aspectChoices">
            @foreach($aspectRatios as $ratio => $ratioLabel)
              <label class="choice">
                <input type="radio" name="aspect_ratio" value="{{ $ratio }}" @checked($ratio === $defaultAspectRatio)>
                <span class="ratio-icon ratio-{{ str_replace(':', '-', $ratio) }}" aria-hidden="true"></span>
                <span>{{ $ratio }}</span>
                <small>{{ $ratioLabel }}</small>
              </label>
            @endforeach
          </div>

          <label>Atau geser durasi sendiri: <span id="durLabel">30</span> detik — <span id="durPrice">Rp55.000</span></label>
          <input type="range" id="duration" name="duration_sec" min="{{ $slider['min_sec'] }}" max="{{ $slider['max_sec'] }}" value="30">
          <label>Jalur</label>
          <select name="mode" id="mode">
            <option value="batch">Hemat Antre (beberapa jam s.d. 1x24 jam)</option>
            <option value="realtime">Ekspres (hitungan menit)</option>
          </select>
          <p class="note">Menggeser durasi memakai harga geseran; memilih kartu paket memakai harga paket. MAGI-2 di 30 detik antre Rp55.000; HappyWan harga mengikuti durasi &amp; resolusi (30 detik 720p = Rp90.000). Rasio tidak mengubah harga.</p>
        </div>

        <label>Foto referensi (maks 9) — <span id="photoCount">0</span>/9</label>
        <p class="note">Tiap slot adalah satu karakter. Isi nama karakternya supaya jelas gambar mana yang sedang bicara: peran utama bicara adalah karakter pada gambar tersebut.</p>
        <div class="slots">
          @foreach($photoSlots as $i => $slot)
            <div class="slot">Karakter {{ $i + 1 }} — {{ $slot }}
              <img class="slot-preview" alt="Pratinjau foto {{ $slot }}">
              <input type="file" name="photos[{{ $i }}]" accept="image/*" class="photo" data-slot="{{ $slot }}">
              <input type="text" name="character_names[{{ $i }}]" class="char-name" data-slot="{{ $slot }}" maxlength="40" placeholder="Nama karakter, mis. Sari">
            </div>
          @endforeach
        </div>
        <label>Pratinjau prompt gabungan (yang dikirim ke model)</label>
        <div class="prompt-preview" id="promptPreview">Upload foto dan isi nama karakter, pemetaan gambar ke karakter akan muncul di sini.</div>
        <p class="note">Hanya foto sendiri atau yang ada izinnya. Konten dewasa, kekerasan, dan penipuan dilarang; order seperti itu hangus tanpa refund.</p>

        <label>Audio referensi kamu sendiri (opsional)</label>
        <div class="audio-box">
          <input type="file" name="audio" id="audio" accept=".mp3,.wav,audio/mpeg,audio/wav,audio/x-wav">
          <p class="note">Format MP3 atau WAV, maks 10 MB, disarankan maks 30 detik mengikuti durasi klip. Audio ini dikirim sebagai referensi suara/musik saat video dibuat.</p>
          <label class="check" id="audioRightsWrap" hidden><input type="checkbox" name="audio_rights" id="audio_rights" value="1" disabled>
            <span>Saya menyatakan audio ini milik saya sendiri atau saya punya izin memakainya. Audio berhak cipta tanpa izin (lagu artis, suara orang lain) dilarang dan order dapat dibatalkan tanpa refund.</span></label>
        </div>

        <label>Sambung Episode: kode order episode sebelumnya (opsional)</label>
        <input type="text" name="previous_code" maxlength="20" placeholder="VID-XXXXXX — foto episode lalu dipakai lagi, wajah tetap sama">

        <div class="settings-box" id="paymentBox">
          <label>Cara bayar</label>
          {{-- groupBy preserveKeys=true wajib: kunci qris/va_bca/gopay/dst jadi value radio; tanpa itu value berubah 0,1,2 dan validasi payment_method gagal --}}
          @foreach(collect($paymentMethods)->groupBy('group', true) as $group => $methods)
            <div class="pay-group">{{ $group }}</div>
            <div class="choice-grid pay-grid">
              @foreach($methods as $key => $method)
                <label class="choice">
                  <input type="radio" name="payment_method" value="{{ $key }}" data-label="{{ $method['label'] }}" @checked($key === $defaultPaymentMethod || old('payment_method') === $key)>
                  <span>{{ $method['label'] }}</span>
                  <small>{{ $method['note'] }}</small>
                </label>
              @endforeach
            </div>
          @endforeach
          <p class="note">QRIS &amp; e-wallet batas bayar 30 menit. Virtual Account batas bayar 24 jam, cocok kalau mau transfer santai. Semua metode statusnya otomatis, tidak perlu konfirmasi manual.</p>
        </div>
      </form>

      <aside class="summary">
        <h3>Ringkasan Order</h3>
        <div class="sum-row"><span>Cerita</span><strong id="sumTemplate">Drama Cinta</strong></div>
        <div class="sum-row"><span>Paket</span><strong id="sumPackage">Hemat Antre</strong></div>
        <div class="sum-row"><span>Model</span><strong id="sumModel">MAGI-2 1080p</strong></div>
        <div class="sum-row"><span>Resolusi</span><strong id="sumResolution">1080p</strong></div>
        <div class="sum-row"><span>Rasio</span><strong id="sumAspect">9:16 · TikTok / Reels</strong></div>
        <div class="sum-row"><span>Durasi</span><strong id="sumDuration">30 detik</strong></div>
        <div class="sum-row"><span>Jalur</span><strong id="sumMode">Antre</strong></div>
        <div class="sum-row"><span>Foto referensi</span><strong id="sumPhotos">0/9</strong></div>
        <div class="sum-row"><span>Audio referensi</span><strong id="sumAudio">Tidak ada</strong></div>
        <div class="sum-row"><span>Cara bayar</span><strong id="sumPayment">QRIS</strong></div>
        <div class="sum-total"><span>Total bayar</span><span class="price" id="sumPrice">Rp55.000</span></div>
        <button class="btn" type="submit" form="orderForm" id="payBtn">Bayar QRIS &amp; Buat Video</button>
        <p class="note">Setelah bayar, simpan kode ordermu untuk lacak &amp; download hasil dari web ini.</p>
      </aside>
    </div>
  </div>
</section>

<section id="faq">
  <div class="wrap">
    <div class="sec-head">
      <div class="eyebrow">FAQ</div>
      <h2>Sering ditanyakan</h2>
    </div>
    <div class="faq">
      <details><summary>Berapa lama videonya jadi?</summary>
        <p>Paket Ekspres jadi dalam hitungan menit. Paket Hemat Antre masuk antrean, estimasi beberapa jam sampai 1x24 jam, karena itu harganya lebih murah. Hasil videonya sama-sama 1080p.</p></details>
      <details><summary>Hasil videonya dikirim ke mana?</summary>
        <p>Videonya tidak dikirim lewat WhatsApp. Hasil video di-download langsung dari web ini memakai kode ordermu, dan bisa di-download ulang kapan saja. WhatsApp hanya untuk notifikasi sudah bayar dan video jadi, bila kamu mengisi nomornya.</p></details>
      <details><summary>Bisa bikin cerita bersambung?</summary>
        <p>Bisa, pakai fitur Sambung Episode. Isi kode order episode sebelumnya, foto referensinya dipakai lagi otomatis supaya wajah tokoh tetap sama di episode berikutnya.</p></details>
      <details><summary>Foto apa saja yang boleh dipakai?</summary>
        <p>Hanya foto sendiri atau foto yang ada izinnya, maks 9 foto referensi. Konten dewasa, kekerasan, dan penipuan dilarang dan ordernya hangus tanpa refund.</p></details>
      <details><summary>Bisa pakai audio saya sendiri?</summary>
        <p>Bisa. Upload 1 file MP3 atau WAV maks 10 MB di form order, disarankan maks 30 detik. Audio harus milikmu sendiri atau berizin; lagu berhak cipta tanpa izin dilarang.</p></details>
      <details><summary>Bedanya MAGI-2 dan HappyWan?</summary>
        <p>MAGI-2 pilihan utama: 1080p paling hemat, maks 30 detik, ada jalur antre murah. HappyWan pilihan premium: dialog lebih rapi, wajah konsisten, sekali generate sampai 45 detik, pilihan resolusi 480p/720p/1080p.</p></details>
      <details><summary>Ukuran videonya bisa dipilih?</summary>
        <p>Bisa. Pilih rasio 16:9 untuk YouTube, 9:16 untuk TikTok/Reels, 1:1 untuk feed, atau 4:3 klasik. Resolusi MAGI-2 selalu 1080p; HappyWan bisa 480p, 720p, atau 1080p.</p></details>
      <details><summary>Bayarnya pakai apa?</summary>
        <p>Via Midtrans: QRIS (semua e-wallet &amp; m-banking), Virtual Account BCA, BNI, BRI, Mandiri, Permata, plus GoPay dan ShopeePay. Begitu pembayaran terkonfirmasi, generate langsung jalan otomatis.</p></details>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <a href="{{ url('/') }}" class="logo" title="Kembali ke Webimanta">
          <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta" class="logo-icon">
          <span class="logo-text">webimanta</span>
        </a>
        <p class="footer-desc">{{ config('video-ai.brand') }} adalah layanan jasa generate video AI 1080p dari Webimanta Solusi Digital. Cerita lebih panjang = Sambung Episode per klip. Simpan kode ordermu untuk lacak &amp; download.</p>
      </div>
      <div>
        <h4 class="footer-title">Navigasi Cepat</h4>
        <ul class="footer-links">
          <li><a href="{{ url('/#tentang') }}">Tentang Kami</a></li>
          <li><a href="{{ url('/#produk') }}">Produk SaaS</a></li>
          <li><a href="{{ url('/#jasa-web') }}">Jasa Web &amp; Aplikasi</a></li>
          <li><a href="{{ url('/#keunggulan') }}">Keunggulan Kami</a></li>
          <li><a href="{{ route('video-ai.landing') }}">Video AI</a></li>
          <li><a href="{{ url('/') }}">← Kembali ke Webimanta</a></li>
        </ul>
      </div>
      <div>
        <h4 class="footer-title">Kontak Webimanta</h4>
        <ul class="footer-links">
          <li><a href="https://webimanta.id" target="_blank">webimanta.id</a></li>
          <li><a href="https://wa.me/628563020305?text=Halo%20Webimanta,%20saya%20ingin%20bertanya%20tentang%20jasa%20Video%20AI." target="_blank">WhatsApp 0856 3020 305</a></li>
          <li><a href="#paket">Paket &amp; Harga Video AI</a></li>
          <li><a href="#cara">Cara Order</a></li>
          <li><a href="#faq">FAQ</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; 2026 Webimanta Solusi Digital. Hak Cipta Dilindungi Undang-Undang.</span>
      <div class="footer-bottom-links">
        <a href="{{ route('video-ai.admin.login') }}">Admin</a>
        <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
        <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
      </div>
    </div>
  </div>
</footer>

<div class="sticky-cta"><a class="btn" href="#order">Buat Video — mulai Rp35.000</a></div>

<script>
const priceAt30 = {batch: 55000, realtime: 89000};
// HappyWan fal.ai: modal/detik + cadangan ulang 25% + untung Rp20rb/30dtk + QRIS 0,7%
const happywanRate = {'480p': 0.05, '720p': 0.10, '1080p': 0.20};
const USD_IDR = 18453;
const fmt = n => 'Rp' + n.toLocaleString('id-ID');
const $ = id => document.getElementById(id);
let templatePrompt = '';

function happywanPrice(d, res) {
  const modal = happywanRate[res] * d * USD_IDR;
  const total = (modal * 1.25 + 20000 * d / 30) / 0.993;
  return Math.ceil(total / 1000) * 1000;
}
let lastHappywanResolution = '720p';
function currentResolution() {
  const checked = document.querySelector('input[name=resolution]:checked');
  return $('model').value === 'happywan' ? (checked ? checked.value : '720p') : '1080p';
}
function setResolution(res) {
  document.querySelectorAll('input[name=resolution]').forEach(r => { r.checked = r.value === res; });
}
function currentAspect() {
  const checked = document.querySelector('input[name=aspect_ratio]:checked');
  return checked ? checked.value : '9:16';
}
const aspectLabels = {'16:9': 'YouTube', '9:16': 'TikTok / Reels', '1:1': 'Feed', '4:3': 'Klasik'};
function refreshAspectSummary() {
  const ratio = currentAspect();
  $('sumAspect').textContent = ratio + ' · ' + (aspectLabels[ratio] || '');
  $('sumResolution').textContent = currentResolution();
}
function modelLabel() {
  return $('model').value === 'happywan' ? 'HappyWan ' + currentResolution() : 'MAGI-2 1080p';
}
function setSummary(pkgName, duration, mode, price) {
  $('sumPackage').textContent = pkgName;
  $('sumModel').textContent = modelLabel();
  $('sumDuration').textContent = duration + ' detik';
  $('sumMode').textContent = $('model').value === 'happywan' ? 'Premium' : (mode === 'batch' ? 'Antre' : 'Ekspres');
  refreshAspectSummary();
  $('sumPrice').textContent = fmt(price);
}
function refreshSlider() {
  const isHw = $('model').value === 'happywan';
  // MAGI-2 selalu 1080p (terkunci); HappyWan resolusi dipilih pelanggan.
  if (isHw) {
    if (document.querySelector('input[name=resolution]:checked')?.dataset.locked) setResolution(lastHappywanResolution);
  } else {
    const checked = document.querySelector('input[name=resolution]:checked');
    if (checked && checked.value !== '1080p') lastHappywanResolution = checked.value;
    setResolution('1080p');
  }
  document.querySelectorAll('input[name=resolution]').forEach(r => {
    r.disabled = !isHw && r.value !== '1080p';
    if (!isHw && r.value === '1080p') r.dataset.locked = '1'; else delete r.dataset.locked;
  });
  $('resolutionNote').textContent = isHw
    ? 'HappyWan: pilih resolusi 480p (hemat), 720p (jernih), atau 1080p (Full HD premium). Harga mengikuti resolusi.'
    : 'MAGI-2 selalu 1080p, resolusi mengikuti model. Pilih HappyWan untuk resolusi 480p/720p/1080p.';
  $('mode').disabled = isHw;
  $('duration').max = isHw ? 45 : 30;
  if (!isHw && +$('duration').value > 30) $('duration').value = 30;
  const d = +$('duration').value;
  const mode = $('mode').value;
  const price = isHw ? happywanPrice(d, currentResolution())
                     : Math.round(priceAt30[mode] * d / 30 / 1000) * 1000;
  $('durLabel').textContent = d;
  $('durPrice').textContent = fmt(price);
  $('package_id').value = '';
  document.querySelectorAll('.pcard').forEach(c => c.classList.remove('selected'));
  setSummary('Geser durasi', d, mode, price);
}
$('duration').addEventListener('input', refreshSlider);
$('mode').addEventListener('change', refreshSlider);
$('model').addEventListener('change', refreshSlider);
document.querySelectorAll('input[name=resolution]').forEach(r => r.addEventListener('change', () => {
  if ($('model').value === 'happywan') lastHappywanResolution = r.value;
  refreshSlider();
}));
document.querySelectorAll('input[name=aspect_ratio]').forEach(r => r.addEventListener('change', refreshAspectSummary));
function refreshPaymentSummary() {
  const checked = document.querySelector('input[name=payment_method]:checked');
  const label = checked ? checked.dataset.label : 'QRIS';
  $('sumPayment').textContent = label;
  $('payBtn').textContent = 'Bayar ' + label + ' & Buat Video';
}
document.querySelectorAll('input[name=payment_method]').forEach(r => r.addEventListener('change', refreshPaymentSummary));
refreshPaymentSummary();

function refreshPreview() {
  const extra = document.querySelector('textarea[name=prompt]').value.trim();
  const lines = [];
  let n = 0;
  document.querySelectorAll('.slot').forEach(slot => {
    const file = slot.querySelector('.photo');
    const preview = slot.querySelector('.slot-preview');
    if (preview) {
      if (file.files.length) {
        if (preview.dataset.file !== file.files[0].name + file.files[0].size) {
          preview.src = URL.createObjectURL(file.files[0]);
          preview.dataset.file = file.files[0].name + file.files[0].size;
        }
        preview.style.display = 'block';
        slot.classList.add('filled');
      } else {
        preview.style.display = 'none';
        slot.classList.remove('filled');
      }
    }
    const nameInput = slot.querySelector('.char-name');
    const name = nameInput.value.trim();
    if (!file.files.length && !name) return;
    n++;
    const role = nameInput.dataset.slot;
    const who = name ? role + ' bernama ' + name : role;
    lines.push('Gambar ' + n + ' adalah ' + who + '. Saat ' + who + ' bicara, gunakan wajah, ekspresi, dan suara karakter Gambar ' + n + '; jangan tertukar dengan karakter gambar lain.');
  });
  let text = (templatePrompt + ' ' + extra).trim();
  if (lines.length) {
    text += '\n\nPemetaan gambar referensi ke karakter (wajib diikuti):\n' + lines.join('\n')
      + '\nPeran utama yang bicara adalah karakter pada gambar yang disebut; karakter lain hanya bereaksi, tidak ikut bicara pada giliran itu.';
  }
  $('promptPreview').textContent = text || 'Upload foto dan isi nama karakter, pemetaan gambar ke karakter akan muncul di sini.';
  const count = [...document.querySelectorAll('.photo')].filter(i => i.files.length).length;
  $('photoCount').textContent = count;
  $('sumPhotos').textContent = count + '/9';
}
document.querySelectorAll('.photo,.char-name').forEach(i => i.addEventListener('input', refreshPreview));
document.querySelectorAll('.photo').forEach(i => i.addEventListener('change', refreshPreview));
document.querySelector('textarea[name=prompt]').addEventListener('input', refreshPreview);

document.querySelectorAll('#templates .tcard').forEach(card => card.addEventListener('click', () => {
  document.querySelectorAll('#templates .tcard').forEach(c => c.classList.remove('selected'));
  card.classList.add('selected');
  $('template_id').value = card.dataset.template;
  $('sumTemplate').textContent = card.dataset.name;
  templatePrompt = card.dataset.prompt || '';
  refreshPreview();
}));
document.querySelectorAll('.pcard').forEach(card => card.addEventListener('click', () => {
  document.querySelectorAll('.pcard').forEach(c => c.classList.remove('selected'));
  card.classList.add('selected');
  $('package_id').value = card.dataset.package;
  $('model').value = card.dataset.model || 'magi-2';
  if (card.dataset.resolution) { setResolution(card.dataset.resolution); lastHappywanResolution = card.dataset.resolution; }
  else if ($('model').value !== 'happywan') setResolution('1080p');
  document.querySelectorAll('input[name=resolution]').forEach(r => {
    r.disabled = $('model').value !== 'happywan' && r.value !== '1080p';
    if ($('model').value !== 'happywan' && r.value === '1080p') r.dataset.locked = '1'; else delete r.dataset.locked;
  });
  $('resolutionNote').textContent = $('model').value === 'happywan'
    ? 'HappyWan: pilih resolusi 480p (hemat), 720p (jernih), atau 1080p (Full HD premium). Harga mengikuti resolusi.'
    : 'MAGI-2 selalu 1080p, resolusi mengikuti model. Pilih HappyWan untuk resolusi 480p/720p/1080p.';
  $('mode').disabled = $('model').value === 'happywan';
  $('duration').max = $('model').value === 'happywan' ? 45 : 30;
  $('duration').value = card.dataset.duration;
  $('mode').value = card.dataset.mode;
  $('durLabel').textContent = card.dataset.duration;
  $('durPrice').textContent = fmt(+card.dataset.price);
  setSummary(card.dataset.name, +card.dataset.duration, card.dataset.mode, +card.dataset.price);
}));
function setAudioRightsVisible(show) {
  $('audioRightsWrap').hidden = !show;
  $('audio_rights').required = show;
  $('audio_rights').disabled = !show;
  if (!show) $('audio_rights').checked = false;
}
$('audio').addEventListener('change', () => {
  const f = $('audio').files[0];
  if (!f) { setAudioRightsVisible(false); $('sumAudio').textContent = 'Tidak ada'; return; }
  if (f.size > 10 * 1024 * 1024) {
    alert('Audio maks 10 MB ya. Kecilkan dulu file-nya.');
    $('audio').value = '';
    setAudioRightsVisible(false);
    $('sumAudio').textContent = 'Tidak ada';
    return;
  }
  setAudioRightsVisible(true);
  $('sumAudio').textContent = f.name.length > 24 ? f.name.slice(0, 24) + '…' : f.name;
});
setAudioRightsVisible($('audio').files.length > 0);
document.querySelector('[data-template="drama-cinta"]').classList.add('selected');
templatePrompt = document.querySelector('[data-template="drama-cinta"]').dataset.prompt || '';
document.querySelector('[data-package="hemat"]').classList.add('selected');
refreshAspectSummary();
refreshPreview();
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
