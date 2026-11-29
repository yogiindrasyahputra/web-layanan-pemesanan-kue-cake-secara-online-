@extends('layouts.app')

@section('title', $pageTitle)
@section('meta-description', 'Susun pesanan roti dan kue dari Bakery Artisan Bandung. Tinjau keranjang dan kirim pesanan melalui WhatsApp.')

@section('content')
    <section class="page-hero page-hero--compact">
        <p class="eyebrow">Dibuat segar untuk Anda</p>
        <h1>Satu keranjang penuh kebaikan</h1>
        <p>Atur jumlah roti dan kue pilihan Anda, lalu kirim detailnya ke tim kami. Kami akan memastikan ketersediaan dan total pesanan sebelum pembayaran.</p>
    </section>
    <section class="section-pad order-layout">
        <div class="order-main">
            <div class="order-heading"><div><p class="eyebrow">Pesanan Anda</p><h2>Periksa keranjang</h2></div><a class="text-link" href="{{ route('menu') }}">Tambah menu ↗</a></div>
            <div class="cart-items" data-cart-items aria-live="polite"></div>
            <div class="cart-empty" data-cart-empty>
                <span aria-hidden="true">♡</span><h3>Keranjang Anda masih kosong</h3>
                <p>Mulai dari roti sourdough, pastry untuk teman kopi, atau kue untuk dirayakan.</p>
                <a class="button" href="{{ route('menu') }}">Lihat menu</a>
            </div>
        </div>
        <aside class="checkout-card">
            <p class="eyebrow">Konfirmasi pesanan</p><h2>Detail pemesanan</h2>
            <p class="checkout-note">Pesanan dikirim ke WhatsApp kami. Pembayaran dilakukan setelah tim mengonfirmasi ketersediaan.</p>
            <div class="cart-total"><span>Jumlah item</span><strong data-cart-quantity>0</strong></div>
            <div class="cart-total"><span>Subtotal</span><strong data-cart-subtotal>Rp 0</strong></div>
            <div class="cart-total cart-total--discount"><span>Diskon pesanan online 10%</span><strong data-cart-discount>−Rp 0</strong></div>
            <div class="cart-total cart-total--grand"><span>Estimasi total</span><strong data-cart-total>Rp 0</strong></div>
            <form data-checkout-form>
                <label>Nama pemesan<input name="name" type="text" autocomplete="name" required maxlength="80" placeholder="Nama lengkap"></label>
                <label>Nomor yang bisa dihubungi<input name="phone" type="tel" autocomplete="tel" required maxlength="24" placeholder="Contoh: 0812 3456 7890"></label>
                <label>Pengambilan<select name="fulfillment" required><option value="">Pilih cara menerima pesanan</option><option>Ambil di toko</option><option>Pengantaran (konfirmasi ongkir)</option></select></label>
                <label>Tanggal yang diinginkan<input name="date" type="date" required></label>
                <label>Catatan pesanan (opsional)<textarea name="note" rows="3" maxlength="500" placeholder="Jam pengambilan, pesan pada kue, atau catatan lainnya"></textarea></label>
                <button class="button button--full" type="submit" data-checkout-button disabled>Kirim pesanan via WhatsApp <span aria-hidden="true">↗</span></button>
                <p class="checkout-disclaimer">Menekan tombol akan membuka WhatsApp dengan ringkasan pesanan. Pesanan belum dikonfirmasi sebelum tim kami membalas.</p>
            </form>
        </aside>
    </section>
@endsection
