<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'slug' => Str::slug($title),
            'title' => ['en' => rtrim($title, '.'), 'ru' => 'Новость'],
            'excerpt' => null,
            'body' => ['en' => fake()->paragraphs(3, true), 'ru' => "Первый абзац.\n\nВторой абзац."],
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(['published_at' => null]);
    }

    public function scheduled(): static
    {
        return $this->state(['published_at' => now()->addWeek()]);
    }

    public function withCover(string $path = 'news/cover.jpg'): static
    {
        return $this->state(['cover_path' => $path, 'cover_width' => 1600, 'cover_height' => 900]);
    }
}
