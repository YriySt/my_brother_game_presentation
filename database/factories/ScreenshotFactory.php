<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Screenshot;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Screenshot>
 */
class ScreenshotFactory extends Factory
{
    public function definition(): array
    {
        return [
            'game_id' => Game::factory(),
            'path' => 'screenshots/'.Str::random(40).'.jpg',
            'width' => 1600,
            'height' => 900,
            'alt' => null,
        ];
    }
}
