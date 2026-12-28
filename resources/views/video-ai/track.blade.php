<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lacak &amp; Download {{ $order->code }}</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,800&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:Inter,system-ui,sans-serif;background:#fff7e6;color:#14101f}
main{max-width:720px;margin:auto;padding:24px 20px}
h1{font-family:"Bricolage Grotesque",sans-serif;font-weight:800;text-transform:uppercase;font-size:clamp(30px,6vw,48px)}
.card{background:#fff;border:3px solid #14101f;border-radius:20px;box-shadow:6px 6px 0 #14101f;padding:20px}
.btn{display:inline-block;background:#ffcf3f;border:3px solid #14101f;border-radius:999px;padding:14px 26px;font-weight:800;color:#14101f;text-decoration:none;box-shadow:4px 4px 0 #14101f}
button{background:#fff;border:3px solid #14101f;border-radius:999px;padding:12px 22px;font:inherit;font-weight:800;cursor:pointer}
.muted{color:#5b5670}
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
