@extends('layouts.app')

@section('title', $pageTitle)
@section('meta-description', 'Kenali kisah Bakery Artisan Bandung dan tradisi memanggang keluarga yang kami jaga sejak 1990.')

@section('content')
    <section class="page-hero page-hero--about">
        <p class="eyebrow">Cerita dari dapur kami</p>
        <h1>Resep lama,<br>kehangatan baru.</h1>
        <p>Lebih dari tiga dekade, kami menjaga satu hal sederhana: membuat roti yang baik dengan waktu, bahan, dan perhatian yang layak.</p>
    </section>
    <section class="story section-pad about-story">
        <div class="story__copy">
            <p class="eyebrow">Sejak 1990</p>
            <h2>Dari dapur keluarga ke meja Anda</h2>
            <p>Bakery Artisan bermula dari dapur kecil keluarga yang setiap paginya dipenuhi aroma roti. Resep pertama ditulis di buku catatan yang kini sudah lusuh, tetapi prinsipnya tidak pernah berubah: pilih bahan dengan cermat, beri adonan waktu untuk berkembang, dan sajikan yang terbaik.</p>
            <p>Hari ini kami masih memulai pagi sebelum toko dibuka. Starter sourdough dirawat setiap hari, mentega dilipat perlahan ke dalam adonan pastry, dan kue dihias satu per satu oleh tangan para baker kami.</p>
            <p>Kami tumbuh bersama lingkungan sekitar. Bagi kami, toko roti bukan hanya tempat membeli sarapan, tetapi ruang untuk bertemu, merayakan kabar baik, dan membawa pulang sedikit kehangatan.</p>
        </div>
        <div class="story-collage" aria-label="Suasana bakery dan hasil panggangan">
            <img class="story-collage__shop" src="{{ asset('images/bakery-interior-hd.jpg') }}" alt="Etalase bakery berisi roti artisan" loading="lazy">
            <img class="story-collage__tart" src="{{ asset('images/sourdough-hd.jpg') }}" alt="Roti artisan yang baru dipanggang" loading="lazy">
            <img class="story-collage__croissant" src="{{ asset('images/gallery-pastry-hd.jpg') }}" alt="Cookies cokelat artisan" loading="lazy">
            <span class="story-stamp" aria-hidden="true">BAKED<br>WITH LOVE</span>
        </div>
    </section>
    <section class="values-section section-pad">
        <div class="section-heading"><p class="eyebrow">Cara kami memanggang</p><h2>Hal-hal kecil yang membuat perbedaan</h2></div>
        <div class="benefits">
            <article class="benefit"><span class="benefit__number">01</span><h3>Waktu adalah bahan</h3><p>Fermentasi yang sabar membangun rasa dan aroma. Kami tidak terburu-buru melewati tahap yang membuat roti terasa istimewa.</p></article>
            <article class="benefit"><span class="benefit__number">02</span><h3>Kenali setiap bahan</h3><p>Kami memilih bahan berdasarkan rasa, kesegaran, dan asalnya. Saat buah sedang musim, ia mendapat tempat di tart dan isian kami.</p></article>
            <article class="benefit"><span class="benefit__number">03</span><h3>Bagikan kebaikan</h3><p>Setiap sajian dibuat untuk dinikmati bersama. Kami berusaha menjadi tetangga yang baik bagi lingkungan Bandung.</p></article>
        </div>
    </section>
    <section class="home-visit section-pad">
        <p class="eyebrow">Mampir kapan saja</p><h2>Kenangan berikutnya dimulai di sini.</h2>
        <p>Lihat proses dan suasana kami melalui galeri, atau datang langsung untuk menemukan roti hangat yang baru keluar dari oven.</p>
        <div class="hero-actions"><a class="button" href="{{ route('gallery') }}">Lihat galeri</a><a class="button button--light" href="{{ route('contact') }}">Temukan lokasi</a></div>
    </section>
@endsection
