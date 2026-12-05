@use('App\Support\Locales')
@extends('layouts.admin')

@section('title', 'FAQ')

@section('content')
    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold">FAQ</h1>
            <p class="mt-1 text-sm text-zinc-500">Questions and answers at the bottom of the page, in this order. The section is hidden while the list is empty.</p>
        </div>
        <a href="{{ route('admin.faqs.create') }}" class="btn shrink-0">Add question</a>
    </div>

    @if ($faqs->isEmpty())
        <div class="card mt-6 text-center text-sm text-zinc-500">No questions yet.</div>
    @else
        <ul class="card mt-6 divide-y divide-zinc-100 p-0">
            @foreach ($faqs as $faq)
                @php $missing = $faq->missingTranslations('question'); @endphp
                <li class="flex items-center gap-4 px-6 py-3">
                    <span class="w-5 text-sm text-zinc-400 tabular-nums">{{ $loop->iteration }}</span>

                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium">{{ $faq->translate('question', Locales::fallback()) }}</p>
                        @if ($missing)
                            <p class="text-xs text-amber-700">No translation: {{ implode(', ', $missing) }}</p>
                        @endif
                    </div>

                    <x-admin.move-buttons route="admin.faqs.move" :model="$faq" :first="$loop->first" :last="$loop->last" />

                    <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-sm font-medium text-zinc-700 hover:text-zinc-950">Edit</a>

                    <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" data-confirm="Delete this question?">
                        @csrf
                        @method('DELETE')
                        <button class="link-danger">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
