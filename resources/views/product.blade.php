@extends('layouts.app')

@section('title', $pageTitle)
@section('meta-description', $product['short'] . ' ' . $product['description'])

@section('content')
    <div class="breadcrumb"><a href="{{ route('home') }}">Beranda</a><span aria-hidden="true">/</span><a href="{{ route('menu') }}">Menu</a><span aria-hidden="true">/</span><span>{{ $product['name'] }}</span></div>
    <section class="product-detail section-pad">
        <div class="product-detail__image reveal"><img src="{{ asset($product['image']) }}" alt="{{ $product['alt'] }}" fetchpriority="high"></div>
        <div class="product-detail__copy reveal">
            <p class="eyebrow">{{ $product['category'] }} · Dipanggang segar</p>
            <h1>{{ $product['name'] }}</h1>
            <p class="product-detail__short">{{ $product['short'] }}</p>
            <p>{{ $product['description'] }}</p>
            <p class="product-detail__size">{{ $product['size'] }}</p>
            <strong class="product-detail__price">{{ $product['price_label'] }}</strong>
            <div class="product-detail__actions">
                <button class="button" type="button" data-add-to-cart data-slug="{{ $product['slug'] }}" data-url="{{ route('products.show', $product['slug']) }}" data-name="{{ $product['name'] }}" data-price="{{ $product['price'] }}" data-image="{{ asset($product['image']) }}">Tambah ke Pesanan <span aria-hidden="true">+</span></button>
                <a class="button button--outline" href="{{ route('order') }}">Lihat keranjang</a>
            </div>
            <p class="product-detail__note">Kami memanggang dalam batch kecil. Ketersediaan produk dapat berubah sepanjang hari; tim kami akan mengonfirmasi pesanan Anda melalui WhatsApp.</p>
        </div>
    </section>
    @if ($relatedProducts->isNotEmpty())
        <section class="section-pad related-products">
            <div class="section-heading section-heading--row"><div><p class="eyebrow">Dari kategori yang sama</p><h2>Anda mungkin juga suka</h2></div><a class="text-link" href="{{ route('menu') }}">Jelajahi menu ↗</a></div>
            <div class="product-grid">
                @foreach ($relatedProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif
@endsection
