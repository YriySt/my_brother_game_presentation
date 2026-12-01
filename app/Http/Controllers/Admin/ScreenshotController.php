<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Direction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreScreenshotsRequest;
use App\Http\Requests\Admin\UpdateScreenshotRequest;
use App\Models\Game;
use App\Models\Screenshot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Throwable;

class ScreenshotController extends Controller
{
    public function store(StoreScreenshotsRequest $request): RedirectResponse
    {
        $game = Game::current();
        $images = $request->file('images');

        foreach ($images as $image) {
            [$width, $height] = $image->dimensions();

            // Random file name (hashName), so user input never ends up in a path.
            $path = $image->store(config('site.screenshots.directory'), config('site.screenshots.disk'));

            try {
                $game->screenshots()->create(['path' => $path, 'width' => $width, 'height' => $height]);
            } catch (Throwable $e) {
                Screenshot::disk()->delete($path);

                throw $e;
            }
        }

        return $this->backToMedia('Uploaded '.count($images).' '.Str::plural('screenshot', count($images)).'.');
    }

    public function update(UpdateScreenshotRequest $request, Screenshot $screenshot): RedirectResponse
    {
        $screenshot->update($request->validated());

        return $this->backToMedia('Alt text saved.');
    }

    public function destroy(Screenshot $screenshot): RedirectResponse
    {
        $screenshot->delete();

        return $this->backToMedia('Screenshot deleted.');
    }

    public function move(Screenshot $screenshot, Direction $direction): RedirectResponse
    {
        $screenshot->move($direction);

        return $this->backToMedia();
    }

    private function backToMedia(?string $status = null): RedirectResponse
    {
        return redirect(route('admin.media.edit').'#screenshots')->with('status', $status);
    }
}
