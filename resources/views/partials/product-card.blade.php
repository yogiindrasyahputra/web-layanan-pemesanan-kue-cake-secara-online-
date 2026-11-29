<article class="product-card reveal" data-product-card data-category="{{ $product['category'] }}" data-name="{{ strtolower($product['name']) }}" data-price="{{ $product['price'] }}">
    <a class="product-card__image" href="{{ route('products.show', $product['slug']) }}" aria-label="Lihat detail {{ $product['name'] }}">
        <img src="{{ asset($product['image']) }}" alt="{{ $product['alt'] }}" loading="lazy" decoding="async">
        <span class="product-card__category">{{ $product['category'] }}</span>
    </a>
    <div class="product-card__body">
        <h3><a href="{{ route('products.show', $product['slug']) }}">{{ $product['name'] }}</a></h3>
        <p>{{ $product['short'] }}</p>
        <strong>{{ $product['price_label'] }}</strong>
        <button class="button button--outline" type="button" data-add-to-cart data-slug="{{ $product['slug'] }}" data-url="{{ route('products.show', $product['slug']) }}" data-name="{{ $product['name'] }}" data-price="{{ $product['price'] }}" data-image="{{ asset($product['image']) }}">Tambah ke Pesanan <span aria-hidden="true">+</span></button>
    </div>
</article>
