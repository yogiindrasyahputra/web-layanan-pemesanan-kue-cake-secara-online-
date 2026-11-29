@extends('layouts.app')

@section('title', $pageTitle)
@section('meta-description', 'Lihat katalog lengkap roti sourdough, pastry, dan kue Bakery Artisan Bandung. Cari produk favorit dan susun pesanan Anda.')

@section('content')
    <section class="page-hero page-hero--compact">
        <p class="eyebrow">Dibuat segar setiap hari</p>
        <h1>Menu dari oven kami</h1>
        <p>Roti artisan, pastry berlapis, dan kue untuk momen sederhana maupun perayaan besar. Semua dibuat dalam jumlah kecil dengan bahan pilihan.</p>
        <span class="page-hero__note">9 pilihan · 3 kategori · dipanggang di Bandung</span>
    </section>
    <section class="section-pad catalog" aria-labelledby="catalog-title">
        <div class="catalog__intro">
            <div><p class="eyebrow">Pilih yang Anda suka</p><h2 id="catalog-title">Temukan sajian favorit</h2></div>
            <p>Gunakan pencarian untuk menemukan nama atau rasa, lalu pilih kategori untuk menjelajah koleksi kami.</p>
        </div>
        <div class="catalog-tools">
            <label class="search-field"><span class="sr-only">Cari menu</span><span aria-hidden="true">⌕</span><input type="search" data-product-search placeholder="Cari roti, pastry, kue..." autocomplete="off"></label>
            <label class="sort-field"><span>Urutkan</span><select data-product-sort aria-label="Urutkan menu"><option value="featured">Rekomendasi</option><option value="price-low">Harga terendah</option><option value="price-high">Harga tertinggi</option><option value="name">Nama A–Z</option></select></label>
        </div>
        <div class="filter-row" role="group" aria-label="Filter menu berdasarkan kategori">
            <button type="button" class="filter-chip is-selected" data-product-filter="Semua" aria-pressed="true">Semua menu <span>9</span></button>
            <button type="button" class="filter-chip" data-product-filter="Roti" aria-pressed="false">Roti <span>3</span></button>
            <button type="button" class="filter-chip" data-product-filter="Pastry" aria-pressed="false">Pastry <span>3</span></button>
            <button type="button" class="filter-chip" data-product-filter="Kue" aria-pressed="false">Kue <span>3</span></button>
        </div>
        <p class="catalog-count" data-product-count aria-live="polite"></p>
        <div class="product-grid product-grid--catalog" data-product-grid>
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <p class="empty-state" data-product-empty hidden>Tidak ada menu yang cocok. Coba kata kunci atau kategori lain.</p>
        <p class="catalog-note">Harga dapat berubah mengikuti ketersediaan bahan musiman. Untuk kue custom atau permintaan khusus, <a href="{{ route('contact') }}">hubungi tim kami</a>.</p>
    </section>
@endsection
