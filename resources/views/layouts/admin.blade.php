<!DOCTYPE html>
<html lang="en" class="h-full bg-zinc-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · {{ config('app.name') }} admin</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans text-zinc-900 antialiased">
    @auth
        @php
            // Menu item => route patterns that keep it highlighted.
            $menu = [
                ['admin.content.edit', 'Texts', ['admin.content.*', 'admin.features.*']],
                ['admin.details.edit', 'Game info', ['admin.details.*']],
                ['admin.media.edit', 'Gallery & trailer', ['admin.media.*', 'admin.screenshots.*']],
                ['admin.posts.index', 'News', ['admin.posts.*']],
                ['admin.faqs.index', 'FAQ', ['admin.faqs.*']],
                ['admin.links.edit', 'Links', ['admin.links.*']],
            ];
        @endphp
        <header class="border-b border-zinc-200 bg-white">
            <div class="mx-auto flex max-w-5xl flex-wrap items-center gap-x-8 gap-y-2 px-5 py-3 lg:h-14 lg:flex-nowrap lg:py-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-baseline gap-2">
                    <span class="font-serif text-xl font-semibold">{{ config('app.name') }}</span>
                    <span class="text-[0.65rem] font-bold tracking-widest text-zinc-400 uppercase">admin</span>
                </a>

                <nav class="order-last -mx-3 flex w-full gap-1 overflow-x-auto text-sm font-medium lg:order-none lg:mx-0 lg:w-auto">
                    @foreach ($menu as [$route, $label, $patterns])
                        @php $active = request()->routeIs(...$patterns); @endphp
                        <a href="{{ route($route) }}"
                           @if ($active) aria-current="page" @endif
                           @class([
                               'shrink-0 rounded-md px-3 py-1.5 whitespace-nowrap transition',
                               'bg-zinc-100 text-zinc-900' => $active,
                               'text-zinc-500 hover:text-zinc-900' => ! $active,
                           ])>{{ $label }}</a>
                    @endforeach
                </nav>

                <div class="ml-auto flex items-center gap-5 text-sm">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="whitespace-nowrap text-zinc-500 hover:text-zinc-900">View site ↗</a>
                    <span class="hidden text-zinc-400 xl:inline">{{ auth()->user()->email }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="whitespace-nowrap text-zinc-500 hover:text-zinc-900">Log out</button>
                    </form>
                </div>
            </div>
        </header>
    @endauth

    <main class="mx-auto max-w-5xl px-5 py-10">
        @if (session('status'))
            <div role="status" class="mb-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 ring-1 ring-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
