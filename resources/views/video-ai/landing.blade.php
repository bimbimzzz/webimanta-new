<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('video-ai.brand') }} — Jasa Generate Video AI</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,800&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{--ink:#14101f;--accent:#ffcf3f;--accent2:#ff4d8d;--card:#fff;--muted:#5b5670}
*{box-sizing:border-box}body{margin:0;font-family:Inter,system-ui,sans-serif;color:var(--ink);background:#fff7e6}
h1,h2,.price,.logo{font-family:"Bricolage Grotesque",Inter,sans-serif;font-weight:800;text-transform:uppercase;letter-spacing:.01em}
header{padding:20px;max-width:1080px;margin:auto;display:flex;justify-content:space-between;align-items:center}
.logo{font-size:28px}.logo span{color:var(--accent2)}
.hero{max-width:1080px;margin:auto;padding:12px 20px 8px}
.hero h1{font-size:clamp(38px,7vw,72px);line-height:.98;margin:8px 0}
.hero h1 mark{background:var(--accent);padding:0 10px}
.hero p{font-size:18px;color:var(--muted);max-width:640px}
section{max-width:1080px;margin:auto;padding:18px 20px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:14px}
.card{background:var(--card);border:3px solid var(--ink);border-radius:18px;padding:16px;box-shadow:5px 5px 0 var(--ink);cursor:pointer}
.card.selected{outline:4px solid var(--accent2)}
.card .hook{font-family:"Bricolage Grotesque",sans-serif;font-weight:800;text-transform:uppercase;font-size:19px;line-height:1.15}
.card .name{color:var(--muted);font-weight:600;margin-top:6px}
.price{font-size:30px}.note{color:var(--muted);font-size:14px}
form{background:#fff;border:3px solid var(--ink);border-radius:20px;box-shadow:6px 6px 0 var(--ink);padding:20px}
label{font-weight:800;display:block;margin:14px 0 6px}
input[type=text],input[type=tel],textarea,select{width:100%;padding:12px;border:2px solid var(--ink);border-radius:12px;font:inherit}
input[type=range]{width:100%;accent-color:var(--accent2);height:36px}
.slots{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px}
.slot{border:2px dashed var(--ink);border-radius:14px;padding:10px;font-size:13px;font-weight:600}
.slot input{width:100%;margin-top:6px;font-size:12px}
button{background:var(--accent);border:3px solid var(--ink);border-radius:999px;padding:14px 26px;font:inherit;font-weight:800;cursor:pointer;box-shadow:4px 4px 0 var(--ink)}
.err{background:#ffe1ec;border:2px solid var(--accent2);border-radius:12px;padding:12px;font-weight:600}
footer{max-width:1080px;margin:auto;padding:24px 20px;color:var(--muted);font-size:14px}
</style>
</head>
<body>
<header>
  <div class="logo">Video<span>Gerak</span> AI</div>
  <div><strong>Lacak &amp; Download</strong> pakai kode order</div>
</header>

<div class="hero">
  <h1>Foto kamu jadi <mark>video drama</mark> 1080p</h1>
  <p>Upload foto, pilih cerita, bayar QRIS, video dibuatkan otomatis. Hasil download langsung dari web ini, bukan lewat WhatsApp. Garansi generate ulang 1x gratis.</p>
</div>

<section>
  <h2>Pilih cerita clickbait-nya</h2>
  <div class="grid" id="templates">
    @foreach($templates as $id => $t)
      <div class="card" data-template="{{ $id }}">
        <div class="hook">{{ $t['hook'] }}</div>
        <div class="name">{{ $t['name'] }}</div>
      </div>
    @endforeach
  </div>
</section>

<section>
  <h2>Paket</h2>
  <div class="grid" id="packages">
    @foreach($packages as $id => $p)
      <div class="card" data-package="{{ $id }}">
        <div class="name">{{ $p['name'] }} · {{ $p['duration_sec'] }} detik · {{ $p['mode'] === 'batch' ? 'Antre' : 'Ekspres' }}</div>
        <div class="price">Rp{{ number_format($p['price_idr'], 0, ',', '.') }}</div>
        <div class="note">{{ $p['note'] }}</div>
      </div>
    @endforeach
  </div>
</section>

<section>
  <h2>Order sekarang</h2>
  @if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
  <form method="POST" action="{{ route('video-ai.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="template_id" id="template_id" value="drama-cinta">
    <input type="hidden" name="package_id" id="package_id" value="hemat">

    <label>Nama kamu</label>
    <input type="text" name="customer_name" required maxlength="60">
    <label>Nomor WhatsApp (opsional, hanya bila ada kendala)</label>
    <input type="tel" name="whatsapp" maxlength="16">
    <label>Tambahan cerita (opsional)</label>
    <textarea name="prompt" rows="3" maxlength="2000" placeholder="Mis. tokohnya memakai kebaya merah, latar stasiun malam hari"></textarea>

    <label>Atau geser durasi sendiri: <span id="durLabel">30</span> detik — <span id="durPrice">Rp55.000</span></label>
    <input type="range" id="duration" name="duration_sec" min="{{ $slider['min_sec'] }}" max="{{ $slider['max_sec'] }}" value="30">
    <label>Jalur</label>
    <select name="mode" id="mode">
      <option value="batch">Hemat Antre (beberapa jam s.d. 1x24 jam)</option>
      <option value="realtime">Ekspres (hitungan menit)</option>
    </select>
    <p class="note">Menggeser durasi memakai harga geseran; memilih kartu paket memakai harga paket. Di 30 detik antre harganya Rp55.000.</p>

    <label>Foto referensi (maks 9) — <span id="photoCount">0</span>/9</label>
    <div class="slots">
      @foreach($photoSlots as $slot)
        <div class="slot">{{ $slot }}<input type="file" name="photos[]" accept="image/*" class="photo"></div>
      @endforeach
    </div>
    <p class="note">Hanya foto sendiri atau yang ada izinnya. Konten dewasa, kekerasan, dan penipuan dilarang; order seperti itu hangus tanpa refund.</p>

    <label>Sambung Episode: kode order episode sebelumnya (opsional)</label>
    <input type="text" name="previous_code" maxlength="20" placeholder="VID-XXXXXX — foto episode lalu dipakai lagi, wajah tetap sama">

    <p><button type="submit">Bayar QRIS &amp; Buat Video</button></p>
  </form>
</section>

<footer>
  {{ config('video-ai.brand') }} · Video 1080p maks 30 detik per klip · Cerita lebih panjang = Sambung Episode per klip ·
  Simpan kode ordermu untuk lacak &amp; download hasil.
</footer>

<script>
const priceAt30 = {batch: 55000, realtime: 89000};
const fmt = n => 'Rp' + n.toLocaleString('id-ID');
function refreshSlider() {
  const d = +document.getElementById('duration').value;
  const mode = document.getElementById('mode').value;
  document.getElementById('durLabel').textContent = d;
  document.getElementById('durPrice').textContent = fmt(Math.round(priceAt30[mode] * d / 30 / 1000) * 1000);
  document.getElementById('package_id').value = '';
  document.querySelectorAll('#packages .card').forEach(c => c.classList.remove('selected'));
}
document.getElementById('duration').addEventListener('input', refreshSlider);
document.getElementById('mode').addEventListener('change', refreshSlider);
document.querySelectorAll('#templates .card').forEach(card => card.addEventListener('click', () => {
  document.querySelectorAll('#templates .card').forEach(c => c.classList.remove('selected'));
  card.classList.add('selected');
  document.getElementById('template_id').value = card.dataset.template;
}));
document.querySelectorAll('#packages .card').forEach(card => card.addEventListener('click', () => {
  document.querySelectorAll('#packages .card').forEach(c => c.classList.remove('selected'));
  card.classList.add('selected');
  document.getElementById('package_id').value = card.dataset.package;
}));
document.querySelectorAll('.photo').forEach(input => input.addEventListener('change', () => {
  document.getElementById('photoCount').textContent =
    [...document.querySelectorAll('.photo')].filter(i => i.files.length).length;
}));
document.querySelector('[data-template="drama-cinta"]').classList.add('selected');
document.querySelector('[data-package="hemat"]').classList.add('selected');
</script>
</body>
</html>
