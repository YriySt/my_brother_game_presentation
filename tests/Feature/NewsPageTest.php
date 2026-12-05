<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_posts_are_listed_newest_first(): void
    {
        Post::factory()->create(['title' => ['en' => 'Older post'], 'published_at' => now()->subWeek()]);
        Post::factory()->create(['title' => ['en' => 'Newer post'], 'published_at' => now()->subDay()]);

        $this->get('/en/news')->assertOk()->assertSeeInOrder(['Newer post', 'Older post']);
    }

    public function test_drafts_and_scheduled_posts_are_hidden(): void
    {
        Post::factory()->draft()->create(['slug' => 'draft', 'title' => ['en' => 'Secret draft']]);
        Post::factory()->scheduled()->create(['slug' => 'later', 'title' => ['en' => 'Coming next week']]);

        $this->get('/en/news')->assertOk()->assertDontSee('Secret draft')->assertDontSee('Coming next week');
        $this->get('/en')->assertOk()->assertDontSee('Secret draft')->assertDontSee('id="news"', false);

        $this->get('/en/news/draft')->assertNotFound();
        $this->get('/en/news/later')->assertNotFound();
    }

    public function test_post_is_shown_in_the_requested_language(): void
    {
        Post::factory()->create([
            'slug' => 'first-look',
            'title' => ['en' => 'First look', 'ru' => 'Первый взгляд'],
            'body' => ['en' => 'Hello.', 'ru' => ''],
        ]);

        $this->get('/ru/news/first-look')
            ->assertOk()
            ->assertSee('Первый взгляд')
            ->assertSee('Hello.', false)
            ->assertSee('hreflang="en" href="'.url('/en/news/first-look').'"', false)
            ->assertSee('property="og:type" content="article"', false);
    }

    public function test_markdown_is_rendered_and_raw_html_is_escaped(): void
    {
        Post::factory()->create([
            'slug' => 'markdown',
            'body' => ['en' => "## Big news\n\n**Bold** <script>alert(1)</script> [bad](javascript:alert(1))"],
        ]);

        $this->get('/en/news/markdown')
            ->assertOk()
            ->assertSee('<h2>Big news</h2>', false)
            ->assertSee('<strong>Bold</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('href="javascript:', false);
    }

    public function test_landing_shows_the_latest_posts(): void
    {
        Post::factory()->count(4)->sequence(fn ($sequence) => [
            'title' => ['en' => "Post {$sequence->index}"],
            'published_at' => now()->subDays(10 - $sequence->index),
        ])->create();

        $this->get('/en')
            ->assertOk()
            ->assertSee('id="news"', false)
            ->assertSeeInOrder(['Post 3', 'Post 2', 'Post 1'])
            ->assertDontSee('Post 0');
    }

    public function test_news_list_is_paginated(): void
    {
        Post::factory()->count(config('site.news.per_page') + 1)->create();

        $this->get('/en/news')->assertOk()->assertSee('rel="next"', false);
        $this->get('/en/news?page=2')->assertOk()->assertSee('rel="prev"', false);
    }

    public function test_unknown_post_is_not_found(): void
    {
        $this->get('/en/news/missing')->assertNotFound();
    }
}
