<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Akses Dashboard {{ $product['name'] }} — {{ $product['tagline'] }} | Webimanta Solusi Digital">
    <title>Akses {{ $product['name'] }} — Webimanta Solusi Digital</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        /* Glowing background shapes */
        .glow-bg {
            position: absolute;
            top: 20%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, {{ $product['color'] }}2d 0%, transparent 70%);
            z-index: 0;
            pointer-events: none;
            filter: blur(50px);
        }

        /* Navbar */
        .access-nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            height: 70px;
            display: flex;
            align-items: center;
        }

        .access-nav .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 1.5rem;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .nav-logo img { height: 32px; }
        .nav-logo span {
            font-weight: 800;
            font-size: 1.2rem;
            color: #fff;
            letter-spacing: -0.025em;
        }

        .nav-back {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .nav-back:hover { 
            color: {{ $product['color'] }}; 
        }

        /* Main Container */
        .page-wrapper {
            flex: 1;
            padding-top: 90px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .page-content {
            width: 100%;
            max-width: 580px;
            padding: 2rem 1.5rem;
        }

        /* Access Card (Glassmorphic) */
        .access-card {
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            border-radius: 28px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .access-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, transparent, {{ $product['color'] }}, transparent);
        }

        /* Product Header inside Card */
        .card-header-product {
            margin-bottom: 2rem;
        }

        .product-badge {
            display: inline-block;
            background: {{ $product['color'] }}20;
            color: {{ $product['color'] }};
            border: 1px solid {{ $product['color'] }}40;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.35rem 1rem;
            border-radius: 999px;
            margin-bottom: 1.25rem;
        }

        .product-icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, {{ $product['color'] }}20, {{ $product['color'] }}40);
            border: 2px solid {{ $product['color'] }}60;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1.25rem;
            box-shadow: 0 10px 25px -5px {{ $product['color'] }}40;
        }

        .product-name {
            font-size: 2.25rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
        }

        .product-tagline {
            font-size: 0.95rem;
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        /* Features List */
        .features-box {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 16px;
            padding: 1.25rem;
            margin-bottom: 2rem;
            text-align: left;
        }

        .features-box-title {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 0.75rem;
        }

        .feature-list-gate {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.5rem;
        }

        .feature-list-gate li {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.875rem;
            color: #cbd5e1;
        }

        .feature-list-gate li::before {
            content: '✓';
            color: {{ $product['color'] }};
            font-weight: bold;
            font-size: 0.95rem;
        }

        /* Access Locked Banner */
        .lock-banner {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #ef444415;
            border: 1px solid #ef444430;
            color: #f87171;
            padding: 0.5rem 1rem;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .lock-banner svg {
            color: #f87171;
            animation: pulse 2s infinite;
        }

        .access-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 0.75rem;
        }

        .access-desc {
            font-size: 0.9rem;
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 0.875rem;
            margin-bottom: 2rem;
        }

        .btn-wa {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            padding: 1rem 1.5rem;
            background: #22c55e;
            color: #fff;
            border-radius: 16px;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 10px 20px -5px rgba(34, 197, 94, 0.4);
        }

        .btn-wa:hover {
            background: #16a34a;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -5px rgba(34, 197, 94, 0.5);
        }

        .btn-product {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 16px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-product:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .btn-back-home {
            padding: 0.875rem 1.5rem;
            background: transparent;
            color: #64748b;
            border: none;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .btn-back-home:hover {
            color: #cbd5e1;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.06);
        }

        /* Domain Display */
        .domain-footer {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8rem;
            color: #475569;
            background: rgba(15, 23, 42, 0.3);
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            margin-top: 1rem;
        }

        /* Other Products Grid */
        .other-products {
            margin-top: 3rem;
            width: 100%;
        }

        .other-products h4 {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            margin-bottom: 1.25rem;
            text-align: center;
        }

        .other-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }

        .other-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            background: rgba(30, 41, 59, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 14px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .other-link:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: {{ $product['color'] }}60;
            color: #fff;
            transform: translateY(-2px);
        }

        /* Footer */
        .page-footer {
            text-align: center;
            padding: 3rem 1.5rem 2rem;
            font-size: 0.8rem;
            color: #475569;
            width: 100%;
            margin-top: auto;
        }

        .page-footer a { 
            color: #64748b; 
            text-decoration: none; 
            font-weight: 600;
        }
        
        .page-footer a:hover {
            color: #cbd5e1;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 640px) {
            .access-card {
                padding: 1.75rem;
                border-radius: 20px;
            }

            .product-name {
                font-size: 1.85rem;
            }

            .other-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="glow-bg"></div>

    <!-- NAVBAR -->
    <nav class="access-nav">
        <div class="container">
            <a href="{{ route('home') }}" class="nav-logo">
                <img src="{{ asset('images/logo.svg') }}" alt="Webimanta Logo">
                <span>webimanta</span>
            </a>
            <a href="{{ route('home') }}#produk" class="nav-back">
                ← Kembali
            </a>
        </div>
    </nav>

    <div class="page-wrapper">
        <div class="page-content">
            
            <!-- Access Card (Centered Single Column) -->
            <div class="access-card">
                
                <div class="card-header-product">
                    <span class="product-badge">{{ $product['badge'] }}</span>
                    <div class="product-icon-wrapper">{{ $product['icon'] }}</div>
                    <h1 class="product-name">{{ $product['name'] }}</h1>
                    <p class="product-tagline">{{ $product['tagline'] }}</p>
                </div>

                <!-- Features list in box -->
                <div class="features-box">
                    <div class="features-box-title">Fitur Utama:</div>
                    <ul class="feature-list-gate">
                        @foreach($product['features'] as $feature)
                            <li>{{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>

                <!-- Lock Status Banner -->
                <div class="lock-banner">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    Akses Dibatasi (Admin Only)
                </div>

                <p class="access-desc">
                    Untuk masuk ke dashboard <strong>{{ $product['name'] }}</strong>, Anda memerlukan konfirmasi dan aktivasi akun oleh tim admin Webimanta.
                </p>

                <!-- Actions -->
                <div class="action-buttons">
                    <a href="https://wa.me/628563020305?text=Halo%20Webimanta,%20saya%20ingin%20mengakses%20dashboard%20{{ urlencode($product['name']) }}%20({{ $product['domain'] }}).%20Mohon%20bantuan%20aktivasi%20akun%20saya."
                       target="_blank" class="btn-wa">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                        </svg>
                        Hubungi Admin (WhatsApp)
                    </a>

                    <div class="divider">sudah memiliki akun?</div>

                    <a href="{{ $product['url'] }}" target="_blank" class="btn-product">
                        🔑 Masuk ke Dashboard
                    </a>

                    <a href="{{ route('home') }}" class="btn-back-home">
                        Kembali ke Halaman Utama
                    </a>
                </div>

                <div class="domain-footer">
                    🌐 {{ $product['domain'] }}
                </div>
            </div>

            <!-- Other Products -->
            <div class="other-products">
                <h4>Akses Layanan Lainnya</h4>
                <div class="other-grid">
                    @foreach($otherProducts as $other)
                        <a href="{{ route('product.access', $other['slug']) }}" class="other-link">
                            {{ $other['icon'] }} {{ $other['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>

        </div>

        <footer class="page-footer">
            &copy; {{ date('Y') }} <a href="{{ route('home') }}">Webimanta Solusi Digital</a>. All rights reserved.<br>
            <a href="{{ route('home') }}#kontak">Kontak Kami</a> &nbsp;·&nbsp; <a href="{{ route('chatbot') }}">AI Assistant</a>
        </footer>
    </div>

</body>
</html>
