<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lacak &amp; Download {{ $order->code }}</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:Inter,system-ui,sans-serif;background:#f8fafc;color:#0f172a}
main{max-width:720px;margin:auto;padding:24px 20px}
h1{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;letter-spacing:-.02em;font-size:clamp(30px,6vw,48px)}
.card{background:#fff;border:1px solid #e2e8f0;border-radius:24px;box-shadow:0 10px 30px rgba(15,23,42,.08);padding:26px}
.btn{display:inline-block;background:linear-gradient(90deg,#4f46e5,#7c3aed);border:0;border-radius:999px;padding:14px 28px;font-weight:700;color:#fff;text-decoration:none;box-shadow:0 8px 20px rgba(79,70,229,.28)}
button{background:#fff;border:1.5px solid #c7d2fe;color:#4f46e5;border-radius:999px;padding:12px 22px;font:inherit;font-weight:800;cursor:pointer}
.muted{color:#64748b}
</style>
</head>
<body>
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
</body>
</html>
