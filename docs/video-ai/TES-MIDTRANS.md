# Tes Payment Gateway Midtrans (Sandbox, Tanpa API Video)

Tujuan tes ini cuma satu: membuktikan alur bayar QRIS jalan —
pelanggan order → QRIS muncul → dibayar → status order berubah **LUNAS**
di admin. API MAGI-2 dan HappyWan **tidak perlu ada** untuk tes ini.
Uangnya uang simulasi (sandbox), bukan uang asli, jadi aman dicoba
berkali-kali.

> ⚠️ Server Key itu seperti kunci brankas. Isi sendiri di `.env` komputer
> kamu. **Jangan kirim kunci asli lewat chat, jangan commit `.env` ke GitHub.**

## Langkah 1 — Ambil Server Key sandbox

1. Buka dashboard Midtrans **sandbox**:
   `https://dashboard.sandbox.midtrans.com`
2. Login pakai akun Midtrans kamu.
3. Menu **Settings → Access Keys**.
4. Salin **Server Key** (diawali `SB-Mid-server-...`).
   Itu kunci sandbox. Kunci production diawali `Mid-server-...` —
   jangan dipakai untuk tes ini.

## Langkah 2 — Isi .env

Di folder project Laravel kamu (yang sudah `git pull` branch
`fitur/jasa-video-ai`), buka file `.env`, tambahkan/ubah baris ini:

```
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxx   <- tempel Server Key sandbox
MIDTRANS_IS_PRODUCTION=false
VIDEO_AI_PAYMENT_TEST=true
VIDEO_AI_ADMIN_TOKEN=buat-token-rahasia-sendiri
```

- `MIDTRANS_IS_PRODUCTION=false` artinya sandbox (uang simulasi).
- `VIDEO_AI_PAYMENT_TEST=true` artinya mode tes: order yang lunas
  ditandai terbayar, tetapi generate video **tidak dijalankan**.
  Jadi tidak akan error walau API MAGI-2/HappyWan belum ada.
  Mode tes ini otomatis diabaikan kalau production, jadi aman.
- `VIDEO_AI_ADMIN_TOKEN` bebas kamu buat sendiri, untuk masuk halaman admin.

## Langkah 3 — Jalankan server lokal

Di terminal VSCode, di folder project:

```
php artisan migrate
php artisan config:clear
php artisan serve
```

Biarkan terminal ini tetap jalan. Buka `http://127.0.0.1:8000/video-ai`
untuk memastikan halaman Video AI tampil.

## Langkah 4 — Buka tunnel ngrok

Webhook Midtrans harus bisa menjangkau komputermu dari internet.
`127.0.0.1` saja tidak cukup, jadi pakai ngrok (gratis):

1. Install ngrok dari `https://ngrok.com/download`, daftar akun gratis,
   jalankan perintah `ngrok config add-authtoken ...` sesuai petunjuknya.
2. Buka terminal baru, jalankan:

```
ngrok http 8000
```

3. Ngrok menampilkan alamat publik, contoh:
   `https://abc123.ngrok-free.app`
   Alamat ini berubah tiap ngrok dijalankan ulang.

## Langkah 5 — Pasang Payment Notification URL

1. Di dashboard sandbox Midtrans: **Settings → Configuration**.
2. Di kolom **Payment Notification URL**, isi alamat ngrok kamu
   ditambah `/video-ai/webhook/midtrans`, contoh:

```
https://abc123.ngrok-free.app/video-ai/webhook/midtrans
```

3. Klik **Update/Save**.

URL inilah yang dipanggil Midtrans setiap ada pembayaran.
Kode kita memverifikasi signature-nya, jadi notifikasi palsu ditolak.

## Langkah 6 — Order paket termurah

1. Buka halaman Video AI lewat alamat ngrok:
   `https://abc123.ngrok-free.app/video-ai`
2. Isi nama, pilih paket **Coba Dulu** (Rp35.000) atau geser durasi
   paling pendek, isi prompt bebas sederhana.
3. Klik tombol bayar. QRIS sandbox akan muncul.
4. Catat **kode order** yang tampil.

## Langkah 7 — Bayar QRIS simulasi

QRIS sandbox **tidak** bisa dibayar pakai e-wallet/m-banking asli.
Bayarnya pakai simulator resmi Midtrans:

1. Buka `https://simulator.sandbox.midtrans.com/qris/index`
2. Upload gambar QR dari halaman order, atau tempel isi QR-nya.
3. Klik bayar/confirm di simulator.

## Langkah 8 — Cek status LUNAS di admin

1. Buka `https://abc123.ngrok-free.app/video-ai/admin`
   (atau `http://127.0.0.1:8000/video-ai/admin`).
2. Masukkan token admin dari `.env`.
3. Di baris atas harus terbaca: Midtrans terisi, Mode SANDBOX,
   MODE TES PEMBAYARAN AKTIF.
4. Order tes kamu: kolom **Lunas** berubah jadi `LUNAS tanggal jam`,
   kolom Status jadi `antre`.

Kalau itu muncul, **payment gateway terbukti jalan** ✅.
Di dashboard sandbox Midtrans, transaksinya juga berstatus settlement.

Catatan: status berhenti di `antre` dan video tidak dibuat — itu
**normal** untuk tes ini, karena mode tes memang tidak menjalankan
generate. Tanpa mode tes pun generate akan gagal (`gagal`) selama API
MAGI-2/HappyWan belum diisi, dan itu juga normal untuk tahap ini.

## Kalau belum lunas, cek ini

- **Webhook tidak sampai:** ngrok masih jalan? Alamat di Payment
  Notification URL sama persis dengan alamat ngrok yang sedang aktif?
  Alamat ngrok berubah tiap dijalankan ulang — pasang ulang URL-nya.
- **Status tidak berubah padahal simulator bilang sukses:** jalankan
  `php artisan config:clear`, lalu ulangi order baru (order lama yang
  QRIS-nya sudah kedaluwarsa tidak bisa dibayar lagi).
- **Error signature / 403:** Server Key di `.env` tidak cocok dengan
  dashboard sandbox, atau `MIDTRANS_IS_PRODUCTION` masih `true`.
  Samakan: kunci `SB-Mid-server-...` + `false`.
- **QRIS tidak muncul:** `MIDTRANS_SERVER_KEY` kosong/salah ketik di `.env`.

## Setelah tes berhasil

1. Matikan mode tes: `VIDEO_AI_PAYMENT_TEST=false`.
2. Nanti saat siap jualan beneran: ganti Server Key ke kunci production
   (`Mid-server-...`), `MIDTRANS_IS_PRODUCTION=true`, dan pasang Payment
   Notification URL dengan domain asli:
   `https://domainkamu/video-ai/webhook/midtrans`.
3. Isi API MAGI-2/HappyWan dan jalankan queue worker
   (`php artisan queue:work`) supaya order lunas langsung di-generate.

## Tes Virtual Account & E-Wallet (Sandbox)

Selain QRIS, pelanggan bisa memilih **Virtual Account BCA, BNI, BRI,
Mandiri, Permata**, plus **GoPay** dan **ShopeePay** di form order.
Semua memakai webhook yang sama, jadi Langkah 1–5 di atas tidak berubah.

Cara tes VA:

1. Order seperti biasa, di bagian **Cara bayar** pilih mis. **VA BCA**.
2. Halaman bayar menampilkan **nomor Virtual Account besar** + tombol
   Salin. Batas bayar VA 24 jam (hitung mundur tampil jam:menit:detik).
3. Bayar lewat simulator VA resmi Midtrans sesuai banknya, masukkan
   nomor VA + nominal persis total order:
   - BCA: `https://simulator.sandbox.midtrans.com/bca/va/index`
   - BNI: `https://simulator.sandbox.midtrans.com/bni/va/index`
   - BRI: `https://simulator.sandbox.midtrans.com/openapi/va/index?bank=bri`
   - Permata: `https://simulator.sandbox.midtrans.com/openapi/va/index?bank=permata`
   - Mandiri: `https://simulator.sandbox.midtrans.com/openapi/va/index?bank=mandiri`
     (Mandiri memakai **kode perusahaan/biller code + kode bayar/bill key**,
     dua-duanya tampil di halaman bayar)
4. Balik ke halaman order/admin: status berubah **LUNAS** otomatis.
   Di admin kolom Pembayaran menampilkan metode + nomor VA-nya.

Cara tes e-wallet: pilih **GoPay** atau **ShopeePay**. GoPay menampilkan
QR + tombol Buka Aplikasi; ShopeePay menampilkan tombol Buka Aplikasi.
Di sandbox tombol/QR itu membuka simulator Midtrans, selesaikan
pembayaran di sana (PIN simulator umumnya `123456`), lalu status
berubah LUNAS lewat webhook yang sama.

Catatan production: channel VA/e-wallet harus aktif di akun Midtrans
dan Core API production perlu aktivasi ke Midtrans. Sandbox aktif
secara bawaan. Kalau channel belum aktif, tagihan ditolak Midtrans dan
halaman bayar menampilkan pesan hubungi admin (order tetap tercatat).
