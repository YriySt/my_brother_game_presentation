<?php

namespace Database\Factories;

use App\Models\Feature;
use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Feature>
 */
class FeatureFactory extends Factory
{
    public function definition(): array
    {
        return [
            'game_id' => Game::factory(),
            'title' => ['en' => fake()->words(3, true), 'ru' => 'Особенность'],
            'body' => ['en' => fake()->sentence(), 'ru' => 'Описание особенности.'],
        ];
    }
}
