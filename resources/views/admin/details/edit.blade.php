@extends('layouts.admin')

@section('title', 'Game info')

@section('content')
    <h1 class="text-2xl font-semibold">Game info</h1>
    <p class="mt-1 text-sm text-zinc-500">Shown above and below the title on the first screen, and in the “System requirements” section.</p>

    <form method="POST" action="{{ route('admin.details.update') }}" class="mt-6 space-y-8">
        @csrf
        @method('PUT')

        <div class="card space-y-8">
            <x-admin.translatable-field name="genre" label="Genre" :values="$game->genre" maxlength="60"
                                        hint="For example: Atmospheric adventure. Leave empty to hide." />

            <x-admin.translatable-field name="release_info" label="Release" :values="$game->release_info" maxlength="60"
                                        hint="Free text: “Coming 2027”, “Early Access”, “Out now”." />

            <fieldset>
                <legend class="text-sm font-semibold text-zinc-900">Platforms</legend>
                <p class="mt-1 text-sm text-zinc-500">Shown as badges under the title.</p>

                @php $checked = old('platforms', $game->platforms ?? []); @endphp
                <div class="mt-3 grid gap-2 sm:grid-cols-3">
                    @foreach ($platforms as $key => $name)
                        <label class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm ring-1 ring-zinc-200 has-checked:bg-zinc-50 has-checked:ring-zinc-900">
                            <input type="checkbox" name="platforms[]" value="{{ $key }}" class="size-4 rounded border-zinc-300" @checked(in_array($key, $checked, true))>
                            {{ $name }}
                        </label>
                    @endforeach
                </div>
                @error('platforms.*')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </fieldset>
        </div>

        <div class="card space-y-8">
            <div>
                <h2 class="text-lg font-semibold">System requirements</h2>
                <p class="mt-1 text-sm text-zinc-500">
                    One line per row, written as <code class="rounded bg-zinc-100 px-1">Label: value</code>, for example
                    <code class="rounded bg-zinc-100 px-1">Memory: 8 GB RAM</code>. The section is hidden while both fields are empty.
                </p>
            </div>

            <x-admin.translatable-field name="requirements_minimum" label="Minimum" type="textarea" rows="6" :values="$game->requirements_minimum" maxlength="1500" />

            <x-admin.translatable-field name="requirements_recommended" label="Recommended" type="textarea" rows="6" :values="$game->requirements_recommended" maxlength="1500" />
        </div>

        <div class="flex justify-end">
            <button class="btn">Save game info</button>
        </div>
    </form>
@endsection
