<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f1e8">
    <meta name="description" content="@yield('meta-description', 'Roti dan kue artisan yang dipanggang segar setiap hari dengan bahan pilihan. Temukan favorit Anda di Bakery Artisan Bandung.')">
    <title>@yield('title', 'Bakery Artisan — Roti Segar Setiap Hari')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-whatsapp-number="6281234567890">
    <a class="skip-link" href="#konten">Lewati ke konten utama</a>
    <div class="announcement" aria-label="Informasi toko">
        <p>Pesan online hari ini &amp; dapatkan diskon 10%</p>
        <div class="announcement__details">
            <a href="{{ route('contact') }}">⌖ Jl. Roti Manis No. 1, Bandung</a>
            <a href="tel:+62221234567">☎ (022) 123-4567</a>
            <a href="https://instagram.com" target="_blank" rel="noreferrer" aria-label="Instagram, buka di tab baru">◎</a>
        </div>
    </div>
    <header class="site-header">
        <div class="nav-shell">
            <a class="brand" href="{{ route('home') }}" aria-label="Bakery Artisan — beranda">
                <span class="brand__name">BAKERY</span>
                <span class="brand__tagline">ARTISAN BREADS</span>
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Buka navigasi">
                <span></span><span></span>
            </button>
            <nav class="primary-nav" id="primary-nav" aria-label="Navigasi utama">
                <a @class(['is-active' => request()->routeIs('home')]) href="{{ route('home') }}">Beranda</a>
                <a @class(['is-active' => request()->routeIs('menu', 'products.show')]) href="{{ route('menu') }}">Menu</a>
                <a @class(['is-active' => request()->routeIs('about')]) href="{{ route('about') }}">Tentang</a>
                <a @class(['is-active' => request()->routeIs('gallery')]) href="{{ route('gallery') }}">Galeri</a>
                <a @class(['is-active' => request()->routeIs('contact')]) href="{{ route('contact') }}">Kontak</a>
                <a class="button button--small" href="{{ route('order') }}">Pesan <span class="cart-indicator" data-cart-count aria-live="polite">0</span></a>
            </nav>
        </div>
    </header>
    <main id="konten">
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="footer-main">
            <div class="footer-brand">
                <a class="brand brand--footer" href="{{ route('home') }}">
                    <span class="brand__name">BAKERY</span>
                    <span class="brand__tagline">ARTISAN BREADS</span>
                </a>
                <p>Menyajikan kebahagiaan dalam setiap gigitan sejak 1990. Kami memanggang dalam jumlah kecil setiap hari agar setiap roti sampai di meja Anda dalam keadaan segar.</p>
                <div class="social-links" aria-label="Media sosial">
                    <a href="https://instagram.com" target="_blank" rel="noreferrer" aria-label="Instagram, buka di tab baru">◎</a>
                    <a href="https://facebook.com" target="_blank" rel="noreferrer" aria-label="Facebook, buka di tab baru">f</a>
                </div>
            </div>
            <div class="footer-links">
                <h2>Jelajahi</h2>
                <a href="{{ route('menu') }}">Menu roti &amp; kue</a>
                <a href="{{ route('about') }}">Cerita kami</a>
                <a href="{{ route('gallery') }}">Galeri</a>
                <a href="{{ route('contact') }}">Kontak &amp; lokasi</a>
                <a href="{{ route('order') }}">Keranjang &amp; pemesanan</a>
            </div>
            <div class="footer-contact">
                <div>
                    <h2>Jam buka</h2>
                    <p>Senin–Jumat: 07.00–20.00 WIB</p>
                    <p>Sabtu–Minggu: 06.00–21.00 WIB</p>
                </div>
                <div>
                    <h2>Hubungi kami</h2>
                    <a href="mailto:hello@artisanbakery.co.id">hello@artisanbakery.co.id</a>
                    <a href="tel:+6281234567890">+62 812 3456 7890</a>
                    <a href="https://maps.google.com/?q=Jl.+Roti+Manis+No.+1,+Bandung" target="_blank" rel="noreferrer">Jl. Roti Manis No. 1, Bandung ↗</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} Bakery Artisan Bandung. Dipanggang dengan sepenuh hati.</p>
        </div>
    </footer>
    <dialog class="lightbox" data-gallery-dialog aria-label="Pratinjau foto galeri">
        <button class="lightbox__close" type="button" data-gallery-close aria-label="Tutup foto">×</button>
        <img src="" alt="" data-gallery-image>
        <p data-gallery-caption></p>
    </dialog>
    <div class="site-toast" data-site-toast role="status" aria-live="polite"></div>
</body>
</html>
