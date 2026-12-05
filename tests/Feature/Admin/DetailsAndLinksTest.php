<?php

namespace Tests\Feature\Admin;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailsAndLinksTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_pages_are_shown(): void
    {
        $this->get('/admin/details')->assertOk()->assertSee('System requirements');
        $this->get('/admin/links')->assertOk()->assertSee('Steam');
    }

    public function test_game_info_is_saved(): void
    {
        $this->put('/admin/details', [
            'genre' => ['en' => 'Adventure', 'ru' => 'Приключение'],
            'release_info' => ['en' => 'Coming 2027', 'ru' => ''],
            'platforms' => ['windows', 'linux'],
            'requirements_minimum' => ['en' => "OS: Windows 10\nMemory: 8 GB", 'ru' => ''],
            'requirements_recommended' => ['en' => '', 'ru' => ''],
        ])->assertRedirect('/admin/details')->assertSessionHasNoErrors();

        $game = Game::current();
        $this->assertSame('Приключение', $game->translate('genre', 'ru'));
        $this->assertSame(['Windows', 'Linux'], $game->platformNames());
        $this->assertSame([
            ['label' => 'OS', 'value' => 'Windows 10'],
            ['label' => 'Memory', 'value' => '8 GB'],
        ], $game->requirements('minimum', 'ru'), 'Empty Russian requirements fall back to English.');
    }

    public function test_unticking_every_platform_clears_them(): void
    {
        Game::factory()->create(['platforms' => ['windows']]);

        $this->put('/admin/details', [])->assertSessionHasNoErrors();

        $this->assertSame([], Game::current()->platformNames());
    }

    public function test_unknown_platform_is_rejected(): void
    {
        $this->put('/admin/details', ['platforms' => ['windows', 'dreamcast']])->assertSessionHasErrors('platforms.1');
    }

    public function test_links_are_saved_and_empty_ones_dropped(): void
    {
        $this->put('/admin/links', ['links' => [
            'steam' => 'https://store.steampowered.com/app/1',
            'discord' => '',
            'press_email' => 'press@bloom.test',
        ]])->assertRedirect('/admin/links')->assertSessionHasNoErrors();

        $game = Game::current();
        $this->assertSame(['steam' => 'https://store.steampowered.com/app/1', 'press_email' => 'press@bloom.test'], $game->links);
        $this->assertSame('https://store.steampowered.com/app/1', $game->primaryStoreUrl());
    }

    public function test_unsafe_and_unknown_links_are_rejected(): void
    {
        $this->put('/admin/links', ['links' => [
            'steam' => 'javascript:alert(1)',
            'discord' => 'ftp://example.com',
            'press_email' => 'not-an-email',
        ]])->assertSessionHasErrors(['links.steam', 'links.discord', 'links.press_email']);

        $this->put('/admin/links', ['links' => ['myspace' => 'https://myspace.com']])->assertSessionHasErrors('links');

        $this->assertNull(Game::current()->links);
    }
}
