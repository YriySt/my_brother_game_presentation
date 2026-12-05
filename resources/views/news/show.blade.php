@extends('layouts.site')

@section('title', $post->translate('title'))
@section('description', $post->summary(160))
@section('image', $post->coverUrl() ?? '')
@section('og_type', 'article')
@section('solid_header', true)

@section('content')
    <article class="pt-32 pb-24 md:pt-40 md:pb-36">
        <header class="mx-auto max-w-3xl px-5">
            <a href="{{ route('news.index') }}" class="text-sm font-semibold text-mist transition hover:text-bone">← {{ __('site.news.back') }}</a>
            <time datetime="{{ $post->published_at->toDateString() }}" class="mt-8 block text-xs font-semibold tracking-widest text-petal-300 uppercase">{{ $post->publishedDate() }}</time>
            <h1 class="mt-4 font-serif text-5xl leading-[0.95] font-semibold tracking-tight text-balance md:text-7xl">{{ $post->translate('title') }}</h1>
            @if ($excerpt = trim($post->translate('excerpt')))
                <p class="mt-6 text-xl leading-relaxed text-bone/80">{{ $excerpt }}</p>
            @endif
        </header>

        @if ($cover = $post->coverUrl())
            <div class="mx-auto mt-12 max-w-5xl px-5">
                <img src="{{ $cover }}" alt="" width="{{ $post->cover_width }}" height="{{ $post->cover_height }}" fetchpriority="high"
                     class="w-full rounded-3xl object-cover ring-1 ring-white/10">
            </div>
        @endif

        {{-- Markdown rendered with raw HTML escaped (see Post::bodyHtml). --}}
        <div class="prose-bloom mx-auto mt-12 max-w-3xl px-5">
            {{ $post->bodyHtml() }}
        </div>

        @if ($newer || $older)
            <nav aria-label="{{ __('site.news.heading') }}" class="mx-auto mt-20 grid max-w-3xl gap-4 px-5 sm:grid-cols-2">
                @foreach (['older' => $older, 'newer' => $newer] as $direction => $other)
                    @if ($other)
                        <a href="{{ route('news.show', $other) }}" @class([
                            'rounded-2xl p-6 ring-1 ring-white/10 transition hover:bg-night-800',
                            'sm:col-start-2 sm:text-right' => $direction === 'newer',
                        ])>
                            <span class="text-xs font-semibold tracking-widest text-mist uppercase">{{ $direction === 'older' ? '← ' : '' }}{{ __("site.news.{$direction}") }}{{ $direction === 'newer' ? ' →' : '' }}</span>
                            <span class="mt-2 block font-serif text-xl font-semibold">{{ $other->translate('title') }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>
        @endif
    </article>
@endsection
