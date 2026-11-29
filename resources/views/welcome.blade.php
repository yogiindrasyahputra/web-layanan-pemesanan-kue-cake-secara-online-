@extends('layouts.app')

@section('title', $pageTitle)
@section('meta-description', 'Roti sourdough, pastry berlapis, dan kue artisan yang dipanggang segar setiap hari di Bandung. Temukan menu dan pesan favorit Anda.')

@section('content')
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero__grain" aria-hidden="true"></div>
        <img class="hero-photo hero-photo--bread" src="{{ asset('images/sourdough-hd.jpg') }}" alt="" fetchpriority="high">
        <img class="hero-photo hero-photo--cake" src="{{ asset('images/cake-hd.jpg') }}" alt="" fetchpriority="high">
        <img class="hero-photo hero-photo--croissant" src="{{ asset('images/pastries-hd.jpg') }}" alt="" fetchpriority="high">
        <img class="hero-photo hero-photo--basket" src="{{ asset('images/gallery-bread.jpg') }}" alt="" fetchpriority="high">
        <div class="hero-card">
            <p class="eyebrow">Resep keluarga · Bandung · Sejak 1990</p>
            <h1 id="hero-title">Freshly Baked,<br>Just for You!</h1>
            <p class="hero-card__copy">Mulai dari sourdough yang difermentasi perlahan hingga pastry berlapis mentega, setiap sajian kami dibuat dalam jumlah kecil dengan bahan pilihan dan perhatian pada setiap detail.</p>
            <div class="hero-actions">
                <a class="button" href="{{ route('menu') }}">Jelajahi Menu <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="{{ route('about') }}">Cerita di balik setiap roti</a>
            </div>
        </div>
        <span class="hero__note">Dibuat dengan cinta · Bandung</span>
    </section>

    <section class="why section-pad" aria-labelledby="why-title">
        <div class="section-heading reveal">
            <span class="round-mark" aria-hidden="true">✳</span>
            <p class="eyebrow">Kualitas yang terasa</p>
            <h2 id="why-title">Kebaikan yang dimulai dari dapur</h2>
            <p>Kami percaya roti yang baik membutuhkan waktu, bahan yang jujur, dan tangan yang sabar. Itulah alasan kami memanggang setiap hari, bukan menyimpan stok berhari-hari.</p>
        </div>
        <div class="benefits" aria-label="Keunggulan bakery">
            <article class="benefit reveal"><span class="benefit__number">01</span><h3>Segar dari oven</h3><p>Adonan disiapkan sebelum matahari terbit. Roti dan pastry dipanggang beberapa kali sehari supaya selalu ada pilihan hangat di etalase.</p></article>
            <article class="benefit reveal"><span class="benefit__number">02</span><h3>Bahan yang dipilih</h3><p>Kami menggunakan tepung pilihan, mentega berkualitas, buah musiman, dan starter alami—tanpa tambahan pengawet buatan.</p></article>
            <article class="benefit reveal"><span class="benefit__number">03</span><h3>Dibuat dengan teliti</h3><p>Resep keluarga dan keahlian baker kami menyatu dalam proses yang menghormati rasa, tekstur, dan waktu fermentasi.</p></article>
        </div>
    </section>

    <section class="menu-section section-pad" aria-labelledby="menu-title">
        <div class="section-heading section-heading--row reveal">
            <div><p class="eyebrow">Dari oven kami</p><h2 id="menu-title">Pilihan favorit</h2></div>
            <div><p>Temukan teman manis untuk sarapan, jeda sore, atau perayaan kecil bersama orang tersayang.</p><a class="text-link" href="{{ route('menu') }}">Lihat semua menu ↗</a></div>
        </div>
        <div class="product-grid">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>

    <section class="home-story section-pad">
        <div class="home-story__image reveal"><img src="{{ asset('images/bakery-interior-hd.jpg') }}" alt="Etalase bakery dengan roti yang baru dipanggang" loading="lazy"></div>
        <div class="home-story__copy reveal">
            <p class="eyebrow">Cerita dari dapur kami</p>
            <h2>Resep lama,<br>kehangatan baru.</h2>
            <p>Semua berawal dari dapur kecil keluarga. Sampai hari ini, tradisi itu tetap hidup dalam aroma roti yang keluar dari oven dan sapaan akrab untuk setiap tamu yang datang.</p>
            <p>Kami mengundang Anda untuk mampir, menikmati secangkir kopi segar, dan mengenal proses sederhana yang membuat setiap roti terasa istimewa.</p>
            <a class="button button--outline" href="{{ route('about') }}">Kenali kisah kami <span aria-hidden="true">↗</span></a>
        </div>
    </section>

    <section class="home-visit section-pad">
        <p class="eyebrow">Pintu kami selalu terbuka</p>
        <h2>Hangatnya bakery menanti Anda.</h2>
        <p>Temukan kami di Jl. Roti Manis No. 1, Bandung. Datang untuk sarapan, bawa pulang roti favorit, atau pesan kue untuk momen istimewa.</p>
        <div class="hero-actions">
            <a class="button" href="{{ route('contact') }}">Info kunjungan <span aria-hidden="true">↗</span></a>
            <a class="button button--light" href="{{ route('order') }}">Buat pesanan</a>
        </div>
    </section>
@endsection
