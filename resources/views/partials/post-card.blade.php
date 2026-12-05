{{-- A news card: used on the landing page and on the news list. --}}
<article class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-night-800/60 ring-1 ring-white/10 transition hover:bg-night-800 hover:ring-white/20">
    <div class="aspect-video overflow-hidden bg-night-700">
        @if ($cover = $post->coverUrl())
            <img src="{{ $cover }}" alt="" width="{{ $post->cover_width }}" height="{{ $post->cover_height }}" loading="lazy" decoding="async"
                 class="size-full object-cover transition duration-700 group-hover:scale-[1.03]">
        @else
            <div class="bloom-glow size-full opacity-60" aria-hidden="true"></div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-6 md:p-8">
        <time datetime="{{ $post->published_at->toDateString() }}" class="text-xs font-semibold tracking-widest text-mist uppercase">{{ $post->publishedDate() }}</time>
        <h3 class="mt-3 font-serif text-2xl leading-tight font-semibold text-balance md:text-3xl">
            <a href="{{ route('news.show', $post) }}" class="after:absolute after:inset-0 focus-visible:outline-none">{{ $post->translate('title') }}</a>
        </h3>
        <p class="mt-3 line-clamp-3 leading-relaxed text-mist">{{ $post->summary() }}</p>
        <span class="mt-auto pt-6 text-sm font-bold text-petal-300 transition group-hover:text-petal-400" aria-hidden="true">{{ __('site.news.read_more') }} →</span>
    </div>
</article>
