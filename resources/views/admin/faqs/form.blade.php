@extends('layouts.admin')

@section('title', $faq->exists ? 'Edit question' : 'New question')

@section('content')
    <a href="{{ route('admin.faqs.index') }}" class="text-sm text-zinc-500 hover:text-zinc-900">← Back to FAQ</a>

    <h1 class="mt-2 text-2xl font-semibold">{{ $faq->exists ? 'Edit question' : 'New question' }}</h1>

    <form method="POST"
          action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}"
          class="card mt-6 space-y-8">
        @csrf
        @if ($faq->exists)
            @method('PUT')
        @endif

        <x-admin.translatable-field name="question" label="Question" :values="$faq->question" maxlength="200" required />

        <x-admin.translatable-field name="answer" label="Answer" type="textarea" rows="5" :values="$faq->answer" maxlength="2000" required
                                    hint="Plain text. Leave an empty line between paragraphs." />

        <div class="flex justify-end gap-3 border-t border-zinc-100 pt-6">
            <a href="{{ route('admin.faqs.index') }}" class="btn-secondary">Cancel</a>
            <button class="btn">{{ $faq->exists ? 'Save question' : 'Add question' }}</button>
        </div>
    </form>
@endsection
