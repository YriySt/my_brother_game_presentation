<?php

namespace Tests\Feature\Admin;

use App\Enums\Direction;
use App\Models\Feature;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_texts_page_is_shown(): void
    {
        Game::factory()->create();

        $this->get('/admin/content')->assertOk()->assertSee('Landing texts');
    }

    public function test_texts_are_saved_in_both_languages(): void
    {
        $this->put('/admin/content', [
            'title' => ['en' => 'The Bloom', 'ru' => 'Цветение'],
            'tagline' => ['en' => 'Grow a world', 'ru' => 'Вырастите мир'],
            'description' => ['en' => "One.\n\nTwo.", 'ru' => ''],
        ])->assertRedirect('/admin/content')->assertSessionHas('status');

        $game = Game::current();
        $this->assertSame('Цветение', $game->translate('title', 'ru'));
        $this->assertSame(['One.', 'Two.'], $game->descriptionParagraphs('en'));
        $this->assertSame(['One.', 'Two.'], $game->descriptionParagraphs('ru'), 'Empty Russian text falls back to English.');
    }

    public function test_title_in_the_default_language_is_required(): void
    {
        $this->put('/admin/content', ['title' => ['en' => '', 'ru' => 'Цветение']])
            ->assertSessionHasErrors('title.en');
    }

    public function test_unknown_languages_are_rejected(): void
    {
        $this->put('/admin/content', ['title' => ['en' => 'The Bloom', 'de' => 'Die Blüte']])
            ->assertSessionHasErrors('title');
    }

    public function test_feature_can_be_added(): void
    {
        $this->post('/admin/features', [
            'title' => ['en' => 'Living world', 'ru' => 'Живой мир'],
            'body' => ['en' => 'It grows.', 'ru' => 'Он растёт.'],
        ])->assertRedirect(route('admin.content.edit').'#features');

        $feature = Game::current()->features()->sole();
        $this->assertSame('Живой мир', $feature->translate('title', 'ru'));
        $this->assertSame(1, $feature->position);
    }

    public function test_feature_can_be_edited(): void
    {
        $feature = Feature::factory()->for(Game::current())->create();

        $this->get("/admin/features/{$feature->id}/edit")->assertOk();

        $this->put("/admin/features/{$feature->id}", ['title' => ['en' => 'Renamed', 'ru' => '']])
            ->assertSessionHasNoErrors();

        $this->assertSame('Renamed', $feature->fresh()->translate('title', 'ru'));
    }

    public function test_feature_can_be_deleted(): void
    {
        $feature = Feature::factory()->for(Game::current())->create();

        $this->delete("/admin/features/{$feature->id}")->assertRedirect();

        $this->assertModelMissing($feature);
    }

    public function test_features_can_be_reordered(): void
    {
        $game = Game::current();
        [$first, $second, $third] = Feature::factory()->for($game)->count(3)->create();

        $this->post("/admin/features/{$third->id}/move/up")->assertRedirect();
        $this->assertSame([$first->id, $third->id, $second->id], $game->features()->pluck('id')->all());

        $this->post("/admin/features/{$first->id}/move/".Direction::Up->value);
        $this->assertSame([$first->id, $third->id, $second->id], $game->features()->pluck('id')->all(), 'The first item stays first.');

        $this->post("/admin/features/{$first->id}/move/down");
        $this->assertSame([$third->id, $first->id, $second->id], $game->features()->pluck('id')->all());
    }

    public function test_invalid_direction_is_not_found(): void
    {
        $feature = Feature::factory()->for(Game::current())->create();

        $this->post("/admin/features/{$feature->id}/move/sideways")->assertNotFound();
    }
}
