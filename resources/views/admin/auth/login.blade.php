@extends('layouts.admin')

@section('title', 'Sign in')

@section('content')
    <div class="mx-auto mt-12 max-w-sm">
        <p class="text-center font-serif text-4xl font-semibold">{{ config('app.name') }}</p>
        <p class="mt-1 text-center text-sm text-zinc-500">Admin panel</p>

        <form method="POST" action="{{ route('admin.login') }}" class="card mt-8 space-y-5">
            @csrf

            <div>
                <label for="email" class="field-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       @class(['input mt-1.5', 'input-error' => $errors->has('email')])>
                @error('email')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="field-label">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="input mt-1.5">
            </div>

            <label class="flex items-center gap-2 text-sm text-zinc-600">
                <input type="checkbox" name="remember" value="1" class="size-4 rounded border-zinc-300">
                Remember me
            </label>

            <button class="btn w-full">Sign in</button>
        </form>
    </div>
@endsection
