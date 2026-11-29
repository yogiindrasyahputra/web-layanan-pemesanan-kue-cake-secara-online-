import './bootstrap';

const menuButton = document.querySelector('.menu-toggle');
const primaryNav = document.querySelector('#primary-nav');

if (menuButton && primaryNav) {
    const closeMenu = () => {
        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Buka navigasi');
        primaryNav.classList.remove('is-open');
    };

    menuButton.addEventListener('click', () => {
        const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!isOpen));
        menuButton.setAttribute('aria-label', isOpen ? 'Buka navigasi' : 'Tutup navigasi');
        primaryNav.classList.toggle('is-open', !isOpen);
    });

    primaryNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
    });

    document.addEventListener('click', (event) => {
        if (!primaryNav.contains(event.target) && !menuButton.contains(event.target)) closeMenu();
    });
}

document.body.classList.add('js-ready');

const revealItems = document.querySelectorAll('.reveal');
let revealObserver;
let pendingRevealItems = [...revealItems];

const revealVisibleItems = () => {
    pendingRevealItems = pendingRevealItems.filter((item) => {
        const bounds = item.getBoundingClientRect();
        if (bounds.top >= window.innerHeight || bounds.bottom <= 0) return true;
        item.classList.add('is-visible');
        revealObserver?.unobserve(item);
        return false;
    });

    if (pendingRevealItems.length === 0) {
        window.removeEventListener('scroll', revealVisibleItems);
        window.removeEventListener('resize', revealVisibleItems);
    }
};

if ('IntersectionObserver' in window) {
    revealObserver = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

    revealItems.forEach((item) => revealObserver.observe(item));
} else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
}

revealVisibleItems();
window.addEventListener('scroll', revealVisibleItems, { passive: true });
window.addEventListener('resize', revealVisibleItems);
window.addEventListener('load', revealVisibleItems, { once: true });
window.requestAnimationFrame(() => {
    revealVisibleItems();
    window.requestAnimationFrame(revealVisibleItems);
});

const cartStorageKey = 'bakery-artisan-cart';
const cartCountElements = document.querySelectorAll('[data-cart-count]');
const cartItemsElement = document.querySelector('[data-cart-items]');
const cartEmptyElement = document.querySelector('[data-cart-empty]');
const cartSubtotalElement = document.querySelector('[data-cart-subtotal]');
const cartDiscountElement = document.querySelector('[data-cart-discount]');
const cartTotalElement = document.querySelector('[data-cart-total]');
const cartQuantityElement = document.querySelector('[data-cart-quantity]');
const checkoutButton = document.querySelector('[data-checkout-button]');
const toast = document.querySelector('[data-site-toast]');
let toastTimeout;

const readCart = () => {
    const stored = window.localStorage.getItem(cartStorageKey);
    if (!stored) return [];

    try {
        const cart = JSON.parse(stored);
        if (!Array.isArray(cart)) throw new TypeError('Keranjang tersimpan bukan daftar produk.');
        return cart.filter((item) => (
            item
            && typeof item.slug === 'string'
            && typeof item.name === 'string'
            && Number.isFinite(Number(item.price))
            && Number.isInteger(Number(item.quantity))
            && Number(item.quantity) > 0
        )).map((item) => ({
            slug: item.slug,
            name: item.name,
            price: Number(item.price),
            quantity: Number(item.quantity),
            image: typeof item.image === 'string' ? item.image : '',
        }));
    } catch (error) {
        console.error('Keranjang tersimpan tidak dapat dibaca.', error);
        return [];
    }
};

let cart = readCart();

const formatCurrency = (amount) => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
}).format(amount);

const showToast = (message) => {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('is-visible');
    window.clearTimeout(toastTimeout);
    toastTimeout = window.setTimeout(() => toast.classList.remove('is-visible'), 2800);
};

const saveCart = () => {
    window.localStorage.setItem(cartStorageKey, JSON.stringify(cart));
    renderCart();
};

const makeCartLine = (item) => {
    const line = document.createElement('article');
    line.className = 'cart-line';

    const image = document.createElement('img');
    image.className = 'cart-line__image';
    image.src = item.image;
    image.alt = '';
    image.loading = 'lazy';
    line.append(image);

    const details = document.createElement('div');
    details.className = 'cart-line__details';
    const name = document.createElement('a');
    name.className = 'cart-line__name';
    name.href = item.url || `/menu/${encodeURIComponent(item.slug)}`;
    name.textContent = item.name;
    const unitPrice = document.createElement('span');
    unitPrice.className = 'cart-line__unit';
    unitPrice.textContent = `${formatCurrency(item.price)} / item`;
    details.append(name, unitPrice);
    line.append(details);

    const quantity = document.createElement('div');
    quantity.className = 'quantity-control';
    quantity.setAttribute('aria-label', `Jumlah ${item.name}`);
    const decrease = document.createElement('button');
    decrease.type = 'button';
    decrease.textContent = '−';
    decrease.setAttribute('aria-label', `Kurangi ${item.name}`);
    decrease.dataset.cartAction = 'decrease';
    decrease.dataset.slug = item.slug;
    const count = document.createElement('span');
    count.textContent = String(item.quantity);
    const increase = document.createElement('button');
    increase.type = 'button';
    increase.textContent = '+';
    increase.setAttribute('aria-label', `Tambah ${item.name}`);
    increase.dataset.cartAction = 'increase';
    increase.dataset.slug = item.slug;
    quantity.append(decrease, count, increase);
    line.append(quantity);

    const lineTotal = document.createElement('strong');
    lineTotal.className = 'cart-line__total';
    lineTotal.textContent = formatCurrency(item.price * item.quantity);
    line.append(lineTotal);

    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'cart-line__remove';
    remove.textContent = 'Hapus';
    remove.dataset.cartAction = 'remove';
    remove.dataset.slug = item.slug;
    line.append(remove);

    return line;
};

function renderCart() {
    const itemCount = cart.reduce((total, item) => total + item.quantity, 0);
    const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    const discount = Math.round(subtotal * 0.1);
    const total = subtotal - discount;
    cartCountElements.forEach((element) => {
        element.textContent = String(itemCount);
        element.setAttribute('aria-label', `${itemCount} item dalam pesanan`);
    });

    if (!cartItemsElement) return;

    cartItemsElement.replaceChildren(...cart.map(makeCartLine));
    if (cartEmptyElement) cartEmptyElement.hidden = cart.length > 0;
    if (cartQuantityElement) cartQuantityElement.textContent = String(itemCount);
    if (cartSubtotalElement) cartSubtotalElement.textContent = formatCurrency(subtotal);
    if (cartDiscountElement) cartDiscountElement.textContent = `−${formatCurrency(discount)}`;
    if (cartTotalElement) cartTotalElement.textContent = formatCurrency(total);
    if (checkoutButton) checkoutButton.disabled = cart.length === 0;
}

document.querySelectorAll('[data-add-to-cart]').forEach((button) => {
    button.addEventListener('click', () => {
        const slug = button.dataset.slug;
        const existingItem = cart.find((item) => item.slug === slug);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                slug,
                name: button.dataset.name,
                url: button.dataset.url,
                price: Number(button.dataset.price),
                image: button.dataset.image,
                quantity: 1,
            });
        }
        saveCart();
        showToast(`${button.dataset.name} ditambahkan ke pesanan.`);
    });
});

if (cartItemsElement) {
    cartItemsElement.addEventListener('click', (event) => {
        const button = event.target.closest('[data-cart-action]');
        if (!button) return;

        const item = cart.find((entry) => entry.slug === button.dataset.slug);
        if (!item) return;

        if (button.dataset.cartAction === 'increase') item.quantity += 1;
        if (button.dataset.cartAction === 'decrease') item.quantity = Math.max(1, item.quantity - 1);
        if (button.dataset.cartAction === 'remove') cart = cart.filter((entry) => entry.slug !== item.slug);
        saveCart();
    });
}

const productGrid = document.querySelector('[data-product-grid]');
if (productGrid) {
    const cards = [...productGrid.querySelectorAll('[data-product-card]')];
    const search = document.querySelector('[data-product-search]');
    const sort = document.querySelector('[data-product-sort]');
    const count = document.querySelector('[data-product-count]');
    const empty = document.querySelector('[data-product-empty]');
    let activeCategory = 'Semua';

    const updateProducts = () => {
        const query = search.value.trim().toLocaleLowerCase('id');
        const visibleCards = cards.filter((card) => {
            const matchesCategory = activeCategory === 'Semua' || card.dataset.category === activeCategory;
            const matchesSearch = card.textContent.toLocaleLowerCase('id').includes(query);
            card.hidden = !matchesCategory || !matchesSearch;
            return !card.hidden;
        });

        const sorters = {
            featured: () => 0,
            'price-low': (a, b) => Number(a.dataset.price) - Number(b.dataset.price),
            'price-high': (a, b) => Number(b.dataset.price) - Number(a.dataset.price),
            name: (a, b) => a.dataset.name.localeCompare(b.dataset.name, 'id'),
        };
        visibleCards.sort(sorters[sort.value] || sorters.featured).forEach((card) => productGrid.append(card));

        if (count) count.textContent = `${visibleCards.length} menu ditemukan`;
        if (empty) empty.hidden = visibleCards.length > 0;
    };

    document.querySelectorAll('[data-product-filter]').forEach((button) => {
        button.addEventListener('click', () => {
            activeCategory = button.dataset.productFilter;
            document.querySelectorAll('[data-product-filter]').forEach((filter) => {
                const isSelected = filter === button;
                filter.classList.toggle('is-selected', isSelected);
                filter.setAttribute('aria-pressed', String(isSelected));
            });
            updateProducts();
        });
    });

    search?.addEventListener('input', updateProducts);
    sort?.addEventListener('change', updateProducts);
    updateProducts();
}

const galleryDialog = document.querySelector('[data-gallery-dialog]');
const galleryImage = document.querySelector('[data-gallery-image]');
const galleryCaption = document.querySelector('[data-gallery-caption]');
if (galleryDialog && galleryImage && galleryCaption) {
    document.querySelectorAll('[data-gallery-open]').forEach((button) => {
        button.addEventListener('click', () => {
            galleryImage.src = button.dataset.image;
            galleryImage.alt = button.querySelector('img')?.alt || '';
            galleryCaption.textContent = button.dataset.caption;
            galleryDialog.showModal();
        });
    });
    document.querySelector('[data-gallery-close]')?.addEventListener('click', () => galleryDialog.close());
    galleryDialog.addEventListener('click', (event) => {
        if (event.target === galleryDialog) galleryDialog.close();
    });
}

const whatsappNumber = document.body.dataset.whatsappNumber;
const openWhatsApp = (message) => {
    const url = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
    window.open(url, '_blank', 'noopener,noreferrer');
};

document.querySelectorAll('[data-whatsapp-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(form);
        const values = [...formData.entries()]
            .filter(([, value]) => String(value).trim() !== '')
            .map(([key, value]) => `${key}: ${String(value).trim()}`);
        const title = form.dataset.whatsappForm === 'reservation' ? 'Permintaan Reservasi' : 'Pertanyaan Kue Custom';
        openWhatsApp(`Halo Bakery Artisan, saya ingin mengirim ${title}.\n\n${values.join('\n')}`);
    });
});

const checkoutForm = document.querySelector('[data-checkout-form]');
if (checkoutForm) {
    checkoutForm.addEventListener('submit', (event) => {
        event.preventDefault();
        if (cart.length === 0) {
            showToast('Tambahkan produk sebelum mengirim pesanan.');
            return;
        }

        const formData = new FormData(checkoutForm);
        const details = [...formData.entries()]
            .filter(([, value]) => String(value).trim() !== '')
            .map(([key, value]) => `${key}: ${String(value).trim()}`);
        const lines = cart.map((item) => `• ${item.name} × ${item.quantity} — ${formatCurrency(item.price * item.quantity)}`);
        const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
        const discount = Math.round(subtotal * 0.1);
        const total = subtotal - discount;
        openWhatsApp(`Halo Bakery Artisan, saya ingin memesan:\n\n${lines.join('\n')}\n\nSubtotal: ${formatCurrency(subtotal)}\nDiskon online 10%: −${formatCurrency(discount)}\nEstimasi total: ${formatCurrency(total)}\n\n${details.join('\n')}\n\nMohon konfirmasi ketersediaan dan total akhirnya. Terima kasih.`);
    });
}

renderCart();
