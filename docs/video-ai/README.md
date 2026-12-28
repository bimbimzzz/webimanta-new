# Modul Jasa Generate Video AI (tambahan)

Fitur tambahan di atas website yang ada, tanpa mengubah tampilan/struktur lama.
Halaman pelanggan di `/video-ai`, login admin di `/video-ai/admin/login`
(token dari `VIDEO_AI_ADMIN_TOKEN` di `.env`), dashboard admin di
`/video-ai/admin` (ada tombol Keluar; tautan Admin kecil ada di footer
`/video-ai`). Halaman login dan dashboard admin memakai Tailwind + Alpine.js.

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
3. Tagihan Midtrans diterbitkan sesuai pilihan pelanggan: QRIS, Virtual Account BCA/BNI/BRI/Mandiri/Permata (batas 24 jam, nomor VA + tombol salin), GoPay, atau ShopeePay. Semua metode status lunasnya otomatis lewat webhook yang sama; metode + nomor VA tercatat di database dan admin.
4. Webhook Midtrans (signature diverifikasi) menandai terbayar, lalu
   `GenerateVideoAiJob` langsung jalan otomatis ke MAGI-2 Sand.ai:
   real-time $0,08/detik atau batch $0,05/detik (antre beberapa jam s.d. 1x24 jam).
5. Hasil disimpan di storage; pelanggan download dari web pakai kode order
   (TIDAK dikirim lewat WhatsApp).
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

- Tes pembayaran sandbox tanpa API video: lihat
  `docs/video-ai/TES-MIDTRANS.md` (mode `VIDEO_AI_PAYMENT_TEST=true`).
- Webhook Midtrans: daftarkan `https://domain/video-ai/webhook/midtrans`
  di dashboard Midtrans. Bila Laravel menolak CSRF, tambahkan pengecualian
  `video-ai/webhook/*` di `bootstrap/app.php` (validateCsrfTokens except).
- Butuh server PHP/Laravel + queue worker; GitHub Pages statis tidak cukup
  untuk pembayaran dan generate otomatis.
- Sesuaikan payload Sand.ai dengan dokumentasi resmi
  https://platform.sand.ai/docs bila skema berubah.
- Hapus berkala foto/audio/video pelanggan lama dari storage sesuai kebijakan.

## Model premium HappyWan (fal.ai)

Di samping MAGI-2 (utama), pelanggan bisa memilih HappyWan lewat fal.ai:
480p $0,05/detik, 720p $0,10/detik, 1080p $0,20/detik, maks 45 detik.
Harga jual = (modal + cadangan ulang 25% + target untung Rp20.000 per
30 detik) / (1 - biaya QRIS 0,7%), dibulatkan ke atas per Rp1.000,
kurs `VIDEO_AI_USD_IDR` (awal 18453, sesuaikan berkala). Paket:
Hemat 30dtk 480p Rp55.000, Jernih 30dtk 720p Rp90.000,
Panjang 45dtk 720p Rp135.000, Premium 30dtk 1080p Rp160.000.
Geser durasi 5-45 detik juga tersedia untuk HappyWan.
Order mencatat `model`, `resolution`, dan `provider_job_id`;
admin menampilkan model dan status API key fal.ai.
Endpoint fal.ai: `alibaba/happy-wan/reference-to-video` bila ada
foto/audio referensi, `alibaba/happy-wan/text-to-video` bila prompt saja
(bisa diganti lewat `FAL_HAPPYWAN_MODEL_REFERENCE`/`FAL_HAPPYWAN_MODEL_TEXT`).
Cocokkan payload & ketersediaan resolusi dengan docs fal.ai saat tes pertama.

## Pemetaan 9 foto referensi ke karakter

Tiap slot foto adalah satu karakter (Karakter 1 Pemeran Utama, Karakter 2
Pasangan, dst) dan pelanggan mengisi nama karakternya di form. Prompt yang
dikirim ke model otomatis ditambah keterangan pemetaan, contoh:
"Gambar 1 adalah Pemeran utama bernama Sari. Saat Pemeran utama bernama
Sari bicara, gunakan wajah, ekspresi, dan suara karakter Gambar 1; jangan
tertukar dengan karakter gambar lain." Penomoran Gambar mengikuti urutan
foto yang benar-benar terunggah/dikirim. Form menampilkan pratinjau prompt
gabungan, dan pemetaan tersimpan di kolom `character_map` database order
serta tampil di admin. Episode berikutnya mewarisi pemetaan episode lalu.

Environment variable tambahan:

```
FAL_API_KEY=
FAL_HAPPYWAN_MODEL_REFERENCE=alibaba/happy-wan/reference-to-video
FAL_HAPPYWAN_MODEL_TEXT=alibaba/happy-wan/text-to-video
VIDEO_AI_USD_IDR=18453
```

Setelah pull: `php artisan migrate` (kolom model/resolusi/character_map).

## Pilihan rasio & resolusi

Form order dirapikan seperti platform video AI: kotak referensi foto
9 slot berlabel karakter (dengan pratinjau gambar), pilihan resolusi
480p/720p/1080p, dan pilihan rasio dengan ikon kotak rasio:

- `16:9` — YouTube
- `9:16` — TikTok / Reels (bawaan)
- `1:1` — Feed
- `4:3` — Klasik

Rasio tersimpan di kolom `aspect_ratio` database order, tampil di
ringkasan order, halaman lacak, dan admin, lalu dikirim ke API sebagai
`aspect_ratio` untuk MAGI-2 (Sand.ai, real-time maupun batch) dan
HappyWan (fal.ai). MAGI-2 selalu 1080p sehingga pilihan resolusinya
terkunci mengikuti model; HappyWan resolusinya dipilih pelanggan.
Setelah pull jalankan `php artisan migrate` (kolom `aspect_ratio`).
Cocokkan nama field `aspect_ratio` dan nilai rasio yang didukung
(termasuk 4:3) dengan dokumentasi resmi Sand.ai/fal.ai saat tes pertama.

## Notifikasi WhatsApp pelanggan

Form order punya kolom nomor WhatsApp (opsional tapi dianjurkan).
Nomor dinormalisasi format Indonesia (`08xx` / `+62 8xx` -> `628xx`)
dan tersimpan di kolom `whatsapp` database order. Pelanggan dikabari
lewat WhatsApp pada dua momen, berisi kode order, status, dan tautan
lacak/download (video tetap di-download dari web, tidak dikirim via WA):

1. **Sudah bayar** — saat webhook Midtrans menyatakan lunas
   (settlement/capture), termasuk mode tes pembayaran sandbox.
2. **Video selesai** — saat status order menjadi `selesai`
   (cek status di admin mengunduh hasil provider).

Penanda `wa_paid_notified_at` / `wa_finished_notified_at` mencegah
notifikasi dobel. Setelah pull jalankan `php artisan migrate`.

### Syarat pengiriman otomatis (jujur)

Pengiriman otomatis **butuh layanan WhatsApp API yang terhubung,
umumnya berbayar** (mis. Fonnte atau Wablas; nomor WA pengirim harus
terdaftar/terhubung di layanan itu). Tanpa layanan tersebut website
tidak bisa mengirim WA sendiri. Konfigurasi di `.env` server:

```
# Fonnte: WHATSAPP_API_URL=https://api.fonnte.com/send
# Wablas: WHATSAPP_API_URL=https://<domain-wablas>/api/send-message
WHATSAPP_API_URL=
WHATSAPP_API_TOKEN=
WHATSAPP_DRIVER=fonnte
```

`WHATSAPP_DRIVER` pilihan: `fonnte` (form `target`+`message`),
`wablas` (JSON `phone`+`message`), atau `generic` (JSON
`to`/`phone`/`target`+`message`, header Bearer) untuk gateway WA lain.
Token hanya di `.env`, jangan commit.

Bila `WHATSAPP_API_URL`/`WHATSAPP_API_TOKEN` belum diisi, notifikasi
**dicatat di log** (`[VideoAI WA] ...`) dan halaman admin menampilkan
tombol **Kirim WA manual** per order (tautan `wa.me` ke nomor pelanggan
dengan pesan sudah terisi) supaya admin bisa mengirim dari WA sendiri
dengan satu klik. Admin juga menampilkan nomor WA pelanggan dan status
WA API terhubung/belum.

## Akun pelanggan

- Tombol **Login** di header Video AI adalah login pelanggan:
  `/video-ai/login`. Daftar di `/video-ai/daftar` pakai nama, nomor
  WhatsApp, dan kata sandi (minimal 6 karakter, disimpan ter-hash).
- Setelah login, pelanggan masuk `/video-ai/akun`: daftar order
  miliknya sendiri, status, tombol Bayar Sekarang / Lacak / Download
  Video, dan tombol Buat Video Baru. Tombol header berubah jadi
  **Akun Saya** dan form order terisi nama + nomor WA akunnya.
- Order yang dibuat saat login terhubung ke akun (`customer_id`).
  Order tamu lama dengan nomor WA yang sama otomatis masuk akun saat
  pelanggan mendaftar. Order tamu tetap bisa dilacak pakai kode order.
- Login admin tetap terpisah di `/video-ai/admin/login` (token
  `VIDEO_AI_ADMIN_TOKEN` di `.env`), tautan kecil **Admin** ada di
  footer halaman Video AI.
- Setelah `git pull`, jalankan `php artisan migrate` sekali untuk
  tabel `video_ai_customers` dan kolom `customer_id`.

### Login Google

Halaman login (`/video-ai/login`) dan daftar (`/video-ai/daftar`) punya
tombol **Masuk dengan Google** di samping login nomor WhatsApp. Alurnya
OAuth 2.0 / OpenID Connect manual (paket Socialite belum terpasang, jadi
tidak perlu install paket baru): pelanggan login di Google, Google
mengembalikan pelanggan ke `/video-ai/login/google/callback`, server
menukar kode jadi profil (nama + email terverifikasi), lalu:

- akun yang sudah terhubung Google itu langsung masuk;
- akun lama dengan email yang sama dihubungkan (`google_id` + `email`
  di tabel `video_ai_customers`);
- pelanggan baru dibuat otomatis, tanpa wajib nomor WA / kata sandi
  (kolom `whatsapp` dan `password` sekarang boleh kosong).

Bila kredensial Google belum diisi, tombol tetap tampil, tetapi diklik
memberi pesan jelas "Login Google belum aktif" dan pelanggan diarahkan
login pakai nomor WhatsApp.

#### Cara mengaktifkan (sekali saja, di Google Cloud Console)

1. Buka Google Cloud Console, buat/pilih project (mis. `webimanta`).
2. Menu **Google Auth Platform** (di tampilan lama: **APIs & Services →
   OAuth consent screen**). Isi nama aplikasi (mis. `Webimanta Video AI`)
   dan email dukungan. **Audience: External**. Bila statusnya masih
   **Testing**, hanya email yang didaftarkan sebagai *test user* yang
   bisa login; untuk pelanggan umum klik **Publish app** sampai status
   **In production**.
3. Menu **Google Auth Platform → Data Access**: pastikan scope
   `openid`, `email`, dan `profile` ada (tiga itu saja, tidak minta
   akses lain).
4. Menu **Google Auth Platform → Clients → Create client** (tampilan
   lama: **APIs & Services → Credentials → Create credentials → OAuth
   client ID**). **Application type: Web application**, nama bebas
   (mis. `Video AI Webimanta`).
5. Di **Authorized redirect URIs**, tambahkan alamat callback persis
   sama huruf per huruf dengan yang dipakai website:
   - Tes di laptop: `http://127.0.0.1:8000/video-ai/login/google/callback`
   - Produksi: `https://webimanta.id/video-ai/login/google/callback`
     (ganti domain bila Video AI nanti pindah domain sendiri).
   Boleh mendaftarkan dua-duanya sekaligus. `localhost` dan
   `127.0.0.1` dianggap alamat berbeda oleh Google, jadi pakai satu
   yang sama terus: buka website dari alamat yang sama dengan redirect
   URI-nya, jangan campur. **Authorized JavaScript origins** tidak
   wajib untuk alur ini; bila mau diisi, isi asal websitenya saja
   (mis. `http://127.0.0.1:8000` dan `https://webimanta.id`).
6. Klik **Create**. Google menampilkan **Client ID** dan
   **Client secret**. Salin keduanya langsung ke `.env` server, jangan
   kirim lewat chat dan jangan commit ke GitHub:

```
GOOGLE_CLIENT_ID=isi-client-id-dari-google
GOOGLE_CLIENT_SECRET=isi-client-secret-dari-google
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/video-ai/login/google/callback
```

   Di server produksi, `GOOGLE_REDIRECT_URI` diganti alamat produksi
   yang sama persis dengan yang didaftarkan di langkah 5.
7. Jalankan `php artisan migrate` lalu `php artisan config:clear`,
   buka `/video-ai/login`, klik **Masuk dengan Google**, pilih akun,
   dan pelanggan harus mendarat di `/video-ai/akun`.

Catatan: perubahan OAuth client di Google kadang butuh beberapa menit
sampai berlaku. Error `redirect_uri_mismatch` artinya alamat callback
di `.env`/website tidak sama persis dengan **Authorized redirect URIs**
di Google; samakan huruf per huruf (http/https, domain, port, dan
tanpa garis miring tambahan di akhir).
