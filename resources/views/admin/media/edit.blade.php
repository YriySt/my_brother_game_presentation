@use('App\Support\Locales')
@use('Illuminate\Support\Arr')
@extends('layouts.admin')

@section('title', 'Gallery & trailer')

@section('content')
    <h1 class="text-2xl font-semibold">Gallery & trailer</h1>

    <section id="trailer" class="card mt-6">
        <h2 class="text-lg font-semibold">Trailer</h2>
        <p class="mt-1 text-sm text-zinc-500">
            Paste a YouTube link. The player loads only after a visitor presses play. Clear the field and save to remove the trailer.
        </p>

        <form method="POST" action="{{ route('admin.media.trailer') }}" class="mt-4 flex flex-col gap-3 sm:flex-row">
            @csrf
            @method('PUT')
            <label for="trailer_url" class="sr-only">YouTube link</label>
            <input id="trailer_url" name="trailer_url" type="text" inputmode="url"
                   value="{{ old('trailer_url', $game->trailer()?->watchUrl()) }}"
                   placeholder="https://www.youtube.com/watch?v=…"
                   @class(['input flex-1', 'input-error' => $errors->has('trailer_url')])>
            <button class="btn">Save trailer</button>
        </form>
        @error('trailer_url')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @if ($trailer = $game->trailer())
            <img src="{{ $trailer->thumbnailUrl() }}" alt="Current trailer thumbnail" class="mt-4 aspect-video w-64 rounded-lg object-cover ring-1 ring-zinc-200">
        @endif
    </section>

    <section id="screenshots" class="card mt-8 scroll-mt-6">
        <h2 class="text-lg font-semibold">Screenshots</h2>
        <p class="mt-1 text-sm text-zinc-500">
            JPG, PNG or WebP, at least {{ $limits['min_width'] }}×{{ $limits['min_height'] }} px and up to {{ $limits['max_kilobytes'] / 1024 }} MB each,
            up to {{ $limits['max_files_per_upload'] }} at a time.
            The first screenshot is also the hero background and the preview image for social networks.
        </p>

        <form method="POST" action="{{ route('admin.screenshots.store') }}" enctype="multipart/form-data" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
            @csrf
            <label for="images" class="sr-only">Screenshots</label>
            <input id="images" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required
                   class="block w-full text-sm text-zinc-600 file:mr-4 file:rounded-lg file:border-0 file:bg-zinc-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-zinc-900 hover:file:bg-zinc-200">
            <button class="btn shrink-0">Upload</button>
        </form>

        @php($uploadErrors = array_unique([...$errors->get('images'), ...Arr::flatten($errors->get('images.*'))]))
        @if ($uploadErrors)
            <ul class="mt-2 space-y-1 text-sm text-red-600">
                @foreach ($uploadErrors as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @if ($game->screenshots->isEmpty())
            <p class="mt-6 rounded-lg border border-dashed border-zinc-300 p-8 text-center text-sm text-zinc-500">No screenshots yet.</p>
        @else
            <ul class="mt-6 grid gap-6 sm:grid-cols-2">
                @foreach ($game->screenshots as $screenshot)
                    <li class="overflow-hidden rounded-xl bg-zinc-50 ring-1 ring-zinc-200">
                        <div class="relative">
                            <img src="{{ $screenshot->url() }}" alt="" loading="lazy" class="aspect-video w-full object-cover">
                            @if ($loop->first)
                                <span class="absolute top-2 left-2 rounded-md bg-zinc-900/80 px-2 py-0.5 text-xs font-semibold text-white">Cover</span>
                            @endif
                            <span class="absolute top-2 right-2 rounded-md bg-zinc-900/60 px-2 py-0.5 text-xs text-white tabular-nums">{{ $screenshot->width }}×{{ $screenshot->height }}</span>
                        </div>

                        <form method="POST" action="{{ route('admin.screenshots.update', $screenshot) }}" class="space-y-3 p-4">
                            @csrf
                            @method('PUT')
                            @foreach (Locales::all() as $code => $language)
                                <div>
                                    <label for="alt-{{ $screenshot->id }}-{{ $code }}" class="field-label">Alt text · {{ $language }}</label>
                                    <input id="alt-{{ $screenshot->id }}-{{ $code }}" name="alt[{{ $code }}]" value="{{ $screenshot->alt[$code] ?? '' }}"
                                           maxlength="200" lang="{{ $code }}" class="input mt-1" placeholder="What is on the screenshot?">
                                </div>
                            @endforeach
                            <button class="btn-secondary">Save alt text</button>
                        </form>

                        <div class="flex items-center justify-between border-t border-zinc-200 px-4 py-2">
                            <x-admin.move-buttons route="admin.screenshots.move" :model="$screenshot" :first="$loop->first" :last="$loop->last" />

                            <form method="POST" action="{{ route('admin.screenshots.destroy', $screenshot) }}" data-confirm="Delete this screenshot?">
                                @csrf
                                @method('DELETE')
                                <button class="link-danger">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
