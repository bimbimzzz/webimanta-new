/* Halaman Chat AI Webimanta — inbox gaya Messenger.
   Kiri: daftar percakapan per topik. Kanan: ruang chat.
   Di server Laravel mencoba proxy /api/chat (n8n); di statis menjawab lokal. */
(function () {
    'use strict';

    var WA = 'https://wa.me/628563020305?text=' + encodeURIComponent('Halo Webimanta, saya ingin berkonsultasi mengenai solusi digital bisnis saya.');
    var SESSION_ID = 'web-' + Math.random().toString(36).slice(2, 10);

    var THREADS = [
        { id: 'umum', name: 'Asisten AI Webimanta', icon: '🤖', color: 'linear-gradient(135deg,#4f46e5,#06b6d4)',
          greet: 'Halo! Saya asisten AI Webimanta. Tanya apa saja soal produk kami — Gajiku, Ticketku, Kasirku, Laundryku, Apotekku — harga, demo, atau jasa custom. Saya jawab seketika.',
          quick: ['Apa saja produknya?', 'Berapa harganya?', 'Mau demo', 'Kontak'] },
        { id: 'gajiku', name: 'Gajiku · HRIS', icon: '💼', color: '#4f46e5',
          greet: 'Halo, ini ruang chat Gajiku — aplikasi HRIS untuk absensi GPS & selfie, gaji otomatis, cuti, dan slip gaji digital. Mau tanya fitur apa?',
          quick: ['Fitur absensinya gimana?', 'Bisa hitung BPJS?', 'Mau demo Gajiku'] },
        { id: 'ticketku', name: 'Ticketku · E-Ticketing', icon: '🎟️', color: '#0ea5e9',
          greet: 'Halo, ini ruang chat Ticketku — e-ticketing wisata & event dengan validasi QR Code. Mau tanya apa?',
          quick: ['Validasi QR gimana?', 'Bisa jual offline?', 'Mau demo Ticketku'] },
        { id: 'kasirku', name: 'Kasirku · POS', icon: '🛒', color: '#f59e0b',
          greet: 'Halo, ini ruang chat Kasirku — aplikasi kasir POS dengan inventori real-time dan QRIS. Mau tanya apa?',
          quick: ['Bisa offline?', 'Multi-cabang bisa?', 'Mau demo Kasirku'] },
        { id: 'laundryku', name: 'Laundryku', icon: '🧺', color: '#06b6d4',
          greet: 'Halo, ini ruang chat Laundryku — kelola laundry kiloan & satuan, tracking cucian, notifikasi selesai. Mau tanya apa?',
          quick: ['Tracking cucian gimana?', 'Notifikasi ke pelanggan?', 'Mau demo Laundryku'] },
        { id: 'apotekku', name: 'Apotekku', icon: '💊', color: '#10b981',
          greet: 'Halo, ini ruang chat Apotekku — stok obat, resep dokter, alert kedaluwarsa, integrasi BPJS. Mau tanya apa?',
          quick: ['Alert kedaluwarsa?', 'Integrasi BPJS?', 'Mau demo Apotekku'] },
        { id: 'harga', name: 'Harga & Demo', icon: '🏷️', color: '#e11d48',
          greet: 'Halo! Di sini khusus tanya harga langganan dan jadwal demo. Produk mana yang kamu minati?',
          quick: ['Harga Gajiku?', 'Harga Kasirku?', 'Jadwalkan demo'] }
    ];

    var KNOWLEDGE = [
        { k: ['gajiku', 'hris', 'absensi', 'payroll', 'gaji', 'karyawan', 'slip', 'bpjs', 'pajak', 'cuti'],
          a: 'Gajiku adalah aplikasi HRIS Webimanta: absensi online GPS & selfie, penghitungan gaji otomatis termasuk pajak/BPJS, manajemen cuti & reimbursement, slip gaji digital PDF, dan aplikasi Android untuk karyawan. Aksesnya di gajiku.webimanta.id.' },
        { k: ['ticketku', 'tiket', 'ticketing', 'wisata', 'event', 'qr', 'voucher', 'kuota'],
          a: 'Ticketku adalah sistem e-ticketing untuk wisata & event: penjualan tiket online & offline, validasi QR Code instan, manajemen kuota & voucher, dan laporan pengunjung real-time. Aksesnya di ticketku.webimanta.id.' },
        { k: ['kasirku', 'kasir', 'pos', 'toko', 'inventori', 'stok', 'qris', 'offline', 'cabang'],
          a: 'Kasirku adalah aplikasi POS untuk toko/retail: transaksi offline & online, inventori real-time, pembayaran QRIS & e-wallet, laporan penjualan harian/bulanan, dan multi-cabang. Aksesnya di kasirku.webimanta.id.' },
        { k: ['laundryku', 'laundry', 'cucian', 'kiloan', 'tracking', 'notifikasi'],
          a: 'Laundryku membantu operasional laundry kiloan & satuan: input order, tracking status cucian, notifikasi selesai ke pelanggan, laporan pendapatan harian, dan multi-cabang/multi-kasir. Aksesnya di laundry.webimanta.id.' },
        { k: ['apotekku', 'apotek', 'obat', 'resep', 'kedaluwarsa', 'expired'],
          a: 'Apotekku adalah sistem apotek digital: manajemen stok obat, pencatatan resep dokter, alert kedaluwarsa otomatis, laporan penjualan, dan integrasi BPJS & asuransi. Aksesnya di apotik.webimanta.id.' },
        { k: ['harga', 'biaya', 'tarif', 'langganan', 'berapa', 'paket'],
          a: 'Webimanta memakai sistem langganan bulanan yang terjangkau, tanpa beli server fisik. Harga pastinya tergantung produk dan jumlah pengguna/cabang, jadi paling tepat tanya langsung ke tim kami via WhatsApp 0856-3020-305 — tanya-tanya dulu saja, tidak harus langsung pakai.' },
        { k: ['custom', 'website', 'aplikasi sendiri', 'bikin aplikasi', 'buat aplikasi', 'software house', 'erp', 'e-commerce', 'ecommerce'],
          a: 'Selain produk SaaS, Webimanta juga menerima pembuatan website & aplikasi custom: company profile, e-commerce, ERP, sistem rumah sakit, sampai marketplace, dengan desain UI/UX premium dan struktur SEO friendly.' },
        { k: ['demo', 'coba', 'trial', 'uji', 'jadwalkan'],
          a: 'Bisa. Untuk demo produk mana pun (Gajiku, Ticketku, Kasirku, Laundryku, Apotekku), hubungi tim kami via WhatsApp 0856-3020-305, nanti dibantu aktivasi dan pendampingannya.' },
        { k: ['kontak', 'hubungi', 'whatsapp', 'wa', 'telepon', 'email', 'alamat', 'lokasi', 'semarang'],
          a: 'Webimanta Solusi Digital berlokasi di Semarang, Jawa Tengah. WhatsApp: 0856-3020-305, email: webimanta@gmail.com. Jam operasional Senin–Jumat 09.00–17.00 WIB.' },
        { k: ['produk', 'apa saja', 'layanan'],
          a: 'Produk Webimanta ada lima: Gajiku (HRIS & payroll), Ticketku (e-ticketing), Kasirku (POS kasir), Laundryku (manajemen laundry), dan Apotekku (manajemen apotek). Plus jasa pembuatan website/aplikasi custom. Klik percakapan di sebelah kiri untuk tanya per produk.' },
        { k: ['halo', 'hai', 'hello', 'pagi', 'siang', 'sore', 'malam', 'assalamualaikum'],
          a: 'Halo! Senang bisa membantu. Mau tanya produk, harga, atau demo yang mana?' },
        { k: ['terima kasih', 'makasih', 'thanks', 'oke', 'ok'],
          a: 'Sama-sama! Kalau butuh penjelasan lebih detail atau mau demo, tim kami siap di WhatsApp 0856-3020-305.' }
    ];

    function localAnswer(text, thread) {
        var t = ' ' + text.toLowerCase() + ' ';
        var best = null, bestScore = 0;
        KNOWLEDGE.forEach(function (item) {
            var score = 0;
            item.k.forEach(function (kw) { if (t.indexOf(kw) !== -1) score += kw.length; });
            if (score > bestScore) { bestScore = score; best = item; }
        });
        if (best) return best.a;
        if (thread && thread.id !== 'umum') {
            return 'Untuk pertanyaan itu, jawaban paling tepat ada di tim kami — tapi saya bisa bantu soal fitur, harga, dan demo ' + thread.name.split(' ·')[0] + '. Atau lanjut ke WhatsApp 0856-3020-305 ya.';
        }
        return 'Pertanyaan bagus. Saya bisa bantu soal produk Gajiku, Ticketku, Kasirku, Laundryku, Apotekku, harga, demo, atau jasa custom. Untuk jawaban paling tepat, tim kami juga siap di WhatsApp 0856-3020-305.';
    }

    /* ---------- state ---------- */
    var state = {};
    try { state = JSON.parse(localStorage.getItem('webimanta-chat') || '{}'); } catch (e) { state = {}; }
    THREADS.forEach(function (th) {
        if (!state[th.id]) state[th.id] = { msgs: [{ who: 'bot', text: th.greet, ts: Date.now() }], unread: th.id === 'umum' ? 0 : 1 };
    });
    var activeId = 'umum';

    function save() { try { localStorage.setItem('webimanta-chat', JSON.stringify(state)); } catch (e) {} }
    function threadById(id) { return THREADS.filter(function (t) { return t.id === id; })[0]; }
    function fmtTime(ts) {
        var d = new Date(ts);
        return ('0' + d.getHours()).slice(-2) + ':' + ('0' + d.getMinutes()).slice(-2);
    }

    /* ---------- elemen ---------- */
    var convList = document.getElementById('convList');
    var messages = document.getElementById('messages');
    var quick = document.getElementById('quick');
    var input = document.getElementById('input');
    var sendBtn = document.getElementById('sendBtn');
    document.getElementById('waHead').href = WA;

    function renderList(filter) {
        convList.innerHTML = '';
        THREADS.forEach(function (th) {
            if (filter && th.name.toLowerCase().indexOf(filter) === -1) return;
            var st = state[th.id];
            var last = st.msgs[st.msgs.length - 1];
            var btn = document.createElement('button');
            btn.className = 'conv' + (th.id === activeId ? ' active' : '') + (st.unread ? ' unread' : '');
            btn.innerHTML =
                '<span class="avatar" style="background:' + th.color + '">' + th.icon + '<span class="dot"></span></span>' +
                '<span class="conv-main"><span class="conv-name">' + th.name + '<time>' + fmtTime(last.ts) + '</time></span>' +
                '<span class="conv-preview">' + (last.who === 'me' ? 'Kamu: ' : '') + last.text.replace(/</g, '&lt;') + '</span></span>' +
                (st.unread ? '<span class="badge">' + st.unread + '</span>' : '');
            btn.addEventListener('click', function () { openThread(th.id); });
            convList.appendChild(btn);
        });
        if (!convList.children.length) {
            convList.innerHTML = '<p style="padding:16px;color:#64748b;font-size:14px">Tidak ada percakapan yang cocok.</p>';
        }
    }

    function renderMessages() {
        var th = threadById(activeId);
        document.getElementById('headName').textContent = th.name;
        var ha = document.getElementById('headAvatar');
        ha.textContent = th.icon;
        ha.style.background = th.color;
        messages.innerHTML = '<div class="day">Hari ini</div>';
        state[activeId].msgs.forEach(function (m) { appendBubble(m, th); });
        quick.innerHTML = '';
        th.quick.forEach(function (q) {
            var b = document.createElement('button');
            b.className = 'chip'; b.type = 'button'; b.textContent = q;
            b.addEventListener('click', function () { send(q); });
            quick.appendChild(b);
        });
        messages.scrollTop = messages.scrollHeight;
    }

    function appendBubble(m, th) {
        var row = document.createElement('div');
        row.className = 'row ' + (m.who === 'me' ? 'me' : 'bot');
        if (m.who !== 'me') {
            var mini = document.createElement('span');
            mini.className = 'mini'; mini.style.background = th.color; mini.textContent = th.icon;
            row.appendChild(mini);
        }
        var bubble = document.createElement('div');
        bubble.className = 'bubble';
        bubble.textContent = m.text;
        row.appendChild(bubble);
        messages.appendChild(row);
        var meta = document.createElement('div');
        meta.className = 'meta';
        meta.textContent = fmtTime(m.ts) + (m.who === 'me' ? ' · Terkirim' : '');
        messages.appendChild(meta);
        if (m.who === 'bot' && /whatsapp|demo|harga/i.test(m.text)) {
            var a = document.createElement('a');
            a.className = 'wa-link'; a.href = WA; a.target = '_blank'; a.rel = 'noopener';
            a.textContent = 'Lanjut ke WhatsApp Tim Webimanta';
            messages.appendChild(a);
        }
    }

    function openThread(id) {
        activeId = id;
        state[id].unread = 0;
        save();
        renderList(document.getElementById('searchInput').value.trim().toLowerCase());
        renderMessages();
        document.body.classList.add('in-chat');
        input.focus();
    }

    function reply(text) {
        var th = threadById(activeId);
        var row = document.createElement('div');
        row.className = 'row bot';
        row.innerHTML = '<span class="mini" style="background:' + th.color + '">' + th.icon + '</span>' +
            '<div class="bubble typing"><i></i><i></i><i></i></div>';
        messages.appendChild(row);
        messages.scrollTop = messages.scrollHeight;

        var done = function (answer) {
            row.remove();
            var m = { who: 'bot', text: answer, ts: Date.now() };
            state[activeId].msgs.push(m);
            save();
            appendBubble(m, th);
            renderList(document.getElementById('searchInput').value.trim().toLowerCase());
            messages.scrollTop = messages.scrollHeight;
        };

        if (location.protocol.indexOf('http') === 0 && location.hostname.indexOf('github.io') === -1) {
            fetch('/api/chat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ chatInput: text, sessionId: SESSION_ID + '-' + activeId, action: 'sendMessage' })
            }).then(function (r) {
                if (!r.ok) throw new Error('proxy');
                return r.json();
            }).then(function (data) {
                var out = data.output || data.text || data.response || (Array.isArray(data) && data[0] && (data[0].output || data[0].text));
                if (!out) throw new Error('empty');
                done(String(out));
            }).catch(function () {
                setTimeout(function () { done(localAnswer(text, th)); }, 700);
            });
        } else {
            setTimeout(function () { done(localAnswer(text, th)); }, 900);
        }
    }

    function send(text) {
        text = (text || '').trim();
        if (!text) return;
        var m = { who: 'me', text: text, ts: Date.now() };
        state[activeId].msgs.push(m);
        save();
        appendBubble(m, threadById(activeId));
        renderList(document.getElementById('searchInput').value.trim().toLowerCase());
        messages.scrollTop = messages.scrollHeight;
        input.value = '';
        autoGrow();
        reply(text);
    }

    function autoGrow() {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 120) + 'px';
        sendBtn.disabled = !input.value.trim();
    }

    document.getElementById('composer').addEventListener('submit', function (e) {
        e.preventDefault();
        send(input.value);
    });
    input.addEventListener('input', autoGrow);
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(input.value); }
    });
    document.getElementById('backBtn').addEventListener('click', function () {
        document.body.classList.remove('in-chat');
    });
    document.getElementById('searchInput').addEventListener('input', function (e) {
        renderList(e.target.value.trim().toLowerCase());
    });
    document.getElementById('clearBtn').addEventListener('click', function () {
        var th = threadById(activeId);
        state[activeId] = { msgs: [{ who: 'bot', text: th.greet, ts: Date.now() }], unread: 0 };
        save();
        renderMessages();
        renderList('');
    });

    renderList('');
    renderMessages();
    autoGrow();
    if (window.innerWidth >= 900) input.focus();
})();
