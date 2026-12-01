@use('App\Support\Locales')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="bg-night-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $tagline ? "{$title} — {$tagline}" : $title }}</title>
    @if ($tagline)
        <meta name="description" content="{{ $tagline }}">
    @endif
    <meta name="theme-color" content="#0b100e">

    <link rel="canonical" href="{{ route('landing') }}">
    @foreach (Locales::codes() as $code)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ route('landing', ['locale' => $code]) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ route('home') }}">

    {{-- Link previews in Discord, Telegram, X, etc. --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $title }}">
    <meta property="og:title" content="{{ $title }}">
    @if ($tagline)
        <meta property="og:description" content="{{ $tagline }}">
    @endif
    <meta property="og:url" content="{{ route('landing') }}">
    @if ($cover)
        <meta property="og:image" content="{{ $cover->url() }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-night-900 font-sans text-bone antialiased selection:bg-petal-400 selection:text-night-950">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-full focus:bg-bone focus:px-4 focus:py-2 focus:text-night-950">
        {{ __('site.skip_to_content') }}
    </a>

    <header data-header class="fixed inset-x-0 top-0 z-40 border-b border-transparent transition-colors duration-300 data-scrolled:border-white/5 data-scrolled:bg-night-950/80 data-scrolled:backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-6 px-5">
            <a href="#top" class="font-serif text-2xl font-semibold tracking-wide">{{ $title }}</a>

            @if ($sections)
                <nav aria-label="{{ __('site.main_navigation') }}" class="hidden gap-8 text-sm font-medium text-mist md:flex">
                    @foreach ($sections as $section)
                        <a href="#{{ $section }}" class="transition hover:text-bone">{{ __("site.nav.{$section}") }}</a>
                    @endforeach
                </nav>
            @endif

            @include('partials.language-switcher')
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="border-t border-white/5">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-5 py-10 text-sm text-mist sm:flex-row">
            <p>&copy; {{ now()->year }} {{ $title }}. {{ __('site.rights') }}</p>
            @include('partials.language-switcher')
        </div>
    </footer>
</body>
</html>
