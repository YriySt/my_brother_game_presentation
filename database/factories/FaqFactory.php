<?php

namespace Database\Factories;

use App\Models\Faq;
use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    public function definition(): array
    {
        return [
            'game_id' => Game::factory(),
            'question' => ['en' => rtrim(fake()->sentence(), '.').'?', 'ru' => 'Вопрос?'],
            'answer' => ['en' => fake()->sentence(), 'ru' => 'Ответ.'],
        ];
    }
}
