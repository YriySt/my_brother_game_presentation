@use('App\Support\Locales')
{{-- Links to the same page in every language ($alternates comes from SiteComposer). --}}
<nav aria-label="{{ __('site.language') }}" class="flex items-center gap-1 text-xs font-bold tracking-widest uppercase">
    @foreach (Locales::all() as $code => $language)
        @php($active = $code === app()->getLocale())
        <a href="{{ $alternates[$code] ?? route('landing', ['locale' => $code]) }}"
           hreflang="{{ $code }}"
           lang="{{ $code }}"
           title="{{ $language }}"
           @if ($active) aria-current="page" @endif
           @class([
               'rounded-full px-2.5 py-1.5 transition',
               'bg-bone text-night-950' => $active,
               'text-mist hover:text-bone' => ! $active,
           ])>{{ $code }}</a>
    @endforeach
</nav>
