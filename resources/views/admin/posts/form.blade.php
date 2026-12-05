@extends('layouts.admin')

@section('title', $post->exists ? 'Edit post' : 'New post')

@section('content')
    <a href="{{ route('admin.posts.index') }}" class="text-sm text-zinc-500 hover:text-zinc-900">← Back to news</a>

    <h1 class="mt-2 text-2xl font-semibold">{{ $post->exists ? 'Edit post' : 'New post' }}</h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
          class="mt-6 space-y-8">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        <div class="card space-y-8">
            <x-admin.translatable-field name="title" label="Title" :values="$post->title" maxlength="150" required />

            <x-admin.translatable-field name="excerpt" label="Short description" type="textarea" rows="2" :values="$post->excerpt" maxlength="300"
                                        hint="One or two sentences for the news card and link previews. When empty, the beginning of the text is used." />

            <x-admin.translatable-field name="body" label="Text" type="textarea" rows="14" :values="$post->body" maxlength="20000" required
                                        hint="Markdown: ## Heading, **bold**, *italic*, [link](https://…), - list, > quote. Leave an empty line between paragraphs. HTML is not allowed." />
        </div>

        <div class="grid gap-8 md:grid-cols-2">
            <section class="card space-y-5">
                <h2 class="text-lg font-semibold">Publication</h2>

                @php $publish = (bool) old('publish', $post->published_at !== null); @endphp
                <label class="flex items-center gap-2.5 text-sm font-medium">
                    <input type="hidden" name="publish" value="0">
                    <input type="checkbox" name="publish" value="1" class="size-4 rounded border-zinc-300" @checked($publish)>
                    Published
                </label>

                <div>
                    <label for="published_at" class="field-label">Publication date</label>
                    <input id="published_at" type="datetime-local" name="published_at"
                           value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                           @class(['input mt-1.5', 'input-error' => $errors->has('published_at')])>
                    <p class="mt-1.5 text-sm text-zinc-500">Empty = right now. A future date schedules the post. Unticked “Published” keeps it a draft.</p>
                    @error('published_at')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="field-label">Address</label>
                    <div class="mt-1.5 flex items-center rounded-lg ring-1 ring-zinc-300 focus-within:ring-2 focus-within:ring-zinc-900">
                        <span class="pl-3 text-sm text-zinc-400">/news/</span>
                        <input id="slug" name="slug" value="{{ old('slug', $post->slug) }}" maxlength="120" placeholder="made-from-the-title"
                               class="block w-full min-w-0 rounded-lg border-0 bg-transparent py-2 pr-3 pl-0.5 text-sm text-zinc-900 placeholder:text-zinc-400 focus:ring-0 focus:outline-none">
                    </div>
                    <p class="mt-1.5 text-sm text-zinc-500">Latin letters, digits and hyphens. Leave empty to make it from the English title.</p>
                    @error('slug')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <section class="card space-y-4">
                <h2 class="text-lg font-semibold">Cover</h2>
                <p class="text-sm text-zinc-500">
                    JPG, PNG or WebP, at least {{ config('site.screenshots.min_width') }}×{{ config('site.screenshots.min_height') }} px, up to {{ config('site.screenshots.max_kilobytes') / 1024 }} MB.
                    16:9 works best. Also the preview image in social networks.
                </p>

                @if ($cover = $post->coverUrl())
                    <img src="{{ $cover }}" alt="Current cover" class="aspect-video w-full rounded-lg object-cover ring-1 ring-zinc-200">
                    <label class="flex items-center gap-2 text-sm text-zinc-600">
                        <input type="checkbox" name="remove_cover" value="1" class="size-4 rounded border-zinc-300">
                        Remove the cover
                    </label>
                @endif

                <div>
                    <label for="cover" class="sr-only">Cover image</label>
                    <input id="cover" type="file" name="cover" accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-sm text-zinc-600 file:mr-4 file:rounded-lg file:border-0 file:bg-zinc-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-zinc-900 hover:file:bg-zinc-200">
                    @error('cover')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.posts.index') }}" class="btn-secondary">Cancel</a>
            <button class="btn">{{ $post->exists ? 'Save post' : 'Add post' }}</button>
        </div>
    </form>
@endsection
