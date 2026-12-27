<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Sanggar Rias Bunga Padi')
            ->assertSee('images/home/home-couple.png')
            ->assertSee('images/home/bride-portrait.png')
            ->assertSee('images/home/couple-hands.png')
            ->assertSee('images/home/attire-by-bunga-padi.png')
            ->assertSee('images/home/studio-front.png')
            ->assertSee('Jelajahi Layanan &amp; Pricelist', false)
            ->assertDontSee('Services &amp; Pricing Guide', false)
            ->assertDontSee('id="services"', false);
    }

    public function test_services_page_contains_pricing_and_galleries(): void
    {
        $response = $this->get('/services');

        $response->assertOk()
            ->assertSee('Services &amp; Pricing Guide', false)
            ->assertSee('id="services"', false)
            ->assertSee('Diamond Package')
            ->assertSee('images/gallery/bridal-look-akad-sunda.png')
            ->assertSee('images/gallery/wedding-day.png')
            ->assertSee('images/gallery/wisuda.png')
            ->assertSee('images/gallery/dekorasi.png')
            ->assertSee('images/gallery/attire.png')
            ->assertSee('images/gallery/attire-akad-putih.png')
            ->assertSee('images/gallery/kebaya-sage.png')
            ->assertSee('images/gallery/beskap-kebaya-maroon.png')
            ->assertSee('images/gallery/dekorasi-floral-modern.png')
            ->assertSee('images/gallery/dekorasi-serba-putih.png')
            ->assertSee('images/gallery/dekorasi-gebyok-floral.png')
            ->assertSee('images/gallery/pelaminan-putih.png')
            ->assertSee('images/gallery/pelaminan-jawa.png')
            ->assertSee('images/gallery/pelaminan-rustic.png')
            ->assertSee('images/gallery/wisuda-makeup.png')
            ->assertSee('images/gallery/yearbook.png')
            ->assertSee('images/gallery/rias-di-rumah.png')
            ->assertSee('images/gallery/modelling.png')
            ->assertSee('Modelling')
            ->assertSee('Pelaminan Putih Floral')
            ->assertSee('Pelaminan Jawa Klasik')
            ->assertSee('Pelaminan Rustic Elegan')
            ->assertSee("'Attire'", false)
            ->assertSee('Attire Akad Putih')
            ->assertSee('Kebaya Sage')
            ->assertSee('Beskap & Kebaya Maroon', false)
            ->assertSee('Masih banyak pilihan kebaya')
            ->assertSee('Ingin melihat pilihan dekorasi lainnya?')
            ->assertSee('Tanya Dekorasi via WhatsApp')
            ->assertSee('Tanya via WhatsApp')
            ->assertSee('Lokasi Galeri')
            ->assertDontSee('Attire & Busana', false);
    }
}
