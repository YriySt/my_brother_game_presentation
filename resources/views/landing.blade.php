@extends('layouts.site')

@section('content')
    {{-- Hero: the first screenshot doubles as the background --}}
    <section id="top" class="relative isolate flex min-h-svh items-end overflow-hidden pt-32 pb-24 md:items-center">
        @if ($cover = $game->screenshots->first())
            <img src="{{ $cover->url() }}" alt="" width="{{ $cover->width }}" height="{{ $cover->height }}" fetchpriority="high"
                 class="absolute inset-0 -z-20 size-full object-cover opacity-55">
        @endif
        <div class="absolute inset-0 -z-10 bg-linear-to-t from-night-900 via-night-900/60 to-night-900/10"></div>
        <div class="bloom-glow pointer-events-none absolute -inset-20 -z-10" aria-hidden="true"></div>

        @php
            $genre = $game->translate('genre');
            $release = $game->translate('release_info');
            $platforms = $game->platformNames();
        @endphp
        <div class="mx-auto w-full max-w-6xl px-5">
            @if ($genre || $release)
                <p class="mb-6 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-bold tracking-[0.2em] text-petal-300 uppercase">
                    @if ($genre)<span>{{ $genre }}</span>@endif
                    @if ($genre && $release)<span class="size-1 rounded-full bg-petal-300/60" aria-hidden="true"></span>@endif
                    @if ($release)<span>{{ $release }}</span>@endif
                </p>
            @endif

            <h1 class="max-w-4xl font-serif text-7xl leading-[0.85] font-semibold tracking-tight text-balance sm:text-8xl lg:text-[10rem]">
                {{ $siteTitle }}
            </h1>

            @if ($siteTagline)
                <p class="mt-8 max-w-xl text-lg leading-relaxed text-pretty text-bone/85 md:text-xl">{{ $siteTagline }}</p>
            @endif

            @if ($storeUrl || $trailer)
                <div class="mt-10 flex flex-wrap gap-3">
                    @if ($storeUrl)
                        <a href="{{ $storeUrl }}" class="btn-bloom" target="_blank" rel="noopener">
                            {{ __('site.cta.store') }}
                            <svg viewBox="0 0 20 20" fill="currentColor" class="size-4" aria-hidden="true"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.64L10.2 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.2-3.96H3.74A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/></svg>
                        </a>
                    @endif

                    @if ($trailer)
                        <a href="#trailer" class="btn-ghost">
                            <svg viewBox="0 0 20 20" fill="currentColor" class="size-4" aria-hidden="true"><path d="M6.3 2.84A1.5 1.5 0 0 0 4 4.11v11.78a1.5 1.5 0 0 0 2.3 1.27l9.34-5.89a1.5 1.5 0 0 0 0-2.54L6.3 2.84Z"/></svg>
                            {{ __('site.cta.trailer') }}
                        </a>
                    @endif
                </div>
            @endif

            @if ($platforms)
                <div class="mt-12">
                    <p class="text-xs font-semibold tracking-widest text-mist uppercase">{{ __('site.available_on') }}</p>
                    <ul class="mt-3 flex flex-wrap gap-2">
                        @foreach ($platforms as $platform)
                            <li class="rounded-full bg-night-950/40 px-3.5 py-1.5 text-sm font-medium text-bone/90 ring-1 ring-white/15 backdrop-blur-sm">{{ $platform }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>

    @if ($paragraphs)
        <section id="about" class="py-24 md:py-36">
            <div class="mx-auto grid max-w-6xl gap-10 px-5 md:grid-cols-[1fr_1.5fr] md:gap-16">
                <h2 class="section-heading">{{ __('site.about_heading') }}</h2>

                <div class="space-y-6 text-lg leading-relaxed text-bone/80 md:text-xl md:leading-relaxed">
                    @foreach ($paragraphs as $paragraph)
                        <p @class(['first-letter:float-left first-letter:mt-1 first-letter:mr-3 first-letter:font-serif first-letter:text-7xl first-letter:leading-[0.8] first-letter:text-petal-400' => $loop->first])>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($game->features->isNotEmpty())
        <section id="features" class="border-t border-white/5 py-24 md:py-36">
            <div class="mx-auto max-w-6xl px-5">
                <h2 class="section-heading">{{ __('site.features_heading') }}</h2>

                <ol class="mt-14 grid gap-px overflow-hidden rounded-3xl bg-white/10 ring-1 ring-white/10 md:grid-cols-2">
                    @foreach ($game->features as $feature)
                        <li @class([
                            'bg-night-900 p-8 transition-colors hover:bg-night-800 md:p-12',
                            'md:col-span-2' => $loop->last && $loop->odd,
                        ])>
                            <span class="font-serif text-xl text-petal-400 italic" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-6 font-serif text-3xl font-semibold md:text-4xl">{{ $feature->translate('title') }}</h3>
                            @if ($body = $feature->translate('body'))
                                <p class="mt-4 max-w-md leading-relaxed text-mist">{{ $body }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if ($trailer)
        <section id="trailer" class="py-24 md:py-36">
            <div class="mx-auto max-w-5xl px-5">
                <h2 class="section-heading text-center">{{ __('site.trailer_heading') }}</h2>

                <div class="relative mt-14 aspect-video overflow-hidden rounded-3xl bg-night-800 shadow-[0_0_120px_-30px] shadow-petal-500/50 ring-1 ring-white/10">
                    <button type="button" data-trailer="{{ $trailer->embedUrl() }}" aria-label="{{ __('site.play_trailer') }}" class="group absolute inset-0 size-full cursor-pointer">
                        <img src="{{ $trailer->thumbnailUrl() }}" alt="" loading="lazy"
                             class="size-full object-cover opacity-80 transition duration-700 group-hover:scale-105 group-hover:opacity-100">
                        <span class="absolute inset-0 grid place-items-center">
                            <span class="grid size-20 place-items-center rounded-full bg-petal-400 text-night-950 shadow-[0_0_60px] shadow-petal-400/60 transition group-hover:scale-110 md:size-24">
                                <svg viewBox="0 0 24 24" fill="currentColor" class="ml-1 size-8" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14Z"/></svg>
                            </span>
                        </span>
                    </button>
                </div>

                <p class="mt-4 text-center text-sm">
                    <a href="{{ $trailer->watchUrl() }}" class="text-mist underline-offset-4 hover:text-bone hover:underline" target="_blank" rel="noopener">{{ __('site.watch_on_youtube') }}</a>
                </p>
            </div>
        </section>
    @endif

    @if ($game->screenshots->isNotEmpty())
        <section id="gallery" class="border-t border-white/5 py-24 md:py-36">
            <div class="mx-auto max-w-6xl px-5">
                <h2 class="section-heading">{{ __('site.gallery_heading') }}</h2>

                <ul class="mt-14 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($game->screenshots as $screenshot)
                        @php $featured = $loop->first && $loop->count >= 3; @endphp
                        <li @class(['sm:col-span-2 lg:row-span-2' => $featured])>
                            <a href="{{ $screenshot->url() }}" data-lightbox-item
                               class="group block h-full overflow-hidden rounded-2xl bg-night-800 ring-1 ring-white/10 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-petal-300">
                                <img src="{{ $screenshot->url() }}"
                                     alt="{{ $screenshot->translate('alt') ?: __('site.screenshot', ['number' => $loop->iteration]) }}"
                                     width="{{ $screenshot->width }}" height="{{ $screenshot->height }}"
                                     loading="lazy" decoding="async"
                                     @class([
                                         'aspect-video w-full object-cover transition duration-700 group-hover:scale-[1.03]',
                                         'lg:aspect-auto lg:h-full' => $featured,
                                     ])>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <dialog data-lightbox aria-label="{{ __('site.gallery_heading') }}"
                    class="m-0 h-dvh max-h-none w-screen max-w-none flex-col bg-night-950/95 p-0 text-bone backdrop:bg-night-950/80 open:flex">
                <div class="flex items-center justify-between px-5 py-4 text-sm text-mist">
                    <span data-lightbox-counter class="tabular-nums"></span>
                    <form method="dialog">
                        <button class="grid size-10 place-items-center rounded-full transition hover:bg-white/10 hover:text-bone" aria-label="{{ __('site.lightbox.close') }}">
                            <svg viewBox="0 0 20 20" fill="currentColor" class="size-5" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        </button>
                    </form>
                </div>
                <div data-lightbox-stage class="relative flex min-h-0 flex-1 items-center justify-center px-4 pb-6 md:px-20">
                    <img data-lightbox-image alt="" class="max-h-full max-w-full rounded-xl object-contain shadow-2xl">
                    <button type="button" data-lightbox-prev aria-label="{{ __('site.lightbox.previous') }}"
                            class="absolute left-2 grid size-12 place-items-center rounded-full bg-night-950/60 transition hover:bg-white/10 md:left-6">
                        <svg viewBox="0 0 20 20" fill="currentColor" class="size-6" aria-hidden="true"><path fill-rule="evenodd" d="M11.78 5.22a.75.75 0 0 1 0 1.06L8.06 10l3.72 3.72a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
                    </button>
                    <button type="button" data-lightbox-next aria-label="{{ __('site.lightbox.next') }}"
                            class="absolute right-2 grid size-12 place-items-center rounded-full bg-night-950/60 transition hover:bg-white/10 md:right-6">
                        <svg viewBox="0 0 20 20" fill="currentColor" class="size-6" aria-hidden="true"><path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                    </button>
                </div>
            </dialog>
        </section>
    @endif

    @if ($posts->isNotEmpty())
        <section id="news" class="border-t border-white/5 py-24 md:py-36">
            <div class="mx-auto max-w-6xl px-5">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <h2 class="section-heading">{{ __('site.news.latest') }}</h2>
                    <a href="{{ route('news.index') }}" class="btn-ghost">{{ __('site.news.all') }}</a>
                </div>

                <ul class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <li>@include('partials.post-card', ['post' => $post])</li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($game->hasRequirements())
        <section id="requirements" class="border-t border-white/5 py-24 md:py-36">
            <div class="mx-auto max-w-6xl px-5">
                <h2 class="section-heading">{{ __('site.requirements.heading') }}</h2>

                <div class="mt-14 grid gap-6 md:grid-cols-2">
                    @foreach (['minimum', 'recommended'] as $level)
                        @if ($rows = $game->requirements($level))
                            <div class="rounded-3xl bg-night-800/60 p-8 ring-1 ring-white/10 md:p-10">
                                <h3 class="font-serif text-3xl font-semibold">{{ __("site.requirements.{$level}") }}</h3>
                                <dl class="mt-6 divide-y divide-white/5 text-sm">
                                    @foreach ($rows as $row)
                                        <div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr] sm:gap-4">
                                            @if ($row['label'])
                                                <dt class="font-semibold text-mist">{{ $row['label'] }}</dt>
                                                <dd class="text-bone/90">{{ $row['value'] }}</dd>
                                            @else
                                                <dd class="text-bone/90 sm:col-span-2">{{ $row['value'] }}</dd>
                                            @endif
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($game->faqs->isNotEmpty())
        <section id="faq" class="border-t border-white/5 py-24 md:py-36">
            <div class="mx-auto grid max-w-6xl gap-10 px-5 md:grid-cols-[1fr_1.5fr] md:gap-16">
                <h2 class="section-heading">{{ __('site.faq_heading') }}</h2>

                <div class="divide-y divide-white/10 border-y border-white/10">
                    @foreach ($game->faqs as $faq)
                        <details class="group py-2" @if ($loop->first) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-4 text-left font-serif text-2xl font-semibold transition hover:text-petal-300 [&::-webkit-details-marker]:hidden">
                                {{ $faq->translate('question') }}
                                <span class="grid size-8 shrink-0 place-items-center rounded-full ring-1 ring-white/20 transition group-open:rotate-45" aria-hidden="true">
                                    <svg viewBox="0 0 20 20" fill="currentColor" class="size-4"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
                                </span>
                            </summary>
                            <div class="space-y-3 pb-6 leading-relaxed text-bone/75">
                                @foreach ($faq->answerParagraphs() as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @php
        $stores = $game->linksIn('stores');
        $community = $game->linksIn('community');
    @endphp
    @if ($stores || $community)
        <section id="community" class="relative isolate overflow-hidden border-t border-white/5 py-24 md:py-36">
            <div class="bloom-glow pointer-events-none absolute inset-0 -z-10 opacity-70" aria-hidden="true"></div>

            <div class="mx-auto max-w-3xl px-5 text-center">
                <h2 class="section-heading">{{ __('site.follow_heading') }}</h2>
                <p class="mx-auto mt-6 max-w-xl text-lg text-bone/80">{{ __('site.follow_text') }}</p>

                @if ($stores)
                    <div class="mt-10 flex flex-wrap justify-center gap-3">
                        @foreach ($stores as $store)
                            <a href="{{ $store['url'] }}" @class(['btn-bloom' => $loop->first, 'btn-ghost' => ! $loop->first]) target="_blank" rel="noopener">
                                {{ $loop->first ? __('site.cta.store_on', ['store' => $store['label']]) : $store['label'] }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @if ($community)
                    <ul class="mt-8 flex flex-wrap justify-center gap-2">
                        @foreach ($community as $link)
                            <li>
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener"
                                   class="inline-flex rounded-full bg-night-950/40 px-4 py-2 text-sm font-semibold text-bone/90 ring-1 ring-white/15 backdrop-blur-sm transition hover:bg-white/10 hover:text-bone">{{ $link['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    @endif
@endsection
