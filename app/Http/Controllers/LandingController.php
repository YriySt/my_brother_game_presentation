<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        $game = Game::current()->load(['features', 'screenshots']);

        $paragraphs = $game->descriptionParagraphs();
        $trailer = $game->trailer();

        // Sections without content are not rendered and not shown in the menu.
        $sections = array_keys(array_filter([
            'about' => $paragraphs !== [],
            'features' => $game->features->isNotEmpty(),
            'trailer' => $trailer !== null,
            'gallery' => $game->screenshots->isNotEmpty(),
        ]));

        return view('landing', [
            'game' => $game,
            'title' => $game->translate('title'),
            'tagline' => $game->translate('tagline'),
            'paragraphs' => $paragraphs,
            'trailer' => $trailer,
            'cover' => $game->screenshots->first(),
            'sections' => $sections,
            'links' => array_filter(config('site.links')),
        ]);
    }
}
