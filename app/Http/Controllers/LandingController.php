<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Post;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        $game = Game::current()->load(['features', 'screenshots', 'faqs']);

        // Sections without content are not rendered (the menu is built the same way, see SiteComposer).
        return view('landing', [
            'game' => $game,
            'paragraphs' => $game->descriptionParagraphs(),
            'trailer' => $game->trailer(),
            'posts' => Post::published()->newestFirst()->take(config('site.news.on_landing'))->get(),
        ]);
    }
}
