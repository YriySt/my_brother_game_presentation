@extends('layouts.admin')

@section('title', 'Links')

@section('content')
    <h1 class="text-2xl font-semibold">Links</h1>
    <p class="mt-1 text-sm text-zinc-500">Full addresses starting with https://. Empty links are hidden on the site.</p>

    <form method="POST" action="{{ route('admin.links.update') }}" class="mt-6 space-y-8">
        @csrf
        @method('PUT')

        @foreach ($groups as $group)
            <section class="card">
                <h2 class="text-lg font-semibold">{{ $group['title'] }}</h2>
                <p class="mt-1 text-sm text-zinc-500">{{ $group['hint'] }}</p>

                <div class="mt-5 grid gap-x-6 gap-y-4 md:grid-cols-2">
                    @foreach ($group['links'] as $key => $label)
                        <div>
                            <label for="link-{{ $key }}" class="field-label">{{ $label }}</label>
                            <input id="link-{{ $key }}" type="url" name="links[{{ $key }}]" inputmode="url" maxlength="255"
                                   value="{{ old("links.{$key}", $game->links[$key] ?? '') }}" placeholder="https://…"
                                   @class(['input mt-1.5', 'input-error' => $errors->has("links.{$key}")])>
                            @error("links.{$key}")
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        <section class="card">
            <h2 class="text-lg font-semibold">Press & business</h2>
            <p class="mt-1 text-sm text-zinc-500">Contact email in the footer.</p>

            <div class="mt-5 md:w-1/2 md:pr-3">
                <label for="link-press_email" class="field-label">Email</label>
                <input id="link-press_email" type="email" name="links[press_email]" maxlength="255"
                       value="{{ old('links.press_email', $game->links['press_email'] ?? '') }}" placeholder="press@studio.com"
                       @class(['input mt-1.5', 'input-error' => $errors->has('links.press_email')])>
                @error('links.press_email')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        <div class="flex justify-end">
            <button class="btn">Save links</button>
        </div>
    </form>
@endsection
