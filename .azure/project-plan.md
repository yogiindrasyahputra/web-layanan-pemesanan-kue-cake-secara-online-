# Project Plan

**Status**: Approved
**Created**: 2026-11-18
**Mode**: NEW

---

## 1. Project Overview

**Goal**: Build a polished, responsive Laravel Blade and JavaScript bakery website inspired by the supplied video reference, with a warm editorial home page and dedicated catalog, product detail, story, gallery, contact, and order pages. Include searchable and filterable products, a persistent local cart, WhatsApp order/reservation inquiries, high-resolution bakery photography, and contact/opening-hours details.

**App Type**: Full-stack SSR

**API Login**: No

**Mode**: NEW

**Deployment Plan**: No deployment plan found

---

## 2. Frontend — Web App

| Component | Technology |
|-----------|-----------|
| **Language** | JavaScript |
| **Framework** | Laravel Blade + Vite |
| **Package Manager** | npm |
| **Test Runner** | PHPUnit |
| **Mocking Library** | PHPUnit mocks |
| **Test Command** | php artisan test |

---

## 3. Services Required

| Azure Service | Role in App | Environment Variable | Default Value (Local) | Classification |
|---------------|------------|---------------------|----------------------|----------------|
| None | Product catalog is rendered by Laravel; cart is stored in the browser and orders/inquiries are sent to WhatsApp | — | — | — |

---

## 4. Prerequisites

### Run

| Tool | Service(s) | Installed | Version |
|------|------------|-----------|---------|
| PHP | Frontend — Web App | ✅ | 8.2 |
| Composer | Frontend — Web App | ✅ | 2.x |
| Laravel Artisan | Frontend — Web App | ✅ | 10.x |
| Node.js | Frontend — Web App | ✅ | 20.x |
| npm | Frontend — Web App | ✅ | 10.x |
| Laragon | Frontend — Web App | ❓ | Unknown |

### Debug

| Tool | Service(s) | Installed | Version |
|------|------------|-----------|---------|
| Visual Studio Code | Frontend — Web App | ❓ | Unknown |

---

## 5. Design System & UI

**Component Library**: Custom CSS using the existing Laravel/Vite setup

**Style Direction**: Match the supplied video: warm ivory background and textured bakery hero, dark chocolate navigation/footer and pill buttons, pale beige product cards, serif display headlines, floating bread/croissant/cake images, a spacious centered hero, and restrained fade/float/scroll-reveal motion.

**Typography**: Georgia for display headings; system sans-serif for navigation and body copy.

### Color Palette

| Token | Hex | Usage |
|-------|-----|-------|
| `primary` | `#4B2D21` | Navigation buttons, primary CTAs, and footer |
| `accent`  | `#A47762` | Small labels, hover accents, and supporting emphasis |
| `surface` | `#F5F1E8` | Main page canvas and hero card |
| `card`    | `#E9DFC8` | Product card backgrounds |
| `text`    | `#35251E` | Editorial headings and body text |
| `muted`   | `#82766D` | Supporting copy, captions, and opening-hours labels |
| `border`  | `#D8CDBD` | Dividers and image frames |

### Pages

| Page | Route | Purpose | Layout |
|------|-------|---------|--------|
| Home | `/` | Introduce the bakery and highlight signature products, story, and visit options | shared header/footer, hero, benefits, featured products, story |
| Menu | `/menu` | Browse, search, filter, and sort bakery products | catalog controls, product grid |
| Product detail | `/menu/{slug}` | Read product ingredients/story and add an item to an order | breadcrumb, product detail, related products |
| About | `/tentang` | Explain bakery origins and baking values | editorial story, values, visit CTA |
| Gallery | `/galeri` | Browse high-resolution product and bakery photographs | responsive photo grid, lightbox |
| Contact | `/kontak` | Find store details, request a reservation, or inquire about a custom cake | contact details, WhatsApp forms, maps link |
| Order | `/pesan` | Review a persistent cart and send an order request | cart, quantity controls, checkout form |

### Sample Content

```
Bakery — promotional details:
| Field | Value |
|------|-------|
| Brand | BAKERY |
| Tagline | ARTISAN BREADS |
| Announcement | Pesan Online Hari Ini & Dapatkan Diskon 10% |
| Top-bar details | Jl. Roti Manis No. 1, Bandung · (022) 123-4567 · Instagram · Facebook · Twitter |
| Navigation | BERANDA · MENU · TENTANG · LOKASI · Pesan Sekarang |
| Eyebrow | RESEP RAHASIA KELUARGA SEJAK 1990 |
| Hero title | Freshly Baked, Just for You! |
| Hero copy | Nikmati aroma khas panggangan pagi. Setiap roti dan kue kami dibuat dengan cinta, menggunakan bahan-bahan premium pilihan untuk menemani momen spesial Anda. |
| Why us | Kenapa Memilih Kami? Kami berdedikasi untuk memberikan kualitas terbaik. Tanpa bahan pengawet, dibuat fresh setiap hari oleh artisan baker berpengalaman kami. |

Bakery — product cards:
| Product | Description | Price | Action |
|---------|-------------|-------|--------|
| Artisan Breads | Roti sourdough khas aroma dengan tekstur renyah dan rasa yang lembut di dalam. | Mulai Rp 35.000 | Lihat Menu |
| Sweet Pastries | Pilihan croissant, danish, dan tart manis dengan mentega pilihan. | Mulai Rp 22.000 | Pesan Sekarang |
| Custom Cakes | Kue perayaan yang dirancang khusus sesuai dengan keinginan dan tema acara Anda. | Mulai Rp 250.000 | Lihat Galeri |

Bakery — story:
| Field | Value |
|------|-------|
| Heading | Kunjungi Kami Hari Ini |
| Copy | Berawal dari dapur kecil keluarga, kami terus menjaga tradisi memanggang yang otentik. Setiap hari, dapur kami mulai sibuk sejak dini hari untuk memastikan Anda mendapatkan roti yang masih hangat saat toko kami buka. Kami mengundang Anda untuk mampir, menikmati secangkir kopi segar, dan memilih roti favorit Anda langsung dari etalase kami. |
| Hours | Senin–Jumat: 07.00–20.00 WIB · Sabtu–Minggu: 06.00–21.00 WIB |
| Email | hello@artisanbakery.co.id |
| Phone | +62 812 3456 7890 |
| Footer description | Menyajikan kebahagiaan dalam setiap gigitan sejak 1990. 100% dibuat dengan cinta. |
| Copyright | © 2025 G-Dev Bakery. All rights reserved. |
```

---

## 6. Project Structure

```
proyek-web/
├── app/
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       └── welcome.blade.php
├── routes/
│   └── web.php
├── public/
├── package.json
└── artisan
```

---

## 7. Route Definitions

| # | Method | Path | Description | Request Body | Response Body | Status Codes |
|---|--------|------|-------------|-------------|--------------|-------------|
| 1 | GET | `/` | Render the bakery home page | — | Rendered `welcome.blade.php` | 200 |
| 2 | GET | `/menu` | Render, search, filter, and sort the product catalog | — | Rendered `menu.blade.php` | 200 |
| 3 | GET | `/menu/{slug}` | Render a product detail page | — | Rendered `product.blade.php` | 200, 404 |
| 4 | GET | `/tentang` | Render the bakery story and values | — | Rendered `about.blade.php` | 200 |
| 5 | GET | `/galeri` | Render the photo gallery | — | Rendered `gallery.blade.php` | 200 |
| 6 | GET | `/kontak` | Render contact details and WhatsApp inquiry forms | — | Rendered `contact.blade.php` | 200 |
| 7 | GET | `/pesan` | Render the cart and WhatsApp checkout | — | Rendered `order.blade.php` | 200 |

---

## 8. Next Steps

1. Run Laravel feature tests and build the Vite assets
2. Run responsive and browser-level visual validation against the supplied video
3. Run **azure-deploy** only if external deployment is requested later
