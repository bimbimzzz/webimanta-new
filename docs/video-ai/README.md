# Modul Jasa Generate Video AI (tambahan)

Fitur tambahan di atas website yang ada, tanpa mengubah tampilan/struktur lama.
Halaman pelanggan di `/video-ai`, admin di `/video-ai/admin`.

## Alur

1. Pelanggan pilih template (termasuk drama clickbait) atau tulis prompt,
   upload maks 9 foto referensi berlabel, pilih paket atau geser durasi
   5-30 detik (30 detik antre = Rp55.000). Poster template drama tampil
   di hero dan kartu template (`public/images/video-ai/*.svg`, ilustrasi
   orisinal). Pelanggan juga bisa upload 1 audio referensi sendiri
   (MP3/WAV maks 10 MB, wajib konfirmasi hak cipta); audio disimpan di
   storage, dicatat di database order, dan dikirim ke MAGI-2 sebagai
   referensi audio (batch: base64 di `parts[].audio.url`).
2. Moderasi prompt sebelum pembayaran.
3. QRIS Midtrans diterbitkan; pelanggan bayar dari e-wallet/m-banking apa saja.
4. Webhook Midtrans (signature diverifikasi) menandai terbayar, lalu
   `GenerateVideoAiJob` langsung jalan otomatis ke MAGI-2 Sand.ai:
   real-time $0,08/detik atau batch $0,05/detik (antre beberapa jam s.d. 1x24 jam).
5. Hasil disimpan di storage; pelanggan download dari web pakai kode order
   (TIDAK dikirim lewat WhatsApp). Garansi generate ulang 1x gratis.
6. Sambung Episode: order berikutnya memakai kode episode sebelumnya,
   foto referensi diwarisi supaya wajah tokoh konsisten.

## Environment variable (.env server, jangan commit)

```
SAND_AI_API_KEY=
SAND_AI_MODEL=magi-2
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
VIDEO_AI_ADMIN_TOKEN=
VIDEO_AI_BRAND=VideoGerak AI
```

## Deploy di server Laravel

```bash
git pull
php artisan migrate
php artisan config:cache
php artisan queue:work   # jalankan sebagai service/supervisor
```

- Webhook Midtrans: daftarkan `https://domain/video-ai/webhook/midtrans`
  di dashboard Midtrans. Bila Laravel menolak CSRF, tambahkan pengecualian
  `video-ai/webhook/*` di `bootstrap/app.php` (validateCsrfTokens except).
- Butuh server PHP/Laravel + queue worker; GitHub Pages statis tidak cukup
  untuk pembayaran dan generate otomatis.
- Sesuaikan payload Sand.ai dengan dokumentasi resmi
  https://platform.sand.ai/docs bila skema berubah.
- Hapus berkala foto/audio/video pelanggan lama dari storage sesuai kebijakan.
