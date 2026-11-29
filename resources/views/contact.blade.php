@extends('layouts.app')

@section('title', $pageTitle)
@section('meta-description', 'Kunjungi Bakery Artisan di Bandung atau hubungi kami untuk pemesanan, kue custom, dan reservasi.')

@section('content')
    <section class="page-hero page-hero--compact">
        <p class="eyebrow">Kami senang menyambut Anda</p>
        <h1>Mari bertemu di bakery</h1>
        <p>Datang untuk sarapan, bertanya tentang menu, atau rencanakan perayaan bersama tim kami. Kami siap membantu.</p>
    </section>
    <section class="section-pad contact-layout">
        <div class="contact-details">
            <p class="eyebrow">Info kunjungan</p><h2>Temukan kami di Bandung</h2>
            <div class="contact-card"><span class="contact-card__icon" aria-hidden="true">⌖</span><div><h3>Alamat</h3><p>Jl. Roti Manis No. 1<br>Bandung, Jawa Barat</p><a class="text-link" href="https://maps.google.com/?q=Jl.+Roti+Manis+No.+1,+Bandung" target="_blank" rel="noreferrer">Buka petunjuk arah ↗</a></div></div>
            <div class="contact-card"><span class="contact-card__icon" aria-hidden="true">◷</span><div><h3>Jam operasional</h3><p>Senin–Jumat · 07.00–20.00 WIB<br>Sabtu–Minggu · 06.00–21.00 WIB</p><p class="muted-copy">Datang lebih pagi untuk pilihan roti dan pastry yang baru keluar dari oven.</p></div></div>
            <div class="contact-card"><span class="contact-card__icon" aria-hidden="true">✉</span><div><h3>Hubungi kami</h3><p><a href="tel:+6281234567890">+62 812 3456 7890</a><br><a href="mailto:hello@artisanbakery.co.id">hello@artisanbakery.co.id</a></p></div></div>
        </div>
        <div class="contact-forms">
            <form class="message-card" data-whatsapp-form="reservation">
                <p class="eyebrow">Rencanakan kunjungan</p><h2>Ajukan reservasi</h2>
                <p>Kirim detail kunjungan Anda. Tim kami akan mengonfirmasi ketersediaan melalui WhatsApp.</p>
                <label>Nama<input name="name" type="text" autocomplete="name" required maxlength="80" placeholder="Nama Anda"></label>
                <div class="form-row"><label>Tanggal<input name="date" type="date" required></label><label>Waktu<input name="time" type="time" required></label></div>
                <label>Jumlah tamu<select name="guests" required><option value="">Pilih jumlah tamu</option><option>1–2 orang</option><option>3–4 orang</option><option>5–8 orang</option><option>Lebih dari 8 orang</option></select></label>
                <label>Catatan (opsional)<textarea name="note" rows="3" maxlength="400" placeholder="Kebutuhan khusus atau pertanyaan Anda"></textarea></label>
                <button class="button" type="submit">Kirim permintaan reservasi <span aria-hidden="true">↗</span></button>
            </form>
            <form class="message-card message-card--secondary" data-whatsapp-form="custom-cake">
                <p class="eyebrow">Untuk momen istimewa</p><h2>Pesan kue custom</h2>
                <p>Ceritakan sedikit tentang perayaan Anda. Kami akan membantu memilih ukuran, rasa, dan desain yang sesuai.</p>
                <label>Nama<input name="name" type="text" autocomplete="name" required maxlength="80" placeholder="Nama Anda"></label>
                <label>Jenis acara<input name="occasion" type="text" required maxlength="100" placeholder="Ulang tahun, pernikahan, dan lainnya"></label>
                <label>Tanggal acara<input name="date" type="date" required></label>
                <label>Detail kue<textarea name="note" rows="3" maxlength="500" required placeholder="Jumlah porsi, rasa, tema, warna, atau pesan pada kue"></textarea></label>
                <button class="button button--outline" type="submit">Tanya kue custom via WhatsApp <span aria-hidden="true">↗</span></button>
            </form>
        </div>
    </section>
    <section class="map-panel" aria-label="Lokasi Bakery Artisan">
        <div><p class="eyebrow">Singgah sebentar</p><h2>Roti hangat, tepat di sekitar Anda.</h2><p>Kami berada di Jl. Roti Manis No. 1, Bandung. Gunakan peta untuk merencanakan rute dan mampir kapan pun Anda berkenan.</p><a class="button" href="https://maps.google.com/?q=Jl.+Roti+Manis+No.+1,+Bandung" target="_blank" rel="noreferrer">Buka peta <span aria-hidden="true">↗</span></a></div>
    </section>
@endsection
