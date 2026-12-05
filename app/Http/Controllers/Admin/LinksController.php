<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLinksRequest;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Store pages, social networks and the press email.
 */
class LinksController extends Controller
{
    public function edit(): View
    {
        return view('admin.links.edit', [
            'game' => Game::current(),
            'groups' => [
                'stores' => ['title' => 'Stores', 'hint' => 'The first filled store is the main “Wishlist” button on the site.', 'links' => config('site.links.stores')],
                'community' => ['title' => 'Community', 'hint' => 'Shown in the “Follow the development” block and in the footer.', 'links' => config('site.links.community')],
            ],
        ]);
    }

    public function update(UpdateLinksRequest $request): RedirectResponse
    {
        // Empty fields are not stored, so they disappear from the site.
        Game::current()->update(['links' => array_filter($request->validated('links', []), 'filled')]);

        return to_route('admin.links.edit')->with('status', 'Links saved.');
    }
}
