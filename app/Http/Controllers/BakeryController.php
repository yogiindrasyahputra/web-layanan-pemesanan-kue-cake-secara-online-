<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class BakeryController extends Controller
{
    private const PRODUCTS = [
        [
            'slug' => 'sourdough-classic',
            'name' => 'Sourdough Classic',
            'category' => 'Roti',
            'price' => 35000,
            'price_label' => 'Rp 35.000',
            'image' => 'images/sourdough-hd.jpg',
            'alt' => 'Roti sourdough artisan dengan kulit keemasan dan taburan tepung',
            'short' => 'Kulit renyah, bagian dalam lembut, dengan rasa asam yang seimbang.',
            'description' => 'Roti sourdough klasik kami dibuat dari starter alami yang dirawat setiap hari. Adonan difermentasi perlahan selama lebih dari 18 jam untuk menghasilkan aroma khas, kulit yang renyah, dan bagian dalam yang lembut serta berongga.',
            'size' => '1 loaf · sekitar 500 g',
            'featured' => true,
        ],
        [
            'slug' => 'country-wheat',
            'name' => 'Country Wheat',
            'category' => 'Roti',
            'price' => 32000,
            'price_label' => 'Rp 32.000',
            'image' => 'images/sourdough-hd.jpg',
            'alt' => 'Roti gandum artisan yang dipanggang hingga keemasan',
            'short' => 'Roti gandum utuh bernutrisi dengan rasa hangat yang bersahaja.',
            'description' => 'Perpaduan tepung gandum utuh dan tepung roti pilihan memberikan tekstur yang padat namun tetap empuk. Nikmat disantap bersama sup, selai buah, atau cukup dihangatkan sebentar dengan mentega.',
            'size' => '1 loaf · sekitar 450 g',
            'featured' => false,
        ],
        [
            'slug' => 'seeded-country-loaf',
            'name' => 'Seeded Country Loaf',
            'category' => 'Roti',
            'price' => 28000,
            'price_label' => 'Rp 28.000',
            'image' => 'images/sourdough-hd.jpg',
            'alt' => 'Roti artisan gandum dengan biji-bijian dan kulit yang renyah',
            'short' => 'Roti artisan bertabur biji-bijian dengan kulit yang renyah.',
            'description' => 'Tepung gandum dan biji-bijian pilihan memberi rasa panggang yang kaya pada roti country ini. Adonan diistirahatkan perlahan agar bagian dalamnya tetap lembut dan kulitnya beraroma.',
            'size' => '1 loaf · sekitar 450 g',
            'featured' => false,
        ],
        [
            'slug' => 'butter-croissant',
            'name' => 'Butter Croissant',
            'category' => 'Pastry',
            'price' => 22000,
            'price_label' => 'Rp 22.000',
            'image' => 'images/pastries-hd.jpg',
            'alt' => 'Croissant butter berlapis-lapis dengan warna keemasan',
            'short' => 'Lapisan pastry ringan dan renyah dengan mentega pilihan.',
            'description' => 'Adonan croissant dilipat dan diistirahatkan dengan teliti agar membentuk lapisan tipis yang ringan. Dipanggang segar setiap pagi, paling nikmat disantap hangat bersama kopi.',
            'size' => '1 buah',
            'featured' => true,
        ],
        [
            'slug' => 'pain-au-chocolat',
            'name' => 'Pain au Chocolat',
            'category' => 'Pastry',
            'price' => 26000,
            'price_label' => 'Rp 26.000',
            'image' => 'images/pastries-hd.jpg',
            'alt' => 'Pastry pain au chocolat dengan cokelat premium',
            'short' => 'Pastry berlapis mentega dengan isian cokelat pekat.',
            'description' => 'Pastry klasik Prancis dengan lapisan renyah dan cokelat berkualitas di bagian tengahnya. Keseimbangan rasa manis dan pahitnya cocok untuk jeda sore yang istimewa.',
            'size' => '1 buah',
            'featured' => false,
        ],
        [
            'slug' => 'cinnamon-roll',
            'name' => 'Cinnamon Roll',
            'category' => 'Pastry',
            'price' => 24000,
            'price_label' => 'Rp 24.000',
            'image' => 'images/pastries-hd.jpg',
            'alt' => 'Cinnamon roll dengan lapisan kayu manis yang harum',
            'short' => 'Roti gulung empuk dengan kayu manis dan glaze lembut.',
            'description' => 'Adonan brioche yang empuk digulung bersama kayu manis dan gula aren, lalu diberi glaze tipis. Aroma hangatnya memenuhi toko saat baru keluar dari oven.',
            'size' => '1 buah',
            'featured' => false,
        ],
        [
            'slug' => 'chocolate-chip-cookies',
            'name' => 'Chocolate Chip Cookies',
            'category' => 'Kue',
            'price' => 18000,
            'price_label' => 'Rp 18.000',
            'image' => 'images/gallery-pastry-hd.jpg',
            'alt' => 'Cookies cokelat artisan dengan potongan cokelat',
            'short' => 'Cookies mentega dengan potongan cokelat di setiap gigitan.',
            'description' => 'Cookies dibuat dengan mentega pilihan, bagian tengah yang lembut, dan potongan cokelat yang meleleh saat masih hangat. Pas untuk menemani secangkir kopi atau dibagikan dengan teman.',
            'size' => '3 buah',
            'featured' => false,
        ],
        [
            'slug' => 'chocolate-celebration-cake',
            'name' => 'Chocolate Celebration Cake',
            'category' => 'Kue',
            'price' => 250000,
            'price_label' => 'Mulai Rp 250.000',
            'image' => 'images/cake-hd.jpg',
            'alt' => 'Kue cokelat artisan berhias krim untuk perayaan',
            'short' => 'Kue cokelat lembut untuk ulang tahun dan momen istimewa.',
            'description' => 'Lapisan sponge cokelat yang lembap disusun dengan ganache lembut dan dekorasi sederhana yang elegan. Tersedia dalam beberapa ukuran dan dapat disesuaikan dengan ucapan atau tema perayaan.',
            'size' => 'Diameter 16 cm · 6–8 porsi',
            'featured' => true,
        ],
        [
            'slug' => 'custom-cake',
            'name' => 'Custom Celebration Cake',
            'category' => 'Kue',
            'price' => 300000,
            'price_label' => 'Mulai Rp 300.000',
            'image' => 'images/cake-hd.jpg',
            'alt' => 'Kue perayaan custom dengan hiasan artisan',
            'short' => 'Kue yang dirancang sesuai cerita, tema, dan momen Anda.',
            'description' => 'Ceritakan tema, jumlah porsi, warna, dan rasa favorit Anda. Baker kami akan membantu menyusun desain kue yang terasa personal untuk ulang tahun, pernikahan, atau acara keluarga.',
            'size' => 'Harga menyesuaikan desain dan ukuran',
            'featured' => false,
        ],
    ];

    public function home(): View
    {
        return view('welcome', [
            'products' => $this->products()->where('featured', true)->take(3)->values(),
            'pageTitle' => 'Bakery Artisan — Roti Segar Setiap Hari',
        ]);
    }

    public function menu(): View
    {
        return view('menu', [
            'products' => $this->products(),
            'pageTitle' => 'Menu Roti, Pastry & Kue Artisan',
        ]);
    }

    public function product(string $slug): View
    {
        $product = $this->products()->firstWhere('slug', $slug);
        abort_if($product === null, 404);

        return view('product', [
            'product' => $product,
            'relatedProducts' => $this->products()
                ->where('category', $product['category'])
                ->where('slug', '!=', $product['slug'])
                ->take(3)
                ->values(),
            'pageTitle' => $product['name'] . ' — Bakery Artisan',
        ]);
    }

    public function about(): View
    {
        return view('about', ['pageTitle' => 'Kisah Kami — Bakery Artisan']);
    }

    public function gallery(): View
    {
        return view('gallery', [
            'photos' => [
                ['image' => 'images/sourdough-hd.jpg', 'alt' => 'Sourdough segar dengan kulit keemasan', 'caption' => 'Sourdough, difermentasi perlahan'],
                ['image' => 'images/pastries-hd.jpg', 'alt' => 'Pastry berlapis yang baru dipanggang', 'caption' => 'Lapisan mentega, dipanggang pagi ini'],
                ['image' => 'images/cake-hd.jpg', 'alt' => 'Kue cokelat artisan untuk perayaan', 'caption' => 'Kue untuk momen istimewa'],
                ['image' => 'images/bakery-interior-hd.jpg', 'alt' => 'Etalase bakery dengan pilihan roti segar', 'caption' => 'Selamat datang di dapur kami'],
                ['image' => 'images/gallery-pastry-hd.jpg', 'alt' => 'Cookies cokelat artisan yang baru dipanggang', 'caption' => 'Cookies cokelat untuk teman minum teh'],
            ],
            'pageTitle' => 'Galeri — Bakery Artisan',
        ]);
    }

    public function contact(): View
    {
        return view('contact', ['pageTitle' => 'Kontak & Kunjungi Kami — Bakery Artisan']);
    }

    public function order(): View
    {
        return view('order', ['pageTitle' => 'Pesan Roti & Kue — Bakery Artisan']);
    }

    private function products(): Collection
    {
        return collect(self::PRODUCTS);
    }
}
