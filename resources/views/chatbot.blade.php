<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tanya Asisten AI Webimanta Solusi Digital mengenai jasa pembuatan website dan produk SaaS terbaik kami.">
    <title>Webimanta AI Assistant — Asisten Digital Anda</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* ---- LAYOUT ---- */
        .chat-layout {
            display: flex;
            height: 100vh;
            padding-top: 60px;
        }

        /* ---- SIDEBAR ---- */
        .chat-sidebar {
            width: 280px;
            min-width: 280px;
            background: #fff;
            border-right: 1px solid #e5eaf0;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .sidebar-badge {
            display: inline-block;
            background: rgba(0,168,204,0.12);
            color: #00a8cc;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            margin-bottom: 0.75rem;
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #004aad;
            margin-bottom: 0.4rem;
        }

        .sidebar-desc {
            font-size: 0.82rem;
            color: #6b7a8d;
            line-height: 1.6;
            margin-bottom: 1.25rem;
        }

        .shortcuts-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9ca3af;
            margin-bottom: 0.5rem;
        }

        .shortcut-btn {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            width: 100%;
            padding: 0.6rem 0.75rem;
            background: #f7f9fc;
            border: none;
            border-radius: 8px;
            margin-bottom: 0.35rem;
            font-size: 0.82rem;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            text-align: left;
            transition: all 0.18s ease;
        }

        .shortcut-btn:hover {
            background: rgba(0,74,173,0.07);
            color: #004aad;
            transform: translateX(3px);
        }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid #e5eaf0;
            padding-top: 1rem;
        }

        .sidebar-footer p {
            font-size: 0.75rem;
            color: #9ca3af;
            margin-bottom: 0.5rem;
        }

        .wa-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            width: 100%;
            padding: 0.6rem 1rem;
            background: #fff;
            border: 1.5px solid #25d366;
            color: #128c3e;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .wa-btn:hover {
            background: #25d366;
            color: #fff;
        }

        /* ---- MAIN CHAT AREA ---- */
        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #f1f5f9;
        }

        /* Chat Header */
        .chat-header {
            background: #004aad;
            color: #fff;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .chat-header-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .chat-header-info h2 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.1rem;
        }

        .chat-header-info p {
            font-size: 0.75rem;
            opacity: 0.8;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .online-dot {
            width: 7px;
            height: 7px;
            background: #4ade80;
            border-radius: 50%;
            display: inline-block;
        }

        /* Messages Area */
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }

        /* Message Bubble */
        .msg {
            display: flex;
            gap: 0.6rem;
            align-items: flex-end;
            max-width: 85%;
        }

        .msg.bot { align-self: flex-start; }
        .msg.user { align-self: flex-end; flex-direction: row-reverse; }

        .msg-avatar {
            width: 30px;
            height: 30px;
            background: #004aad;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .msg-bubble {
            padding: 0.65rem 1rem;
            border-radius: 18px;
            font-size: 0.875rem;
            line-height: 1.55;
            word-break: break-word;
        }

        .msg.bot .msg-bubble {
            background: #fff;
            color: #1a202c;
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }

        .msg.user .msg-bubble {
            background: #00a8cc;
            color: #fff;
            border-bottom-right-radius: 4px;
        }

        /* Typing indicator */
        .typing-indicator {
            display: flex;
            gap: 0.6rem;
            align-items: center;
        }

        .typing-dots {
            display: flex;
            gap: 4px;
            background: #fff;
            padding: 0.6rem 1rem;
            border-radius: 18px;
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }

        .typing-dots span {
            width: 7px;
            height: 7px;
            background: #c0cad6;
            border-radius: 50%;
            animation: bounce 1.2s infinite;
        }

        .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes bounce {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-6px); background: #004aad; }
        }

        /* Input Area */
        .chat-input-area {
            background: #fff;
            border-top: 1px solid #e5eaf0;
            padding: 0.875rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-shrink: 0;
        }

        .chat-input-field {
            flex: 1;
            border: 1.5px solid #e5eaf0;
            border-radius: 24px;
            padding: 0.6rem 1rem;
            font-size: 0.875rem;
            font-family: inherit;
            outline: none;
            resize: none;
            transition: border-color 0.18s ease;
            max-height: 100px;
            overflow-y: auto;
            line-height: 1.5;
        }

        .chat-input-field:focus {
            border-color: #00a8cc;
        }

        .chat-input-field::placeholder {
            color: #9ca3af;
        }

        .send-btn {
            width: 42px;
            height: 42px;
            background: #00a8cc;
            border: none;
            border-radius: 50%;
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.18s ease;
        }

        .send-btn:hover:not(:disabled) {
            background: #0092b3;
            transform: scale(1.06);
        }

        .send-btn:disabled {
            background: #c0cad6;
            cursor: not-allowed;
        }

        .send-btn svg {
            width: 18px;
            height: 18px;
        }

        /* Error message */
        .msg-error .msg-bubble {
            background: #fff3f3;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        /* Powered by */
        .powered-by {
            text-align: center;
            font-size: 0.7rem;
            color: #c0cad6;
            padding: 0.3rem;
            flex-shrink: 0;
        }

        .powered-by a { color: #c0cad6; text-decoration: none; }
        .powered-by a:hover { color: #9ca3af; }

        /* Mobile floating sidebar toggle */
        .fab-sidebar {
            display: none;
            position: fixed;
            bottom: 80px;
            left: 12px;
            z-index: 300;
            width: 44px;
            height: 44px;
            background: #004aad;
            color: #fff;
            border: none;
            border-radius: 50%;
            font-size: 1.1rem;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,74,173,0.35);
            transition: all 0.2s ease;
            align-items: center;
            justify-content: center;
        }

        .fab-sidebar:hover { transform: scale(1.07); }

        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 250;
        }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 768px) {
            .chat-layout {
                padding-top: 70px;
            }

            .chat-sidebar {
                position: fixed;
                top: 70px;
                left: 0;
                bottom: 0;
                width: 270px;
                z-index: 260;
                transform: translateX(-100%);
                transition: transform 0.28s ease;
                box-shadow: 4px 0 20px rgba(0,0,0,0.15);
            }

            .chat-sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.visible {
                display: block;
            }

            .fab-sidebar {
                display: flex;
            }

            .chat-header {
                padding: 0.75rem 1rem;
            }

            .chat-messages {
                padding: 1rem;
            }

            .msg {
                max-width: 92%;
            }
        }

        @media (max-width: 480px) {
            .chat-input-area {
                padding: 0.65rem 0.75rem;
                width: 100%;
            }
            .chat-input-field {
                font-size: 16px; /* prevent iOS zoom */
            }
            .send-btn {
                width: 38px;
                height: 38px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar scrolled" id="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('images/logo.svg') }}" alt="Logo Webimanta" class="logo-icon">
                <span class="logo-text">webimanta</span>
            </a>
            <nav class="nav-links" id="navLinks">
                <a href="{{ route('home') }}" class="nav-link">Beranda</a>
                <a href="{{ route('home') }}#produk" class="nav-link">Produk</a>
                <a href="{{ route('home') }}#jasa-web" class="nav-link">Jasa Web</a>
                <a href="{{ route('home') }}#kontak" class="nav-link">Kontak</a>
                <a href="https://wa.me/628563020305?text=Halo%20Webimanta,%20saya%20ingin%20berkonsultasi." target="_blank" class="btn btn-primary btn-sm" style="margin-left:0.5rem;">Konsultasi Sekarang</a>
            </nav>
            <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <!-- MAIN LAYOUT -->
    <div class="chat-layout">

        <!-- SIDEBAR -->
        <aside class="chat-sidebar" id="chatSidebar">
            <div class="sidebar-body">
                <div>
                    <span class="sidebar-badge">AI Assistant</span>
                    <h3 class="sidebar-title">Webimanta Chatbot</h3>
                    <p class="sidebar-desc">Tanyakan kepada asisten pintar kami tentang pembuatan website, aplikasi Android/iOS kustom, atau integrasi sistem bisnis Anda.</p>

                    <p class="shortcuts-label">Coba Tanya Tentang:</p>

                    <button class="shortcut-btn" onclick="sendQuestion('Bagaimana cara menggunakan aplikasi HRIS Gajiku?')">
                        <span>💼</span> Aplikasi HRIS Gajiku
                    </button>
                    <button class="shortcut-btn" onclick="sendQuestion('Apakah sistem Ticketku mendukung validasi QR Code?')">
                        <span>🎟️</span> E-Ticketing Ticketku
                    </button>
                    <button class="shortcut-btn" onclick="sendQuestion('Apa kelebihan aplikasi POS Kasirku?')">
                        <span>🛒</span> Aplikasi Kasirku (POS)
                    </button>
                    <button class="shortcut-btn" onclick="sendQuestion('Berapa biaya pembuatan website custom?')">
                        <span>🌐</span> Jasa Website Custom
                    </button>
                    <button class="shortcut-btn" onclick="sendQuestion('Apa itu Laundryku dan bagaimana cara kerjanya?')">
                        <span>👕</span> Aplikasi Laundryku
                    </button>
                </div>

                <div class="sidebar-footer">
                    <p>Butuh bantuan developer langsung?</p>
                    <a href="https://wa.me/628563020305?text=Halo%20Webimanta,%20saya%20memerlukan%20bantuan%20teknis." target="_blank" class="wa-btn">
                        💬 Hubungi WhatsApp Developer
                    </a>
                </div>
            </div>
        </aside>

        <!-- CHAT AREA -->
        <main class="chat-main">
            <!-- Header -->
            <div class="chat-header">
                <div class="chat-header-avatar">🤖</div>
                <div class="chat-header-info">
                    <h2>Webimanta AI Assistant</h2>
                    <p><span class="online-dot"></span> Online · Siap membantu Anda</p>
                </div>
            </div>

            <!-- Messages -->
            <div class="chat-messages" id="chatMessages">
                <div class="msg bot">
                    <div class="msg-avatar">🤖</div>
                    <div class="msg-bubble">Halo! 👋 Saya Asisten AI Webimanta.</div>
                </div>
                <div class="msg bot">
                    <div class="msg-avatar">🤖</div>
                    <div class="msg-bubble">Ada yang bisa saya bantu mengenai produk SaaS atau jasa pembuatan website kami?</div>
                </div>
            </div>

            <!-- Input -->
            <div class="chat-input-area">
                <textarea
                    id="chatInput"
                    class="chat-input-field"
                    placeholder="Ketik pertanyaan Anda..."
                    rows="1"
                    aria-label="Pesan chat"
                ></textarea>
                <button class="send-btn" id="sendBtn" aria-label="Kirim pesan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
            </div>

            <div class="powered-by">Powered by <a href="https://n8n.io" target="_blank">n8n</a> + Groq AI</div>
        </main>
    </div>

    <!-- Mobile overlay & FAB -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <button class="fab-sidebar" id="fabSidebar" title="Info Produk">ℹ️</button>

    <script>
        // ============================================================
        // CONFIGURATION
        // Gunakan proxy Laravel (/api/chat) agar tidak kena CORS
        // ============================================================
        const PROXY_URL  = "{{ route('chat.proxy') }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";
        const SESSION_ID = 'session_' + Math.random().toString(36).substr(2, 9);

        // ============================================================
        // DOM ELEMENTS
        // ============================================================
        const chatMessages = document.getElementById('chatMessages');
        const chatInput    = document.getElementById('chatInput');
        const sendBtn      = document.getElementById('sendBtn');

        // ============================================================
        // SEND MESSAGE
        // ============================================================
        async function sendMessage(text) {
            if (!text.trim() || sendBtn.disabled) return;

            // Append user message
            appendMessage(text.trim(), 'user');
            chatInput.value = '';
            autoResize(chatInput);

            // Disable input while waiting
            sendBtn.disabled = true;
            chatInput.disabled = true;

            // Show typing indicator
            const typingEl = showTyping();

            try {
                const response = await fetch(PROXY_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        chatInput: text.trim(),
                        sessionId: SESSION_ID,
                        action: 'sendMessage'
                    })
                });

                typingEl.remove();

                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }

                const data = await response.json();
                const reply = data.output || data.message || data.text || data.response || 'Maaf, saya tidak dapat memproses permintaan Anda saat ini.';
                appendMessage(reply, 'bot');

            } catch (err) {
                typingEl.remove();
                appendMessage('Maaf, terjadi kesalahan koneksi. Silakan coba lagi atau hubungi kami via WhatsApp.', 'bot', true);
                console.error('Chat error:', err);
            } finally {
                sendBtn.disabled = false;
                chatInput.disabled = false;
                chatInput.focus();
            }
        }

        // ============================================================
        // APPEND MESSAGE BUBBLE
        // ============================================================
        function appendMessage(text, role, isError = false) {
            const wrapper = document.createElement('div');
            wrapper.className = 'msg ' + role + (isError ? ' msg-error' : '');

            const avatar = document.createElement('div');
            avatar.className = 'msg-avatar';
            avatar.textContent = role === 'bot' ? '🤖' : '👤';

            const bubble = document.createElement('div');
            bubble.className = 'msg-bubble';
            // Allow simple markdown-style line breaks
            bubble.innerHTML = text.replace(/\n/g, '<br>');

            wrapper.appendChild(avatar);
            wrapper.appendChild(bubble);
            chatMessages.appendChild(wrapper);
            scrollToBottom();
        }

        // ============================================================
        // TYPING INDICATOR
        // ============================================================
        function showTyping() {
            const wrapper = document.createElement('div');
            wrapper.className = 'msg bot typing-indicator';

            const avatar = document.createElement('div');
            avatar.className = 'msg-avatar';
            avatar.textContent = '🤖';

            const dots = document.createElement('div');
            dots.className = 'typing-dots';
            dots.innerHTML = '<span></span><span></span><span></span>';

            wrapper.appendChild(avatar);
            wrapper.appendChild(dots);
            chatMessages.appendChild(wrapper);
            scrollToBottom();
            return wrapper;
        }

        function scrollToBottom() {
            requestAnimationFrame(() => {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            });
        }

        // ============================================================
        // SHORTCUT QUESTIONS
        // ============================================================
        window.sendQuestion = function(text) {
            closeSidebar();
            chatInput.value = text;
            sendMessage(text);
        };

        // ============================================================
        // AUTO RESIZE TEXTAREA
        // ============================================================
        function autoResize(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 100) + 'px';
        }

        chatInput.addEventListener('input', () => autoResize(chatInput));

        // ============================================================
        // EVENT LISTENERS
        // ============================================================
        sendBtn.addEventListener('click', () => sendMessage(chatInput.value));

        chatInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage(chatInput.value);
            }
        });

        // ============================================================
        // MOBILE SIDEBAR TOGGLE
        // ============================================================
        const sidebar        = document.getElementById('chatSidebar');
        const overlay        = document.getElementById('sidebarOverlay');
        const fabBtn         = document.getElementById('fabSidebar');

        function openSidebar()  { sidebar.classList.add('open'); overlay.classList.add('visible'); }
        function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('visible'); }

        fabBtn.addEventListener('click', () => sidebar.classList.contains('open') ? closeSidebar() : openSidebar());
        overlay.addEventListener('click', closeSidebar);

        // ============================================================
        // NAVBAR HAMBURGER
        // ============================================================
        const menuToggle = document.getElementById('menuToggle');
        const navLinks   = document.getElementById('navLinks');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                menuToggle.classList.toggle('active');
                navLinks.classList.toggle('active');
            });
        }
    </script>

</body>
</html>
