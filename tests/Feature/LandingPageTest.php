<?php

namespace Tests\Feature;

use App\Models\Feature;
use App\Models\Game;
use App\Models\Screenshot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_the_browser_language(): void
    {
        $this->get('/', ['Accept-Language' => 'ru-RU,ru;q=0.9,en;q=0.8'])->assertRedirect('/ru');
    }

    public function test_root_falls_back_to_english(): void
    {
        $this->get('/')->assertRedirect('/en');
        $this->get('/', ['Accept-Language' => 'de-DE,de;q=0.9'])->assertRedirect('/en');
    }

    public function test_page_is_shown_in_the_requested_language(): void
    {
        Game::factory()->create([
            'tagline' => ['en' => 'Grow a world', 'ru' => 'Вырастите мир'],
        ]);

        $this->get('/en')->assertOk()->assertSee('Grow a world')->assertSee('<html lang="en"', false);
        $this->get('/ru')->assertOk()->assertSee('Вырастите мир')->assertSee('<html lang="ru"', false);
    }

    public function test_missing_translation_falls_back_to_english(): void
    {
        Game::factory()->create([
            'tagline' => ['en' => 'Grow a world', 'ru' => null],
        ]);

        $this->get('/ru')->assertOk()->assertSee('Grow a world');
    }

    public function test_unknown_language_is_not_found(): void
    {
        $this->get('/de')->assertNotFound();
    }

    public function test_page_works_on_an_empty_database(): void
    {
        $this->get('/en')->assertOk()->assertSee(config('app.name'));

        $this->assertSame(1, Game::count());
    }

    public function test_empty_sections_are_not_rendered(): void
    {
        Game::factory()->create(['description' => null]);

        $this->get('/en')
            ->assertOk()
            ->assertDontSee('id="about"', false)
            ->assertDontSee('id="features"', false)
            ->assertDontSee('id="trailer"', false)
            ->assertDontSee('id="gallery"', false);
    }

    public function test_features_trailer_and_gallery_are_rendered(): void
    {
        $game = Game::factory()->withTrailer('dQw4w9WgXcQ')->create();
        Feature::factory()->for($game)->create(['title' => ['en' => 'Living world', 'ru' => 'Живой мир']]);
        $screenshot = Screenshot::factory()->for($game)->create();

        $this->get('/ru')
            ->assertOk()
            ->assertSee('Живой мир')
            ->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
            ->assertSee($screenshot->url(), false)
            ->assertSee('property="og:image"', false);
    }

    public function test_user_text_is_escaped(): void
    {
        Game::factory()->create(['tagline' => ['en' => '<script>alert(1)</script>']]);

        $this->get('/en')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/en')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
