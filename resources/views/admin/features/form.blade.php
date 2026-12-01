@extends('layouts.admin')

@section('title', $feature->exists ? 'Edit feature' : 'New feature')

@section('content')
    <a href="{{ route('admin.content.edit') }}#features" class="text-sm text-zinc-500 hover:text-zinc-900">← Back to texts</a>

    <h1 class="mt-2 text-2xl font-semibold">{{ $feature->exists ? 'Edit feature' : 'New feature' }}</h1>

    <form method="POST"
          action="{{ $feature->exists ? route('admin.features.update', $feature) : route('admin.features.store') }}"
          class="card mt-6 space-y-8">
        @csrf
        @if ($feature->exists)
            @method('PUT')
        @endif

        <x-admin.translatable-field name="title" label="Title" :values="$feature->title" maxlength="80" required />

        <x-admin.translatable-field name="body" label="Text" type="textarea" rows="4" :values="$feature->body" maxlength="400"
                                    hint="One or two sentences." />

        <div class="flex justify-end gap-3 border-t border-zinc-100 pt-6">
            <a href="{{ route('admin.content.edit') }}#features" class="btn-secondary">Cancel</a>
            <button class="btn">{{ $feature->exists ? 'Save feature' : 'Add feature' }}</button>
        </div>
    </form>
@endsection
