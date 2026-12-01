<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Screenshot;
use GdImage;
use Illuminate\Database\Seeder;

/**
 * Placeholder content so a fresh clone shows a complete page.
 * Everything here is meant to be replaced from the admin panel.
 *
 * Safe to run again: features and screenshots are only added when there are none.
 */
class DemoContentSeeder extends Seeder
{
    private const WIDTH = 1600;

    private const HEIGHT = 900;

    /** Sky top, sky bottom, two glow colours (RGB). */
    private const PALETTES = [
        [[12, 18, 32], [62, 30, 66], [242, 143, 173], [127, 209, 185]],
        [[6, 20, 16], [24, 62, 46], [168, 230, 207], [247, 184, 203]],
        [[22, 10, 16], [96, 38, 32], [255, 176, 110], [242, 143, 173]],
        [[8, 16, 30], [22, 62, 84], [120, 200, 255], [168, 230, 207]],
        [[16, 10, 30], [62, 38, 94], [200, 160, 255], [242, 143, 173]],
        [[34, 24, 44], [150, 92, 96], [255, 226, 180], [255, 160, 180]],
    ];

    private const ALT = [
        ['en' => 'Glowing blossoms over the hills at dusk', 'ru' => 'Светящиеся цветы над холмами в сумерках'],
        ['en' => 'A quiet forest clearing at night', 'ru' => 'Тихая лесная поляна ночью'],
        ['en' => 'Embers drifting over the valley', 'ru' => 'Искры над долиной'],
        ['en' => 'A cold bloom by the sea', 'ru' => 'Холодное цветение у моря'],
        ['en' => 'Violet sky over the garden', 'ru' => 'Фиолетовое небо над садом'],
        ['en' => 'First light of the morning', 'ru' => 'Первый утренний свет'],
    ];

    public function run(): void
    {
        $game = Game::current();

        $game->update([
            'title' => ['en' => 'The Bloom', 'ru' => 'The Bloom'],
            'tagline' => [
                'en' => 'Grow a living world from a single seed.',
                'ru' => 'Вырастите живой мир из одного семени.',
            ],
            'description' => [
                'en' => "This is demo text. Replace it in the admin panel with a few paragraphs about your game: the world, the hero, and what the player does.\n\nKeep it short and vivid. Visitors decide in seconds whether they want to keep scrolling, so start with the most interesting part.",
                'ru' => "Это демо-текст. Замените его в админ-панели на пару абзацев о вашей игре: мир, герой и то, чем занимается игрок.\n\nПишите коротко и ярко. Посетитель за несколько секунд решает, листать ли дальше, поэтому начните с самого интересного.",
            ],
        ]);

        if ($game->features()->doesntExist()) {
            foreach ($this->features() as $feature) {
                $game->features()->create($feature);
            }
        }

        if ($game->screenshots()->doesntExist()) {
            $this->seedScreenshots($game);
        }
    }

    /** @return list<array{title: array<string, string>, body: array<string, string>}> */
    private function features(): array
    {
        return [
            [
                'title' => ['en' => 'A world that grows with you', 'ru' => 'Мир, который растёт вместе с вами'],
                'body' => ['en' => 'Every choice leaves a mark on the land.', 'ru' => 'Каждое решение оставляет след на этой земле.'],
            ],
            [
                'title' => ['en' => 'Hand-painted art', 'ru' => 'Рисованная графика'],
                'body' => ['en' => 'Every scene is drawn by hand.', 'ru' => 'Каждая сцена нарисована вручную.'],
            ],
            [
                'title' => ['en' => 'Original soundtrack', 'ru' => 'Оригинальный саундтрек'],
                'body' => ['en' => 'Music that reacts to what happens on screen.', 'ru' => 'Музыка, которая откликается на происходящее.'],
            ],
            [
                'title' => ['en' => 'Secrets in every corner', 'ru' => 'Секреты в каждом уголке'],
                'body' => ['en' => 'Curious players will find more than the story.', 'ru' => 'Любопытный игрок найдёт больше, чем сюжет.'],
            ],
        ];
    }

    private function seedScreenshots(Game $game): void
    {
        if (! extension_loaded('gd')) {
            $this->command?->warn('The GD extension is not installed: demo screenshots were skipped.');

            return;
        }

        foreach (self::PALETTES as $index => $palette) {
            $path = config('site.screenshots.directory').'/demo-'.($index + 1).'.jpg';

            Screenshot::disk()->put($path, $this->paint($palette, seed: $index));

            $game->screenshots()->create([
                'path' => $path,
                'width' => self::WIDTH,
                'height' => self::HEIGHT,
                'alt' => self::ALT[$index],
            ]);
        }
    }

    /**
     * Procedural placeholder art: a gradient sky, soft glowing "blooms",
     * drifting pollen and two layers of dark hills.
     */
    private function paint(array $palette, int $seed): string
    {
        [$top, $bottom, $glowA, $glowB] = $palette;
        mt_srand($seed * 7919 + 17);

        $image = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagealphablending($image, true);

        for ($y = 0; $y < self::HEIGHT; $y++) {
            $t = $y / (self::HEIGHT - 1);
            $rgb = array_map(fn (int $a, int $b) => (int) round($a + ($b - $a) * $t), $top, $bottom);
            imageline($image, 0, $y, self::WIDTH, $y, imagecolorallocate($image, ...$rgb));
        }

        for ($i = 0; $i < 9; $i++) {
            $this->glow(
                $image,
                x: mt_rand(0, self::WIDTH),
                y: mt_rand((int) (self::HEIGHT * 0.15), (int) (self::HEIGHT * 0.85)),
                radius: mt_rand(90, 340),
                rgb: $i % 2 === 0 ? $glowA : $glowB,
            );
        }

        for ($i = 0; $i < 140; $i++) {
            $size = mt_rand(2, 6);
            $color = imagecolorallocatealpha($image, ...[...($i % 3 === 0 ? $glowB : $glowA), mt_rand(20, 90)]);
            imagefilledellipse($image, mt_rand(0, self::WIDTH), mt_rand(0, self::HEIGHT), $size, $size, $color);
        }

        foreach ([[0.74, 34, 0.35], [0.84, 24, 0.15]] as [$base, $amplitude, $shade]) {
            $points = [0, self::HEIGHT];

            for ($x = 0; $x <= self::WIDTH; $x += 32) {
                $y = self::HEIGHT * $base
                    + sin($x / 190 + $seed * 1.7 + $base * 10) * $amplitude
                    + sin($x / 63 + $seed) * $amplitude / 3;
                array_push($points, $x, (int) $y);
            }

            array_push($points, self::WIDTH, self::HEIGHT);
            $hill = array_map(fn (int $channel) => (int) ($channel * $shade), $top);
            imagefilledpolygon($image, $points, imagecolorallocate($image, ...$hill));
        }

        ob_start();
        imagejpeg($image, quality: 86);

        return ob_get_clean();
    }

    /** Stacked translucent discs read as a soft light source. */
    private function glow(GdImage $image, int $x, int $y, int $radius, array $rgb): void
    {
        for ($r = $radius; $r > 4; $r -= 5) {
            $color = imagecolorallocatealpha($image, ...[...$rgb, 123]);
            imagefilledellipse($image, $x, $y, $r * 2, $r * 2, $color);
        }

        $core = imagecolorallocatealpha($image, ...[...$rgb, 40]);
        imagefilledellipse($image, $x, $y, 10, 10, $core);
    }
}
