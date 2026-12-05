@extends('layouts.site')

@section('title', $posts->currentPage() > 1 ? __('site.news.heading').' · '.__('site.news.page', ['number' => $posts->currentPage()]) : __('site.news.heading'))
@section('solid_header', true)

@section('content')
    <section class="relative isolate overflow-hidden pt-36 pb-24 md:pt-44 md:pb-36">
        <div class="bloom-glow pointer-events-none absolute inset-x-0 -top-40 -z-10 h-96 opacity-60" aria-hidden="true"></div>

        <div class="mx-auto max-w-6xl px-5">
            <h1 class="font-serif text-6xl leading-none font-semibold tracking-tight md:text-8xl">{{ __('site.news.heading') }}</h1>

            @if ($posts->isEmpty())
                <p class="mt-10 text-lg text-mist">{{ __('site.news.empty') }}</p>
            @else
                <ul class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <li>@include('partials.post-card', ['post' => $post])</li>
                    @endforeach
                </ul>

                @if ($posts->hasPages())
                    <nav aria-label="{{ __('site.pagination.label') }}" class="mt-14 flex items-center justify-between gap-4 text-sm">
                        @if ($posts->onFirstPage())
                            <span></span>
                        @else
                            <a href="{{ $posts->previousPageUrl() }}" rel="prev" class="btn-ghost">← {{ __('site.pagination.previous') }}</a>
                        @endif

                        <span class="text-mist tabular-nums">{{ $posts->currentPage() }} / {{ $posts->lastPage() }}</span>

                        @if ($posts->hasMorePages())
                            <a href="{{ $posts->nextPageUrl() }}" rel="next" class="btn-ghost">{{ __('site.pagination.next') }} →</a>
                        @else
                            <span></span>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </section>
@endsection
