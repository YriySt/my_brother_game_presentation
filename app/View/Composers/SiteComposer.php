<?php

namespace App\View\Composers;

use App\Models\Game;
use App\Models\Post;
use App\Support\Locales;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Data every public page shares: the game, the menu, store links
 * and the same page in other languages (for hreflang and the language switcher).
 */
class SiteComposer
{
    public function compose(View $view): void
    {
        // Already composed for the page that extends the layout.
        if (array_key_exists('navigation', $view->getData())) {
            return;
        }

        /** @var Game $game */
        $game = $view->getData()['game'] ?? Game::current();

        $cover = $game->relationLoaded('screenshots') ? $game->screenshots->first() : $game->screenshots()->first();

        $view->with([
            'game' => $game,
            'siteTitle' => $game->translate('title'),
            'siteTagline' => $game->translate('tagline'),
            'siteCover' => $cover?->url(),
            'storeUrl' => $game->primaryStoreUrl(),
            'navigation' => $this->navigation($game),
            'alternates' => $alternates = $this->alternates(),
            'canonical' => $alternates[app()->getLocale()] ?? url()->current(),
        ]);
    }

    /**
     * Menu items for sections that have content.
     *
     * @return array<string, string> key => URL
     */
    private function navigation(Game $game): array
    {
        $has = fn (string $relation) => $game->relationLoaded($relation)
            ? $game->{$relation}->isNotEmpty()
            : $game->{$relation}()->exists();

        $landing = route('landing');
        $mediaAnchor = $game->trailer_youtube_id ? 'trailer' : 'gallery';

        return array_filter([
            'about' => $game->descriptionParagraphs() !== [] ? "{$landing}#about" : null,
            'features' => $has('features') ? "{$landing}#features" : null,
            'media' => $game->trailer_youtube_id || $has('screenshots') ? "{$landing}#{$mediaAnchor}" : null,
            'news' => Post::published()->exists() ? route('news.index') : null,
            'requirements' => $game->hasRequirements() ? "{$landing}#requirements" : null,
            'faq' => $has('faqs') ? "{$landing}#faq" : null,
        ]);
    }

    /**
     * The current page in every site language.
     *
     * @return array<string, string> locale => URL
     */
    private function alternates(): array
    {
        $route = Route::current();
        $localized = $route?->getName() && in_array('locale', $route->parameterNames(), true);

        $urls = [];

        foreach (Locales::codes() as $code) {
            $urls[$code] = $localized
                ? route($route->getName(), [...$route->parameters(), 'locale' => $code])
                : route('landing', ['locale' => $code]);
        }

        return $urls;
    }
}
