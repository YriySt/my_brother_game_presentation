@php
    // @section('title', $value) stores the value escaped; decode it once, {{ }} escapes it again on output.
    $section = fn (string $name) => trim(html_entity_decode($__env->yieldContent($name), ENT_QUOTES | ENT_HTML5));
    $pageTitle = $section('title');
    $pageTitle = $pageTitle !== '' ? "{$pageTitle} — {$siteTitle}" : ($siteTagline ? "{$siteTitle} — {$siteTagline}" : $siteTitle);
    $pageDescription = $section('description') ?: $siteTagline;
    $pageImage = $section('image') ?: $siteCover;
    $headerLinks = array_diff_key($navigation, ['requirements' => true]);
    $solidHeader = $__env->hasSection('solid_header');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="bg-night-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    @if ($pageDescription)
        <meta name="description" content="{{ $pageDescription }}">
    @endif
    <meta name="theme-color" content="#0b100e">

    <link rel="canonical" href="{{ $canonical }}">
    @foreach ($alternates as $code => $url)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ $url }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ route('home') }}">

    {{-- Link previews in Discord, Telegram, X, etc. --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteTitle }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    @if ($pageDescription)
        <meta property="og:description" content="{{ $pageDescription }}">
    @endif
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="{{ app()->getLocale() }}">
    @if ($pageImage)
        <meta property="og:image" content="{{ $pageImage }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-svh flex-col bg-night-900 font-sans text-bone antialiased selection:bg-petal-400 selection:text-night-950">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-full focus:bg-bone focus:px-4 focus:py-2 focus:text-night-950">
        {{ __('site.skip_to_content') }}
    </a>

    <header data-header @class([
        'fixed inset-x-0 top-0 z-40 border-b transition-colors duration-300',
        'border-transparent data-scrolled:border-white/5 data-scrolled:bg-night-950/80 data-scrolled:backdrop-blur-md data-menu-open:bg-night-950/95' => ! $solidHeader,
        'border-white/5 bg-night-950/80 backdrop-blur-md' => $solidHeader,
    ])>
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-6 px-5">
            <a href="{{ route('landing') }}" class="font-serif text-2xl font-semibold tracking-wide">{{ $siteTitle }}</a>

            @if ($headerLinks)
                <nav aria-label="{{ __('site.main_navigation') }}" class="hidden gap-7 text-sm font-medium text-mist lg:flex">
                    @foreach ($headerLinks as $key => $url)
                        <a href="{{ $url }}" @class(['transition hover:text-bone', 'text-bone' => $key === 'news' && request()->routeIs('news.*')])>{{ __("site.nav.{$key}") }}</a>
                    @endforeach
                </nav>
            @endif

            <div class="flex items-center gap-3">
                <div class="hidden sm:block">@include('partials.language-switcher')</div>

                @if ($storeUrl)
                    <a href="{{ $storeUrl }}" target="_blank" rel="noopener" class="btn-bloom hidden px-4 py-2 md:inline-flex">{{ __('site.cta.store') }}</a>
                @endif

                @if ($navigation)
                    <button type="button" data-menu-toggle aria-controls="mobile-menu" aria-expanded="false"
                            aria-label="{{ __('site.menu.open') }}" data-label-open="{{ __('site.menu.open') }}" data-label-close="{{ __('site.menu.close') }}"
                            class="group grid size-10 place-items-center rounded-full text-bone transition hover:bg-white/10 lg:hidden">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" class="size-6 group-aria-expanded:hidden" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" class="hidden size-6 group-aria-expanded:block" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                @endif
            </div>
        </div>

        @if ($navigation)
            <div id="mobile-menu" data-menu hidden class="border-t border-white/5 bg-night-950/95 backdrop-blur-md lg:hidden">
                <nav aria-label="{{ __('site.main_navigation') }}" class="mx-auto flex max-w-6xl flex-col px-5 py-4">
                    @foreach ($navigation as $key => $url)
                        <a href="{{ $url }}" class="border-b border-white/5 py-3 font-serif text-2xl transition last:border-0 hover:text-petal-300">{{ __("site.nav.{$key}") }}</a>
                    @endforeach
                </nav>
                <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-5 pb-6">
                    @include('partials.language-switcher')
                    @if ($storeUrl)
                        <a href="{{ $storeUrl }}" target="_blank" rel="noopener" class="btn-bloom">{{ __('site.cta.store') }}</a>
                    @endif
                </div>
            </div>
        @endif
    </header>

    <main id="main" class="flex-1">
        @yield('content')
    </main>

    @include('partials.site-footer')
</body>
</html>
