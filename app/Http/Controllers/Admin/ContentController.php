<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContentRequest;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function edit(): View
    {
        return view('admin.content.edit', [
            'game' => Game::current()->load('features'),
        ]);
    }

    public function update(UpdateContentRequest $request): RedirectResponse
    {
        Game::current()->update($request->validated());

        return to_route('admin.content.edit')->with('status', 'Texts saved.');
    }
}
