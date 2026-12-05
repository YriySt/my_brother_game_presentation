<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateDetailsRequest;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Genre, release date, platforms and system requirements.
 */
class DetailsController extends Controller
{
    public function edit(): View
    {
        return view('admin.details.edit', [
            'game' => Game::current(),
            'platforms' => config('site.platforms'),
        ]);
    }

    public function update(UpdateDetailsRequest $request): RedirectResponse
    {
        Game::current()->update([
            ...$request->validated(),
            // Unticking every box sends nothing at all.
            'platforms' => $request->validated('platforms', []),
        ]);

        return to_route('admin.details.edit')->with('status', 'Game info saved.');
    }
}
