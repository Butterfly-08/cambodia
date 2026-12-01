<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_switches_between_supported_locales(): void
    {
        $this->get(route('locale.switch', 'ta'))->assertRedirect();
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('திருக்கோயில்கள்');

        $this->get(route('locale.switch', 'km'))->assertRedirect();
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('ប្រាសាទ');

        $this->get(route('locale.switch', 'en'))->assertRedirect();
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Explore Temples');
    }

    public function test_sitemap_renders_valid_xml(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<urlset', false);
    }
}

