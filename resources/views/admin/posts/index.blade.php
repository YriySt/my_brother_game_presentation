@use('App\Support\Locales')
@extends('layouts.admin')

@section('title', 'News')

@section('content')
    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold">News</h1>
            <p class="mt-1 text-sm text-zinc-500">News and devlogs. The three newest published posts are also shown on the main page.</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn shrink-0">Write a post</a>
    </div>

    @if ($posts->isEmpty())
        <div class="card mt-6 text-center text-sm text-zinc-500">No posts yet.</div>
    @else
        <ul class="card mt-6 divide-y divide-zinc-100 p-0">
            @foreach ($posts as $post)
                @php
                    $status = $post->status();
                    $missing = $post->missingTranslations('title');
                @endphp
                <li class="flex items-center gap-4 px-6 py-3">
                    <div class="aspect-video w-20 shrink-0 overflow-hidden rounded-md bg-zinc-100">
                        @if ($cover = $post->coverUrl())
                            <img src="{{ $cover }}" alt="" loading="lazy" class="size-full object-cover">
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium">{{ $post->translate('title', Locales::fallback()) }}</p>
                        <p class="text-xs text-zinc-500">
                            <span @class([
                                'font-semibold',
                                'text-emerald-700' => $status === 'Published',
                                'text-sky-700' => $status === 'Scheduled',
                                'text-zinc-500' => $status === 'Draft',
                            ])>{{ $status }}</span>
                            @if ($post->published_at)
                                · {{ $post->published_at->format('d.m.Y H:i') }}
                            @endif
                            · /news/{{ $post->slug }}
                            @if ($missing)
                                · <span class="text-amber-700">No translation: {{ implode(', ', $missing) }}</span>
                            @endif
                        </p>
                    </div>

                    @if ($post->isPublished())
                        <a href="{{ route('news.show', ['locale' => Locales::fallback(), 'post' => $post]) }}" target="_blank" rel="noopener" class="hidden text-sm text-zinc-500 hover:text-zinc-900 sm:inline">View ↗</a>
                    @endif

                    <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-medium text-zinc-700 hover:text-zinc-950">Edit</a>

                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="Delete this post?">
                        @csrf
                        @method('DELETE')
                        <button class="link-danger">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>

        <div class="mt-6">{{ $posts->links() }}</div>
    @endif
@endsection
