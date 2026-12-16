<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tanya AI — Webimanta Solusi Digital</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--blue:#4f46e5;--cyan:#06b6d4;--ink:#0f172a;--muted:#64748b;--line:#e2e8f0;--bg:#f0f2f5}
body{font-family:'Plus Jakarta Sans',system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:var(--bg);color:var(--ink);height:100dvh;display:flex;flex-direction:column}
.topbar{height:56px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:12px;padding:0 16px;flex:none;z-index:5}
.topbar img{width:34px;height:34px}
.topbar .brand{font-weight:800;font-size:18px;color:var(--ink);text-decoration:none}
.topbar .brand span{color:var(--cyan)}
.topbar .spacer{flex:1}
.topbar a.home{color:var(--blue);font-weight:700;text-decoration:none;font-size:14px}
.layout{flex:1;display:flex;min-height:0;max-width:1280px;width:100%;margin:0 auto;background:#fff}
@media(min-width:900px){.layout{margin:16px auto;border-radius:16px;overflow:hidden;box-shadow:0 12px 40px rgba(15,23,42,.12);height:calc(100dvh - 88px);flex:none}}
/* ===== Kiri: daftar percakapan ===== */
.sidebar{width:340px;flex:none;border-right:1px solid var(--line);display:flex;flex-direction:column;background:#fff}
.sidebar-head{padding:16px 16px 8px}
.sidebar-head h1{font-size:22px}
.search{margin:10px 16px 12px;position:relative}
.search input{width:100%;border:none;background:var(--bg);border-radius:999px;padding:10px 14px 10px 38px;font-size:14px;outline:none;font-family:inherit}
.search svg{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--muted)}
.conv-list{flex:1;overflow-y:auto;padding:4px 8px 12px}.conv-list{scrollbar-width:none;-ms-overflow-style:none}.conv-list::-webkit-scrollbar{display:none;width:0;height:0}
.conv{display:flex;gap:12px;align-items:center;width:100%;text-align:left;background:none;border:none;padding:10px;border-radius:12px;cursor:pointer;font-family:inherit}
.conv:hover{background:#f1f5f9}
.conv.active{background:#eef2ff}
.avatar{width:52px;height:52px;border-radius:50%;flex:none;display:flex;align-items:center;justify-content:center;color:#fff;font-size:22px;position:relative}
.avatar .dot{position:absolute;right:1px;bottom:1px;width:13px;height:13px;border-radius:50%;background:#22c55e;border:2px solid #fff}
.conv-main{flex:1;min-width:0}
.conv-name{font-weight:700;font-size:15px;display:flex;justify-content:space-between;gap:8px}
.conv-name time{font-size:12px;color:var(--muted);font-weight:500;flex:none}
.conv-preview{font-size:13px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:2px}
.conv.unread .conv-preview{color:var(--ink);font-weight:700}
.badge{background:var(--blue);color:#fff;font-size:11px;font-weight:800;min-width:20px;height:20px;border-radius:999px;display:flex;align-items:center;justify-content:center;padding:0 6px;flex:none}
/* ===== Kanan: ruang chat ===== */
.chatpane{flex:1;display:flex;flex-direction:column;min-width:0;background:#fff}
.chat-head{height:64px;flex:none;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:12px;padding:0 16px;box-shadow:0 1px 6px rgba(15,23,42,.05)}
.back{display:none;background:none;border:none;cursor:pointer;color:var(--blue);padding:6px}
.chat-head .avatar{width:42px;height:42px;font-size:18px}
.chat-head .who{flex:1;min-width:0}
.chat-head .who strong{display:block;font-size:16px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.chat-head .who small{color:#16a34a;font-size:12px}
.head-actions{display:flex;gap:4px}
.head-actions a,.head-actions button{width:38px;height:38px;border-radius:50%;border:none;background:none;color:var(--blue);cursor:pointer;display:flex;align-items:center;justify-content:center;text-decoration:none}
.head-actions a:hover,.head-actions button:hover{background:#eef2ff}
.messages{flex:1;overflow-y:auto;padding:18px 16px;display:flex;flex-direction:column;gap:4px}
.day{align-self:center;background:#e2e8f0;color:#475569;font-size:12px;font-weight:600;border-radius:999px;padding:4px 12px;margin:8px 0 14px}
.row{display:flex;gap:8px;align-items:flex-end;max-width:78%}
.row.me{align-self:flex-end;flex-direction:row-reverse}
.row .mini{width:28px;height:28px;border-radius:50%;flex:none;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px}
.bubble{padding:10px 14px;border-radius:18px;font-size:15px;line-height:1.55;white-space:pre-wrap;word-break:break-word}
.row.bot .bubble{background:#eef0f3;color:var(--ink);border-bottom-left-radius:6px}
.row.me .bubble{background:linear-gradient(135deg,var(--blue),var(--cyan));color:#fff;border-bottom-right-radius:6px}
.meta{font-size:11px;color:var(--muted);margin:2px 36px 10px}
.row.me + .meta{align-self:flex-end;margin-right:4px}
.typing{display:flex;gap:4px;padding:14px}
.typing i{width:8px;height:8px;border-radius:50%;background:#94a3b8;animation:blink 1.2s infinite}
.typing i:nth-child(2){animation-delay:.2s}.typing i:nth-child(3){animation-delay:.4s}
@keyframes blink{0%,80%,100%{opacity:.25;transform:translateY(0)}40%{opacity:1;transform:translateY(-3px)}}
.quick{display:flex;gap:8px;flex-wrap:wrap;padding:10px 16px 4px}
.chip{border:1px solid #c7d2fe;background:#eef2ff;color:#4338ca;border-radius:999px;padding:7px 13px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit}
.chip:hover{background:#e0e7ff}
.composer{flex:none;display:flex;gap:10px;align-items:flex-end;padding:12px 16px calc(12px + env(safe-area-inset-bottom));border-top:1px solid var(--line)}
.composer textarea{flex:1;border:none;background:var(--bg);border-radius:22px;padding:12px 16px;font-size:15px;font-family:inherit;resize:none;outline:none;max-height:120px;line-height:1.4}
.send{width:44px;height:44px;flex:none;border:none;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--cyan));color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center}
.send:disabled{opacity:.45;cursor:default}
.wa-link{align-self:flex-start;margin:2px 0 10px 36px;background:#22c55e;color:#fff;text-decoration:none;font-size:13px;font-weight:700;padding:9px 15px;border-radius:999px}
/* ===== Mobile ===== */
@media(max-width:899px){
  .sidebar{width:100%}
  .chatpane{display:none;width:100%}
  body.in-chat .sidebar{display:none}
  body.in-chat .chatpane{display:flex}
  .back{display:flex}
  .row{max-width:88%}
  .topbar .brand{font-size:16px}
}

html,body{overflow-x:hidden}
.sidebar{min-width:0;overflow:hidden}
.conv{max-width:100%;overflow:hidden}
.conv-main{overflow:hidden}
.conv-name span,.conv-name{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.conv-preview{display:block;max-width:100%}
.messages{scrollbar-width:none;-ms-overflow-style:none}
.messages::-webkit-scrollbar{display:none;width:0;height:0}
</style>
</head>
<body>
<header class="topbar">
  <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none">
    <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta">
    <span class="brand">webimanta <span>· Tanya AI</span></span>
  </a>
  <div class="spacer"></div>
  <a class="home" href="{{ route('home') }}">← Kembali ke Beranda</a>
</header>

<div class="layout">
  <!-- KIRI -->
  <aside class="sidebar">
    <div class="sidebar-head"><h1>Chat</h1></div>
    <div class="search">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.5" y2="16.5"></line></svg>
      <input id="searchInput" type="text" placeholder="Cari percakapan..." autocomplete="off">
    </div>
    <nav class="conv-list" id="convList"></nav>
  </aside>

  <!-- KANAN -->
  <main class="chatpane">
    <div class="chat-head">
      <button class="back" id="backBtn" aria-label="Kembali ke daftar chat">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
      </button>
      <div class="avatar" id="headAvatar">🤖</div>
      <div class="who"><strong id="headName">Asisten AI Webimanta</strong><small>● Online · balas seketika</small></div>
      <div class="head-actions">
        <a id="waHead" href="#" target="_blank" rel="noopener" aria-label="WhatsApp tim Webimanta" title="WhatsApp">
          <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
        </a>
        <button id="clearBtn" aria-label="Hapus riwayat chat ini" title="Hapus riwayat">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
        </button>
      </div>
    </div>

    <div class="messages" id="messages"></div>
    <div class="quick" id="quick"></div>

    <form class="composer" id="composer">
      <textarea id="input" rows="1" placeholder="Tulis pesan..." maxlength="500"></textarea>
      <button class="send" id="sendBtn" type="submit" aria-label="Kirim pesan">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
      </button>
    </form>
  </main>
</div>

<script src="{{ asset('js/chat-page.js') }}"></script>
</body>
</html>
