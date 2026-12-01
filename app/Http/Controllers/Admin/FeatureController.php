<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Direction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FeatureRequest;
use App\Models\Feature;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeatureController extends Controller
{
    public function create(): View
    {
        return view('admin.features.form', ['feature' => new Feature]);
    }

    public function store(FeatureRequest $request): RedirectResponse
    {
        Game::current()->features()->create($request->validated());

        return $this->backToList('Feature added.');
    }

    public function edit(Feature $feature): View
    {
        return view('admin.features.form', ['feature' => $feature]);
    }

    public function update(FeatureRequest $request, Feature $feature): RedirectResponse
    {
        $feature->update($request->validated());

        return $this->backToList('Feature saved.');
    }

    public function destroy(Feature $feature): RedirectResponse
    {
        $feature->delete();

        return $this->backToList('Feature deleted.');
    }

    public function move(Feature $feature, Direction $direction): RedirectResponse
    {
        $feature->move($direction);

        return $this->backToList();
    }

    private function backToList(?string $status = null): RedirectResponse
    {
        return redirect(route('admin.content.edit').'#features')->with('status', $status);
    }
}
