<?php

/**
 * Build Static HTML/CSS/JS export for Webimanta Solusi Digital
 * Exports entire Laravel site to pure static files in /dist/ and packages into a ZIP
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Define data products as configured in routes/web.php
$products = [
    'gajiku' => [
        'slug'     => 'gajiku',
        'name'     => 'Gajiku',
        'badge'    => 'Aplikasi HRIS',
        'icon'     => '💼',
        'tagline'  => 'Solusi HR & Penggajian terintegrasi untuk pengelolaan karyawan, absensi, dan slip gaji digital.',
        'color'    => '#4f46e5',
        'domain'   => 'gajiku.webimanta.id',
        'url'      => 'https://gajiku.webimanta.id',
        'features' => [
            'Absensi Online GPS & Selfie',
            'Penghitungan Gaji Otomatis',
            'Manajemen Cuti & Reimbursement',
            'Slip Gaji Digital (PDF)',
            'Terintegrasi Mobile App Android',
        ],
    ],
    'ticketku' => [
        'slug'     => 'ticketku',
        'name'     => 'Ticketku',
        'badge'    => 'Sistem E-Ticketing',
        'icon'     => '🎟️',
        'tagline'  => 'Manajemen tiket pintar untuk wisata & event dengan validasi QR Code secara instan.',
        'color'    => '#0ea5e9',
        'domain'   => 'ticketku.webimanta.id',
        'url'      => 'https://ticketku.webimanta.id',
        'features' => [
            'Penjualan Tiket Online & Offline',
            'Validasi Cepat via QR Code',
            'Manajemen Kuota & Vouchering',
            'Laporan Pengunjung Real-time',
            'Terintegrasi Mobile App Android',
        ],
    ],
    'kasirku' => [
        'slug'     => 'kasirku',
        'name'     => 'Kasirku',
        'badge'    => 'Point of Sale (POS)',
        'icon'     => '🛒',
        'tagline'  => 'Aplikasi kasir digital untuk transaksi cepat, inventori real-time, dan laporan keuangan.',
        'color'    => '#f59e0b',
        'domain'   => 'kasirku.webimanta.id',
        'url'      => 'https://kasirku.webimanta.id',
        'features' => [
            'Transaksi Offline & Online',
            'Manajemen Inventori & Stok',
            'Dukungan QRIS & E-Wallet',
            'Laporan Penjualan Harian & Bulanan',
            'Terintegrasi Mobile App Android',
        ],
    ],
    'laundryku' => [
        'slug'     => 'laundryku',
        'name'     => 'Laundryku',
        'badge'    => 'Manajemen Laundry',
        'icon'     => '🧺',
        'tagline'  => 'Sistem manajemen laundry kiloan & satuan dengan tracking cucian dan notifikasi otomatis.',
        'color'    => '#06b6d4',
        'domain'   => 'laundry.webimanta.id',
        'url'      => 'https://laundry.webimanta.id',
        'features' => [
            'Input Order Kiloan & Satuan',
            'Tracking Status Cucian',
            'Notifikasi Selesai ke Pelanggan',
            'Laporan Pendapatan Harian',
            'Multi-Cabang & Multi-Kasir',
        ],
    ],
    'apotekku' => [
        'slug'     => 'apotekku',
        'name'     => 'Apotekku',
        'badge'    => 'Manajemen Apotek',
        'icon'     => '💊',
        'tagline'  => 'Sistem apotek digital untuk stok obat, resep dokter, dan alert kedaluwarsa otomatis.',
        'color'    => '#10b981',
        'domain'   => 'apotik.webimanta.id',
        'url'      => 'https://apotik.webimanta.id',
        'features' => [
            'Manajemen Stok Obat',
            'Pencatatan Resep Dokter',
            'Alert Kedaluwarsa Otomatis',
            'Laporan Penjualan Apotek',
            'Integrasi BPJS & Asuransi',
        ],
    ],
];

$distDir = __DIR__ . '/dist';

// Helper to ensure directory exists
function ensureDir($dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

// Helper to recursively delete a directory
function deleteDir($dir) {
    if (!is_dir($dir)) return;
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getRealPath()) : unlink($item->getRealPath());
    }
    rmdir($dir);
}

// Clean dist/ before every build to remove stale files/folders
echo "Cleaning dist/...\n";
deleteDir($distDir);

// Create fresh dist directory structure
ensureDir($distDir);
ensureDir($distDir . '/css');
ensureDir($distDir . '/js');
ensureDir($distDir . '/images');
ensureDir($distDir . '/produk');

// Copy static assets from public/
copy(__DIR__ . '/public/favicon.ico', $distDir . '/favicon.ico');
copy(__DIR__ . '/public/robots.txt', $distDir . '/robots.txt');
copy(__DIR__ . '/public/css/style.css', $distDir . '/css/style.css');

$images = glob(__DIR__ . '/public/images/*');
foreach ($images as $img) {
    copy($img, $distDir . '/images/' . basename($img));
}

// Create dedicated JS file
$jsContent = <<<'JS'
document.addEventListener('DOMContentLoaded', function() {
    // Navbar Scroll Effect
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // Mobile Menu Toggle
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', function() {
            menuToggle.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        // Close menu when clicking link
        const links = document.querySelectorAll('.nav-link');
        links.forEach(link => {
            link.addEventListener('click', () => {
                menuToggle.classList.remove('active');
                navLinks.classList.remove('active');
            });
        });
    }

    // Scrollspy - Highlight active nav item
    const sections = document.querySelectorAll('section');
    const navItems = document.querySelectorAll('.nav-link');

    if (sections.length > 0 && navItems.length > 0) {
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (window.scrollY >= (sectionTop - 150)) {
                    current = section.getAttribute('id');
                }
            });

            navItems.forEach(item => {
                item.classList.remove('active');
                if (item.getAttribute('href') && item.getAttribute('href').slice(1) === current) {
                    item.classList.add('active');
                }
            });
        });
    }

    // Contact Form Interactive Behavior
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const name = document.getElementById('formName').value;
            const email = document.getElementById('formEmail').value;
            const company = document.getElementById('formCompany').value;
            const message = document.getElementById('formMessage').value;

            // Build WhatsApp URL
            const waNumber = '628563020305';
            const text = `Halo Webimanta, saya ingin berkonsultasi.%0A%0ANama: ${encodeURIComponent(name)}%0AEmail: ${encodeURIComponent(email)}%0APerusahaan: ${encodeURIComponent(company ? company : '-')}%0A%0APesan:%0A${encodeURIComponent(message)}`;
            const waUrl = `https://wa.me/${waNumber}?text=${text}`;

            // Open WhatsApp in a new tab
            window.open(waUrl, '_blank');

            // Reset Form
            contactForm.reset();
        });
    }
});
JS;

file_put_contents($distDir . '/js/main.js', $jsContent);

echo "Assets and JS created.\n";

// Function to clean up Blade output for root index.html
function cleanRootHtml($html) {
    // Replace asset helper output with relative paths
    $html = preg_replace('#https?://[^/]+/images/#', 'images/', $html);
    $html = preg_replace('#https?://[^/]+/css/#', 'css/', $html);
    $html = preg_replace('#https?://[^/]+/js/#', 'js/', $html);
    $html = str_replace(['http://localhost', 'http://127.0.0.1:8000'], '', $html);

    // Replace Laravel route URLs with relative URLs
    $html = str_replace('https://webimanta.id/privacy-policy', 'privacy-policy.html', $html);
    $html = str_replace('href="/privacy-policy"', 'href="privacy-policy.html"', $html);

    $html = str_replace('https://webimanta.id/terms-conditions', 'terms-conditions.html', $html);
    $html = str_replace('href="/terms-conditions"', 'href="terms-conditions.html"', $html);

    $html = preg_replace('#https://webimanta\.id/produk/([a-zA-Z0-9_-]+)#', 'produk/$1.html', $html);
    $html = preg_replace('#href="/produk/([^"]+)"#', 'href="produk/$1.html"', $html);

    $html = str_replace('href="/"', 'href="index.html"', $html);

    // Remove Tanya AI elements
    // 1. Remove nav Tanya AI link
    $html = preg_replace('#<a href="[^"]*chatbot[^"]*" class="nav-link"[^>]*>.*?Tanya AI\s*</a>#s', '', $html);

    // 2. Remove hero Tanya AI CTA button
    $html = preg_replace('#<a href="[^"]*chatbot[^"]*" class="btn"[^>]*>.*?Tanya AI Chatbot.*?</a>#s', '', $html);

    // 3. Remove floating Telegram Tanya AI button
    $html = preg_replace('#<!-- --- FLOATING TELEGRAM CHATBOT --- -->\s*<a href="[^"]*chatbot[^"]*".*?</a>#s', '', $html);
    $html = preg_replace('#<a href="[^"]*chatbot[^"]*" class="telegram-float".*?</a>#s', '', $html);

    // Replace inline script with external script tag
    $html = preg_replace('#<!-- --- INTERACTIVE JAVASCRIPT --- -->\s*<script>.*?</script>#s', '<script src="js/main.js"></script>', $html);

    return $html;
}

// Function to clean up Blade output for subpages
function cleanSubpageHtml($html, $depth = 1) {
    $prefix = $depth === 0 ? '' : str_repeat('../', $depth);

    // Replace asset helper output with relative prefix
    $html = preg_replace('#https?://[^/]+/images/#', $prefix . 'images/', $html);
    $html = preg_replace('#https?://[^/]+/css/#', $prefix . 'css/', $html);
    $html = preg_replace('#https?://[^/]+/js/#', $prefix . 'js/', $html);
    $html = str_replace(['http://localhost', 'http://127.0.0.1:8000'], '', $html);

    // Replace internal routes
    $html = str_replace('https://webimanta.id/privacy-policy', $prefix . 'privacy-policy.html', $html);
    $html = str_replace('href="/privacy-policy"', 'href="' . $prefix . 'privacy-policy.html"', $html);

    $html = str_replace('https://webimanta.id/terms-conditions', $prefix . 'terms-conditions.html', $html);
    $html = str_replace('href="/terms-conditions"', 'href="' . $prefix . 'terms-conditions.html"', $html);

    $html = preg_replace('#https://webimanta\.id/produk/([a-zA-Z0-9_-]+)#', $prefix . 'produk/$1.html', $html);
    $html = preg_replace('#href="/produk/([^"]+)"#', 'href="' . $prefix . 'produk/$1.html"', $html);

    // Replace home references (e.g. https://webimanta.id#kontak or href="https://webimanta.id")
    $html = str_replace('https://webimanta.id#', $prefix . 'index.html#', $html);
    $html = str_replace('https://webimanta.id/#', $prefix . 'index.html#', $html);
    $html = str_replace('href="https://webimanta.id"', 'href="' . $prefix . 'index.html"', $html);
    $html = str_replace('href="https://webimanta.id/"', 'href="' . $prefix . 'index.html"', $html);
    $html = str_replace('href="/"', 'href="' . $prefix . 'index.html"', $html);
    $html = str_replace('href="/#', 'href="' . $prefix . 'index.html#', $html);

    // Remove Tanya AI & AI Assistant
    $html = preg_replace('#<a href="[^"]*chatbot[^"]*" class="nav-link"[^>]*>.*?Tanya AI\s*</a>#s', '', $html);
    $html = preg_replace('#<a href="[^"]*chatbot[^"]*" class="btn"[^>]*>.*?Tanya AI Chatbot.*?</a>#s', '', $html);
    $html = preg_replace('#<!-- --- FLOATING TELEGRAM CHATBOT --- -->\s*<a href="[^"]*chatbot[^"]*".*?</a>#s', '', $html);
    $html = preg_replace('#<a href="[^"]*chatbot[^"]*" class="telegram-float".*?</a>#s', '', $html);
    
    // Remove "AI Assistant" link in footer of product access page
    $html = preg_replace('#&nbsp;·&nbsp;\s*<a href="[^"]*chatbot[^"]*">AI Assistant</a>#', '', $html);
    $html = preg_replace('#<a href="[^"]*chatbot[^"]*">AI Assistant</a>\s*&nbsp;·&nbsp;#', '', $html);

    return $html;
}

// 1. Render and write Welcome / Index
echo "Rendering Welcome...\n";
$welcomeHtml = view('welcome')->render();
$cleanWelcome = cleanRootHtml($welcomeHtml);
file_put_contents($distDir . '/index.html', $cleanWelcome);

// 2. Render and write Privacy Policy
echo "Rendering Privacy Policy...\n";
$privacyHtml = view('privacy')->render();
file_put_contents($distDir . '/privacy-policy.html', cleanSubpageHtml($privacyHtml, 0));

// 3. Render and write Terms & Conditions
echo "Rendering Terms...\n";
$termsHtml = view('terms')->render();
file_put_contents($distDir . '/terms-conditions.html', cleanSubpageHtml($termsHtml, 0));

// 4. Render and write Product Access Pages
foreach ($products as $slug => $product) {
    echo "Rendering Product: $slug...\n";
    $otherProducts = collect($products)
        ->filter(fn($p) => $p['slug'] !== $slug)
        ->map(fn($p) => ['slug' => $p['slug'], 'name' => $p['name'], 'icon' => $p['icon']])
        ->values()
        ->toArray();

    $productHtml = view('product-access', compact('product', 'otherProducts'))->render();

    file_put_contents($distDir . "/produk/{$slug}.html", cleanSubpageHtml($productHtml, 1));
}

// 5. Create optimized .htaccess for Apache / cPanel
$htaccess = <<<'HTACCESS'
# Webimanta Solusi Digital - Static Hosting .htaccess
# Optimized for high performance, clean URLs, and security

<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /

    # Redirect /index.html to root /
    RewriteCond %{THE_REQUEST} ^[A-Z]{3,}\s/+(.*?/)index\.html[?\s] [NC]
    RewriteRule ^ %1 [R=301,L]

    # Support clean URLs without .html extension
    # If requesting a path that exists with .html appended, rewrite internally
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{DOCUMENT_ROOT}/$1.html -f
    RewriteRule ^(.*)$ $1.html [L]

    # Support product clean URLs e.g. /produk/gajiku -> /produk/gajiku.html
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{DOCUMENT_ROOT}/produk/$1.html -f
    RewriteRule ^produk/(.*)$ produk/$1.html [L]
</IfModule>

# GZIP Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css application/javascript application/json image/svg+xml
</IfModule>

# Browser Caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/svg+xml "access plus 1 year"
    ExpiresByType image/x-icon "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresDefault "access plus 2 days"
</IfModule>

# Security Headers
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>
HTACCESS;

file_put_contents($distDir . '/.htaccess', $htaccess);

// 6. Create ZIP archive for instant upload to hosting
$zipFile = __DIR__ . '/webimanta-static-hosting.zip';
if (file_exists($zipFile)) {
    unlink($zipFile);
}

$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($distDir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $name => $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($distDir) + 1);
            $zipPath = str_replace('\\', '/', $relativePath);
            $zip->addFile($filePath, $zipPath);
        }
    }
    $zip->close();
    echo "ZIP archive successfully created: webimanta-static-hosting.zip (" . round(filesize($zipFile)/1024, 2) . " KB)\n";
} else {
    echo "Failed to create ZIP archive.\n";
}

echo "All tasks completed successfully!\n";
