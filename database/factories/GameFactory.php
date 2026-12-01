<?php

namespace Database\Factories;

use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Game>
 */
class GameFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => ['en' => 'The Bloom', 'ru' => 'Цветение'],
            'tagline' => ['en' => fake()->sentence(), 'ru' => 'Слоган на русском'],
            'description' => ['en' => fake()->paragraphs(2, true), 'ru' => "Первый абзац.\n\nВторой абзац."],
            'trailer_youtube_id' => null,
        ];
    }

    public function withTrailer(string $videoId = 'dQw4w9WgXcQ'): static
    {
        return $this->state(['trailer_youtube_id' => $videoId]);
    }
}
