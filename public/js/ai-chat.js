/* Webimanta AI Chat Widget
   - Di server Laravel: mencoba proxy /api/chat (n8n) lebih dulu.
   - Di hosting statis (GitHub Pages): menjawab dari basis pengetahuan lokal.
*/
(function () {
    'use strict';

    var SESSION_ID = 'web-' + Math.random().toString(36).slice(2, 10);
    var WA = 'https://wa.me/628563020305?text=' + encodeURIComponent('Halo Webimanta, saya ingin berkonsultasi mengenai solusi digital bisnis saya.');

    var KNOWLEDGE = [
        { k: ['gajiku', 'hris', 'absensi', 'payroll', 'gaji', 'karyawan', 'slip'],
          a: 'Gajiku adalah aplikasi HRIS Webimanta: absensi online GPS & selfie, penghitungan gaji otomatis (termasuk pajak/BPJS), manajemen cuti & reimbursement, slip gaji digital PDF, dan aplikasi Android untuk karyawan. Aksesnya di gajiku.webimanta.id. Mau saya sambungkan ke tim untuk demo?' },
        { k: ['ticketku', 'tiket', 'ticketing', 'wisata', 'event', 'qr'],
          a: 'Ticketku adalah sistem e-ticketing untuk wisata & event: penjualan tiket online & offline, validasi QR Code instan, manajemen kuota & voucher, dan laporan pengunjung real-time. Aksesnya di ticketku.webimanta.id.' },
        { k: ['kasirku', 'kasir', 'pos', 'toko', 'inventori', 'stok', 'qris'],
          a: 'Kasirku adalah aplikasi POS untuk toko/retail: transaksi offline & online, inventori real-time, pembayaran QRIS & e-wallet, laporan penjualan harian/bulanan, dan multi-cabang. Aksesnya di kasirku.webimanta.id.' },
        { k: ['laundryku', 'laundry', 'cucian', 'kiloan'],
          a: 'Laundryku membantu operasional laundry kiloan & satuan: input order, tracking status cucian, notifikasi selesai ke pelanggan, laporan pendapatan harian, dan multi-cabang/multi-kasir. Aksesnya di laundry.webimanta.id.' },
        { k: ['apotekku', 'apotek', 'obat', 'resep', 'bpjs'],
          a: 'Apotekku adalah sistem apotek digital: manajemen stok obat, pencatatan resep dokter, alert kedaluwarsa otomatis, laporan penjualan, dan integrasi BPJS & asuransi. Aksesnya di apotik.webimanta.id.' },
        { k: ['harga', 'biaya', 'tarif', 'langganan', 'berapa', 'paket'],
          a: 'Webimanta memakai sistem langganan bulanan yang terjangkau, tanpa beli server fisik. Harga pastinya tergantung produk dan jumlah pengguna/cabang, jadi paling tepat tanya langsung ke tim kami via WhatsApp 0856-3020-305 — tanya-tanya dulu saja, tidak harus langsung pakai.' },
        { k: ['custom', 'website', 'aplikasi sendiri', 'bikin aplikasi', 'buat aplikasi', 'software house', 'erp', 'e-commerce', 'ecommerce'],
          a: 'Selain produk SaaS, Webimanta juga menerima pembuatan website & aplikasi custom: company profile, e-commerce, ERP, sistem rumah sakit, sampai marketplace, dengan desain UI/UX premium dan struktur SEO friendly. Ceritakan kebutuhanmu, nanti tim kami bantu estimasi.' },
        { k: ['demo', 'coba', 'trial', 'uji'],
          a: 'Bisa. Untuk demo produk mana pun (Gajiku, Ticketku, Kasirku, Laundryku, Apotekku), hubungi tim kami via WhatsApp 0856-3020-305, nanti dibantu aktivasi dan pendampingannya.' },
        { k: ['kontak', 'hubungi', 'whatsapp', 'wa', 'telepon', 'email', 'alamat', 'lokasi', 'semarang'],
          a: 'Webimanta Solusi Digital berlokasi di Semarang, Jawa Tengah. WhatsApp: 0856-3020-305, email: webimanta@gmail.com. Jam operasional Senin–Jumat 09.00–17.00 WIB.' },
        { k: ['halo', 'hai', 'hello', 'pagi', 'siang', 'sore', 'malam', 'assalamualaikum'],
          a: 'Halo! Saya asisten AI Webimanta. Saya bisa bantu jelaskan produk kami: Gajiku (HRIS), Ticketku (e-ticketing), Kasirku (POS), Laundryku, dan Apotekku — atau jasa pembuatan website/aplikasi custom. Mau tanya yang mana?' },
        { k: ['terima kasih', 'makasih', 'thanks', 'oke', 'ok'],
          a: 'Sama-sama! Kalau butuh penjelasan lebih detail atau mau demo, tim kami siap di WhatsApp 0856-3020-305.' }
    ];

    function localAnswer(text) {
        var t = ' ' + text.toLowerCase() + ' ';
        var best = null, bestScore = 0;
        KNOWLEDGE.forEach(function (item) {
            var score = 0;
            item.k.forEach(function (kw) { if (t.indexOf(kw) !== -1) score += kw.length; });
            if (score > bestScore) { bestScore = score; best = item; }
        });
        if (best) return best.a;
        return 'Pertanyaan bagus. Saya asisten AI Webimanta dan bisa bantu soal produk Gajiku, Ticketku, Kasirku, Laundryku, Apotekku, harga, demo, atau jasa custom. Untuk jawaban paling tepat, tim kami juga siap di WhatsApp 0856-3020-305.';
    }

    function el(tag, cls, html) {
        var e = document.createElement(tag);
        if (cls) e.className = cls;
        if (html) e.innerHTML = html;
        return e;
    }

    function build() {
        var wrap = el('div', 'ai-chat');
        wrap.innerHTML =
            '<button class="ai-chat-fab" aria-label="Chat dengan AI Webimanta">' +
            '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>' +
            '<span class="ai-chat-fab-label">Tanya AI</span></button>' +
            '<div class="ai-chat-panel" hidden>' +
            '<div class="ai-chat-head"><div><strong>Asisten AI Webimanta</strong><small>Online · balas seketika</small></div>' +
            '<button class="ai-chat-close" aria-label="Tutup chat">&times;</button></div>' +
            '<div class="ai-chat-body"></div>' +
            '<div class="ai-chat-quick"></div>' +
            '<form class="ai-chat-form"><input type="text" placeholder="Tulis pertanyaanmu..." autocomplete="off" maxlength="500">' +
            '<button type="submit" aria-label="Kirim"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg></button></form>' +
            '</div>';
        document.body.appendChild(wrap);

        var fab = wrap.querySelector('.ai-chat-fab');
        var panel = wrap.querySelector('.ai-chat-panel');
        var body = wrap.querySelector('.ai-chat-body');
        var quick = wrap.querySelector('.ai-chat-quick');
        var form = wrap.querySelector('.ai-chat-form');
        var input = form.querySelector('input');
        var greeted = false;

        function scrollDown() { body.scrollTop = body.scrollHeight; }

        function addMsg(text, who) {
            var m = el('div', 'ai-chat-msg ' + who);
            m.textContent = text;
            body.appendChild(m);
            scrollDown();
            return m;
        }

        function addWaButton() {
            var a = el('a', 'ai-chat-wa', 'Lanjut ke WhatsApp Tim Webimanta');
            a.href = WA; a.target = '_blank'; a.rel = 'noopener';
            body.appendChild(a);
            scrollDown();
        }

        ['Apa itu Gajiku?', 'Berapa harganya?', 'Mau demo', 'Kontak'].forEach(function (q) {
            var b = el('button', 'ai-chat-chip', q);
            b.type = 'button';
            b.addEventListener('click', function () { send(q); });
            quick.appendChild(b);
        });

        function reply(text) {
            var typing = addMsg('...', 'bot typing');
            var done = function (answer) {
                typing.remove();
                addMsg(answer, 'bot');
                if (/whatsapp|demo|harga/i.test(answer)) addWaButton();
            };
            // Coba AI sungguhan lewat proxy Laravel; gagal -> jawaban lokal.
            if (location.protocol.indexOf('http') === 0 && location.hostname.indexOf('github.io') === -1) {
                fetch('/api/chat', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ chatInput: text, sessionId: SESSION_ID, action: 'sendMessage' })
                }).then(function (r) {
                    if (!r.ok) throw new Error('proxy');
                    return r.json();
                }).then(function (data) {
                    var out = data.output || data.text || data.response || (Array.isArray(data) && data[0] && (data[0].output || data[0].text));
                    if (!out) throw new Error('empty');
                    done(String(out));
                }).catch(function () {
                    setTimeout(function () { done(localAnswer(text)); }, 500);
                });
            } else {
                setTimeout(function () { done(localAnswer(text)); }, 600);
            }
        }

        function send(text) {
            text = (text || '').trim();
            if (!text) return;
            addMsg(text, 'user');
            input.value = '';
            reply(text);
        }

        fab.addEventListener('click', function () { location.href = (location.pathname.indexOf('/dist/') !== -1 || location.hostname.indexOf('github.io') !== -1) ? 'chat.html' : '/tanya-ai'; return;
            panel.hidden = !panel.hidden;
            if (!panel.hidden) {
                input.focus();
                if (!greeted) {
                    greeted = true;
                    addMsg('Halo! Saya asisten AI Webimanta. Tanya soal Gajiku, Ticketku, Kasirku, Laundryku, Apotekku, harga, atau demo — saya jawab seketika.', 'bot');
                }
            }
        });
        wrap.querySelector('.ai-chat-close').addEventListener('click', function () { panel.hidden = true; });
        form.addEventListener('submit', function (e) { e.preventDefault(); send(input.value); });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', build);
    else build();
})();
