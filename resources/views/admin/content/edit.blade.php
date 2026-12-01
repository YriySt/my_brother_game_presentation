@use('App\Support\Locales')
@extends('layouts.admin')

@section('title', 'Texts')

@section('content')
    <h1 class="text-2xl font-semibold">Landing texts</h1>
    <p class="mt-1 text-sm text-zinc-500">
        Fill in every language. Empty translations fall back to {{ Locales::all()[Locales::fallback()] }}.
    </p>

    <form method="POST" action="{{ route('admin.content.update') }}" class="card mt-6 space-y-8">
        @csrf
        @method('PUT')

        <x-admin.translatable-field name="title" label="Game title" :values="$game->title" maxlength="80" required />

        <x-admin.translatable-field name="tagline" label="Tagline" :values="$game->tagline" maxlength="160"
                                    hint="One sentence under the title. Also used as the page description for search engines and link previews." />

        <x-admin.translatable-field name="description" label="About the game" type="textarea" rows="9" :values="$game->description" maxlength="5000"
                                    hint="Plain text. Leave an empty line between paragraphs." />

        <div class="flex justify-end border-t border-zinc-100 pt-6">
            <button class="btn">Save texts</button>
        </div>
    </form>

    <section id="features" class="mt-12 scroll-mt-6">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold">Features</h2>
                <p class="mt-1 text-sm text-zinc-500">Shown as numbered cards in this order.</p>
            </div>
            <a href="{{ route('admin.features.create') }}" class="btn">Add feature</a>
        </div>

        @if ($game->features->isEmpty())
            <div class="card mt-4 text-center text-sm text-zinc-500">No features yet.</div>
        @else
            <ul class="card mt-4 divide-y divide-zinc-100 p-0">
                @foreach ($game->features as $feature)
                    @php($missing = $feature->missingTranslations('title'))
                    <li class="flex items-center gap-4 px-6 py-3">
                        <span class="w-5 text-sm text-zinc-400 tabular-nums">{{ $loop->iteration }}</span>

                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $feature->translate('title', Locales::fallback()) }}</p>
                            @if ($missing)
                                <p class="text-xs text-amber-700">No translation: {{ implode(', ', $missing) }}</p>
                            @endif
                        </div>

                        <x-admin.move-buttons route="admin.features.move" :model="$feature" :first="$loop->first" :last="$loop->last" />

                        <a href="{{ route('admin.features.edit', $feature) }}" class="text-sm font-medium text-zinc-700 hover:text-zinc-950">Edit</a>

                        <form method="POST" action="{{ route('admin.features.destroy', $feature) }}" data-confirm="Delete this feature?">
                            @csrf
                            @method('DELETE')
                            <button class="link-danger">Delete</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
