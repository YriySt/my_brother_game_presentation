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
        <header class="border-b border-zinc-200 bg-white">
            <div class="mx-auto flex h-14 max-w-5xl items-center gap-8 px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-baseline gap-2">
                    <span class="font-serif text-xl font-semibold">{{ config('app.name') }}</span>
                    <span class="text-[0.65rem] font-bold tracking-widest text-zinc-400 uppercase">admin</span>
                </a>

                <nav class="flex gap-1 text-sm font-medium">
                    @foreach (['admin.content.edit' => 'Texts', 'admin.media.edit' => 'Gallery & trailer'] as $route => $label)
                        @php($active = request()->routeIs(str_replace('.edit', '.*', $route)) || ($route === 'admin.content.edit' && request()->routeIs('admin.features.*')))
                        <a href="{{ route($route) }}"
                           @if ($active) aria-current="page" @endif
                           @class([
                               'rounded-md px-3 py-1.5 transition',
                               'bg-zinc-100 text-zinc-900' => $active,
                               'text-zinc-500 hover:text-zinc-900' => ! $active,
                           ])>{{ $label }}</a>
                    @endforeach
                </nav>

                <div class="ml-auto flex items-center gap-5 text-sm">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="text-zinc-500 hover:text-zinc-900">View site ↗</a>
                    <span class="hidden text-zinc-400 sm:inline">{{ auth()->user()->email }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="text-zinc-500 hover:text-zinc-900">Log out</button>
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
