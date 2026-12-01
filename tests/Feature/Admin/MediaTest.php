<?php

namespace Tests\Feature\Admin;

use App\Models\Game;
use App\Models\Screenshot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    public function test_media_page_is_shown(): void
    {
        Screenshot::factory()->for(Game::current())->create();

        $this->get('/admin/media')->assertOk()->assertSee('Screenshots');
    }

    public function test_trailer_link_is_stored_as_a_video_id(): void
    {
        $this->put('/admin/media/trailer', ['trailer_url' => 'https://youtu.be/dQw4w9WgXcQ?si=share'])
            ->assertRedirect('/admin/media');

        $this->assertSame('dQw4w9WgXcQ', Game::current()->trailer_youtube_id);
    }

    public function test_non_youtube_link_is_rejected(): void
    {
        $this->put('/admin/media/trailer', ['trailer_url' => 'https://vimeo.com/123456789'])
            ->assertSessionHasErrors('trailer_url');

        $this->assertNull(Game::current()->trailer_youtube_id);
    }

    public function test_empty_link_removes_the_trailer(): void
    {
        Game::factory()->withTrailer()->create();

        $this->put('/admin/media/trailer', ['trailer_url' => ''])->assertSessionHasNoErrors();

        $this->assertNull(Game::current()->trailer_youtube_id);
    }

    public function test_screenshots_are_uploaded(): void
    {
        $this->post('/admin/screenshots', [
            'images' => [
                UploadedFile::fake()->image('first.jpg', 1920, 1080),
                UploadedFile::fake()->image('second.png', 1280, 720),
            ],
        ])->assertRedirect(route('admin.media.edit').'#screenshots');

        $screenshots = Game::current()->screenshots()->get();

        $this->assertCount(2, $screenshots);
        $this->assertSame([1, 2], $screenshots->pluck('position')->all());
        $this->assertSame([1920, 1080], [$screenshots[0]->width, $screenshots[0]->height]);
        $this->assertStringNotContainsString('first', $screenshots[0]->path, 'Uploaded files get random names.');
        Storage::disk('public')->assertExists($screenshots->pluck('path')->all());
    }

    public function test_small_images_are_rejected(): void
    {
        $this->post('/admin/screenshots', ['images' => [UploadedFile::fake()->image('tiny.jpg', 320, 200)]])
            ->assertSessionHasErrors('images.0');

        $this->assertSame(0, Screenshot::count());
    }

    public function test_non_images_are_rejected(): void
    {
        $this->post('/admin/screenshots', [
            'images' => [
                UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
                UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
            ],
        ])->assertSessionHasErrors(['images.0', 'images.1']);

        $this->assertSame(0, Screenshot::count());
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_alt_text_is_saved(): void
    {
        $screenshot = Screenshot::factory()->for(Game::current())->create();

        $this->put("/admin/screenshots/{$screenshot->id}", ['alt' => ['en' => 'A garden', 'ru' => 'Сад']])
            ->assertSessionHasNoErrors();

        $this->assertSame('Сад', $screenshot->fresh()->translate('alt', 'ru'));
    }

    public function test_deleting_a_screenshot_removes_its_file(): void
    {
        $this->post('/admin/screenshots', ['images' => [UploadedFile::fake()->image('shot.jpg', 1280, 720)]]);
        $screenshot = Screenshot::sole();
        Storage::disk('public')->assertExists($screenshot->path);

        $this->delete("/admin/screenshots/{$screenshot->id}")->assertRedirect();

        $this->assertModelMissing($screenshot);
        Storage::disk('public')->assertMissing($screenshot->path);
    }

    public function test_screenshots_can_be_reordered(): void
    {
        $game = Game::current();
        [$first, $second] = Screenshot::factory()->for($game)->count(2)->create();

        $this->post("/admin/screenshots/{$second->id}/move/up")->assertRedirect();

        $this->assertSame([$second->id, $first->id], $game->screenshots()->pluck('id')->all());
    }
}
