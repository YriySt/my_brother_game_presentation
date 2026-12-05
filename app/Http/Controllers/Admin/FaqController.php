<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Direction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        return view('admin.faqs.index', ['faqs' => Game::current()->faqs]);
    }

    public function create(): View
    {
        return view('admin.faqs.form', ['faq' => new Faq]);
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        Game::current()->faqs()->create($request->validated());

        return $this->backToList('Question added.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', ['faq' => $faq]);
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        $faq->update($request->validated());

        return $this->backToList('Question saved.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return $this->backToList('Question deleted.');
    }

    public function move(Faq $faq, Direction $direction): RedirectResponse
    {
        $faq->move($direction);

        return $this->backToList();
    }

    private function backToList(?string $status = null): RedirectResponse
    {
        return to_route('admin.faqs.index')->with('status', $status);
    }
}
