<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_renders_the_bakery_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Freshly Baked,')
            ->assertSee('Kebaikan yang dimulai dari dapur')
            ->assertSee('Sourdough Classic')
            ->assertSee('Jelajahi Menu')
            ->assertSee('Dipanggang dengan sepenuh hati');
    }

    public function test_dedicated_bakery_pages_and_product_details_are_available(): void
    {
        foreach (['/menu', '/tentang', '/galeri', '/kontak', '/pesan', '/menu/sourdough-classic'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_menu_exposes_catalog_search_and_filters(): void
    {
        $this->get('/menu')
            ->assertOk()
            ->assertSee('data-product-search', false)
            ->assertSee('data-product-filter', false)
            ->assertSee('Butter Croissant')
            ->assertSee('Custom Celebration Cake');
    }

    public function test_unknown_product_returns_not_found(): void
    {
        $this->get('/menu/unknown-product')->assertNotFound();
    }
}
