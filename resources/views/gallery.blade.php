@extends('layouts.app')

@section('title', $pageTitle)
@section('meta-description', 'Jelajahi galeri roti sourdough, pastry, kue, dan suasana dapur Bakery Artisan Bandung.')

@section('content')
    <section class="page-hero page-hero--compact">
        <p class="eyebrow">Dari oven ke meja Anda</p>
        <h1>Sepotong kehangatan hari ini</h1>
        <p>Setiap foto menangkap sedikit dari rutinitas kami: adonan yang tumbuh semalaman, pastry yang dipanggang pagi-pagi, dan kue yang dibuat untuk dirayakan.</p>
        <span class="page-hero__note">Pilih foto untuk melihat lebih dekat</span>
    </section>
    <section class="section-pad gallery-page">
        <div class="gallery-grid gallery-grid--page">
            @foreach ($photos as $index => $photo)
                <figure class="gallery-item gallery-item--page reveal">
                    <button class="gallery-open" type="button" data-gallery-open data-image="{{ asset($photo['image']) }}" data-caption="{{ $photo['caption'] }}" aria-label="Perbesar foto: {{ $photo['caption'] }}">
                        <img src="{{ asset($photo['image']) }}" alt="{{ $photo['alt'] }}" loading="lazy" decoding="async">
                        <span class="gallery-item__zoom" aria-hidden="true">↗</span>
                    </button>
                    <figcaption>{{ $photo['caption'] }}</figcaption>
                </figure>
            @endforeach
        </div>
        <div class="gallery-note"><p class="eyebrow">Semua dibuat segar</p><p>Menu mengikuti musim dan ketersediaan bahan. Hubungi kami untuk kue khusus atau pesanan dalam jumlah banyak.</p><a class="text-link" href="{{ route('contact') }}">Bicarakan pesanan Anda ↗</a></div>
    </section>
@endsection
