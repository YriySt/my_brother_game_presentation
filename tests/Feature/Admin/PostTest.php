<?php

namespace Tests\Feature\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    /** @return array<string, mixed> */
    private function form(array $overrides = []): array
    {
        return [
            'title' => ['en' => 'First look', 'ru' => 'Первый взгляд'],
            'excerpt' => ['en' => '', 'ru' => ''],
            'body' => ['en' => 'Hello world.', 'ru' => 'Привет.'],
            'slug' => '',
            'publish' => '1',
            'published_at' => '',
            ...$overrides,
        ];
    }

    public function test_pages_are_shown(): void
    {
        Post::factory()->create(['title' => ['en' => 'Devlog one']]);
        Post::factory()->draft()->create(['title' => ['en' => 'Unfinished']]);

        $this->get('/admin/posts')->assertOk()->assertSee('Devlog one')->assertSee('Unfinished')->assertSee('Draft');
        $this->get('/admin/posts/create')->assertOk();
    }

    public function test_post_is_published_now_with_a_slug_from_the_title(): void
    {
        $this->freezeSecond();

        $this->post('/admin/posts', $this->form())->assertRedirect('/admin/posts')->assertSessionHasNoErrors();

        $post = Post::sole();
        $this->assertSame('first-look', $post->slug);
        $this->assertTrue($post->published_at->equalTo(now()));
        $this->assertTrue($post->isPublished());
    }

    public function test_slugs_stay_unique(): void
    {
        Post::factory()->create(['slug' => 'first-look']);

        $this->post('/admin/posts', $this->form())->assertSessionHasNoErrors();
        $this->assertTrue(Post::where('slug', 'first-look-2')->exists());

        $this->post('/admin/posts', $this->form(['slug' => 'first-look']))->assertSessionHasErrors('slug');
        $this->post('/admin/posts', $this->form(['slug' => 'Bad Slug!']))->assertSessionHasErrors('slug');
    }

    public function test_unticked_publish_makes_a_draft_and_a_future_date_schedules(): void
    {
        $this->post('/admin/posts', $this->form(['publish' => '0', 'published_at' => '2026-01-01T10:00']));
        $this->assertSame('Draft', Post::sole()->status());

        Post::query()->delete();

        $this->post('/admin/posts', $this->form(['published_at' => now()->addMonth()->format('Y-m-d\TH:i')]));
        $this->assertSame('Scheduled', Post::sole()->status());
    }

    public function test_cover_is_uploaded_replaced_and_removed(): void
    {
        $this->post('/admin/posts', $this->form(['cover' => UploadedFile::fake()->image('cover.jpg', 1600, 900)]))
            ->assertSessionHasNoErrors();

        $post = Post::sole();
        $first = $post->cover_path;
        Storage::disk('public')->assertExists($first);
        $this->assertSame([1600, 900], [$post->cover_width, $post->cover_height]);

        $this->put("/admin/posts/{$post->id}", $this->form(['slug' => $post->slug, 'cover' => UploadedFile::fake()->image('new.png', 1280, 720)]))
            ->assertSessionHasNoErrors();

        $second = $post->fresh()->cover_path;
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        $this->put("/admin/posts/{$post->id}", $this->form(['slug' => $post->slug, 'remove_cover' => '1']))
            ->assertSessionHasNoErrors();

        $this->assertNull($post->fresh()->cover_path);
        Storage::disk('public')->assertMissing($second);
    }

    public function test_svg_cover_is_rejected(): void
    {
        $svg = UploadedFile::fake()->createWithContent('cover.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

        $this->post('/admin/posts', $this->form(['cover' => $svg]))->assertSessionHasErrors('cover');

        $this->assertSame(0, Post::count());
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_deleting_a_post_removes_its_cover(): void
    {
        Storage::disk('public')->put('news/cover.jpg', 'image');
        $post = Post::factory()->withCover('news/cover.jpg')->create();

        $this->delete("/admin/posts/{$post->id}")->assertRedirect('/admin/posts');

        $this->assertModelMissing($post);
        Storage::disk('public')->assertMissing('news/cover.jpg');
    }

    public function test_guests_cannot_manage_news(): void
    {
        auth()->logout();

        $this->get('/admin/posts')->assertRedirect('/admin/login');
        $this->post('/admin/posts', $this->form())->assertRedirect('/admin/login');
        $this->assertSame(0, Post::count());
    }
}
