@php
    $stores = $game->linksIn('stores');
    $community = $game->linksIn('community');
    $pressEmail = $game->pressEmail();
@endphp
<footer class="border-t border-white/5 bg-night-950">
    <div class="mx-auto grid max-w-6xl gap-10 px-5 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div class="lg:col-span-1">
            <a href="{{ route('landing') }}" class="font-serif text-3xl font-semibold">{{ $siteTitle }}</a>
            @if ($siteTagline)
                <p class="mt-3 max-w-xs text-sm leading-relaxed text-mist">{{ $siteTagline }}</p>
            @endif
        </div>

        @if ($navigation)
            <nav aria-label="{{ $siteTitle }}">
                <p class="footer-heading">{{ $siteTitle }}</p>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ($navigation as $key => $url)
                        <li><a href="{{ $url }}" class="text-bone/80 transition hover:text-bone">{{ __("site.nav.{$key}") }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif

        @if ($stores || $community)
            <div>
                <p class="footer-heading">{{ __('site.community') }}</p>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ([...$stores, ...$community] as $link)
                        <li><a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="text-bone/80 transition hover:text-bone">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($pressEmail)
            <div>
                <p class="footer-heading">{{ __('site.press') }}</p>
                <a href="mailto:{{ $pressEmail }}" class="mt-4 inline-block text-sm text-bone/80 transition hover:text-bone">{{ $pressEmail }}</a>
            </div>
        @endif
    </div>

    <div class="border-t border-white/5">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-5 py-6 text-sm text-mist sm:flex-row">
            <p>&copy; {{ now()->year }} {{ $siteTitle }}. {{ __('site.rights') }}</p>
            @include('partials.language-switcher')
        </div>
    </div>
</footer>
