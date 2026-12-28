<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Video AI</title>
<style>
body{font-family:system-ui,sans-serif;margin:24px;color:#14101f}
table{border-collapse:collapse;width:100%}th,td{border:1px solid #ccc;padding:8px;text-align:left;font-size:14px}
button{cursor:pointer}
</style>
</head>
<body>
<h1>Admin Jasa Video AI</h1>
@if($locked)
  <form method="POST" action="{{ route('video-ai.admin.login') }}">
    @csrf
    <label>Token admin (dari .env VIDEO_AI_ADMIN_TOKEN)
      <input type="password" name="token" required>
    </label>
    <button type="submit">Masuk</button>
  </form>
@else
  <p>Sand.ai API key: <strong>{{ $sandAiConfigured ? 'terisi' : 'BELUM diisi di .env' }}</strong>
     · fal.ai (HappyWan) API key: <strong>{{ $falConfigured ? 'terisi' : 'BELUM diisi di .env' }}</strong>
     · Pantau sisa saldo Sand.ai/fal.ai dan top-up sebelum habis.</p>
  <p>Midtrans: <strong>{{ $midtransConfigured ? 'terisi' : 'BELUM diisi di .env' }}</strong>
     · Mode: <strong>{{ $midtransProduction ? 'PRODUCTION (uang asli)' : 'SANDBOX (uang simulasi)' }}</strong>
     @if($paymentTestMode)· <strong>MODE TES PEMBAYARAN AKTIF</strong> (order lunas tidak di-generate)@endif</p>
  <p>Notifikasi WhatsApp otomatis: <strong>{{ $whatsappConfigured ? 'WA API terhubung' : 'BELUM terhubung (isi WHATSAPP_API_URL & WHATSAPP_API_TOKEN di .env; sementara pakai tombol Kirim WA manual)' }}</strong></p>
  <table>
    <tr><th>Kode</th><th>Pelanggan</th><th>WhatsApp</th><th>Template</th><th>Model</th><th>Rasio</th><th>Karakter (Gambar = peran)</th><th>Audio referensi</th><th>Durasi/Mode</th><th>Harga</th><th>Lunas</th><th>Status</th><th>Episode</th><th>Aksi</th></tr>
    @foreach($orders as $o)
      <tr>
        <td>{{ $o->code }}</td><td>{{ $o->customer_name }}</td><td>{{ $o->whatsapp ?? '—' }}@if($o->wa_paid_notified_at)<br>WA lunas terkirim @endif @if($o->wa_finished_notified_at)<br>WA selesai terkirim @endif</td><td>{{ $o->template_id }}</td>
        <td>{{ $o->modelLabel() }}</td>
        <td>{{ $o->aspectRatioLabel() }}</td>
        <td>@forelse($o->character_map ?? [] as $c)Gambar {{ $c['image'] }} = {{ $c['role'] }}{{ ($c['name'] ?? null) ? ' ('.$c['name'].')' : '' }}<br>@empty—@endforelse</td>
        <td>{{ $o->audio_path ? ($o->audio_original_name ?? 'audio') . ' (' . number_format(($o->audio_size_kb ?? 0) / 1024, 1, ',', '.') . ' MB, hak cipta dikonfirmasi)' : '—' }}</td>
        <td>{{ $o->duration_sec }} dtk / {{ $o->mode }}</td>
        <td>Rp{{ number_format($o->price_idr, 0, ',', '.') }}</td>
        <td>{{ $o->paid_at ? 'LUNAS '.$o->paid_at->format('d/m H:i') : 'belum' }}</td>
        <td>{{ $o->status }}</td><td>{{ $o->episode }}</td>
        <td>
          <form method="POST" action="{{ route('video-ai.admin.refresh', $o->code) }}" style="display:inline">@csrf<button>Cek status</button></form>
          <form method="POST" action="{{ route('video-ai.admin.regenerate', $o->code) }}" style="display:inline">@csrf<button>Ulang generate</button></form>
          @if($o->wa_manual_url)<a href="{{ $o->wa_manual_url }}" target="_blank" rel="noopener"><button type="button">{{ $o->wa_manual_label }} (manual)</button></a>@endif
        </td>
      </tr>
    @endforeach
  </table>
@endif
</body>
</html>
