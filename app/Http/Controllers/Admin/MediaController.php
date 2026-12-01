<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTrailerRequest;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function edit(): View
    {
        return view('admin.media.edit', [
            'game' => Game::current()->load('screenshots'),
            'limits' => config('site.screenshots'),
        ]);
    }

    public function updateTrailer(UpdateTrailerRequest $request): RedirectResponse
    {
        $videoId = $request->videoId();

        Game::current()->update(['trailer_youtube_id' => $videoId]);

        return to_route('admin.media.edit')->with('status', $videoId ? 'Trailer saved.' : 'Trailer removed.');
    }
}
