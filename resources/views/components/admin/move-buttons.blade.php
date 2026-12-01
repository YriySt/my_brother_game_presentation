@props(['route', 'model', 'first' => false, 'last' => false])

<div class="flex">
    <form method="POST" action="{{ route($route, [$model, 'up']) }}">
        @csrf
        <button class="btn-icon" title="Move up" aria-label="Move up" @disabled($first)>
            <svg viewBox="0 0 20 20" fill="currentColor" class="size-4" aria-hidden="true"><path fill-rule="evenodd" d="M10 17a.75.75 0 0 1-.75-.75V5.61L5.29 9.79a.75.75 0 1 1-1.08-1.04l5.25-5.5a.75.75 0 0 1 1.08 0l5.25 5.5a.75.75 0 1 1-1.08 1.04l-3.96-4.18v10.64A.75.75 0 0 1 10 17Z" clip-rule="evenodd"/></svg>
        </button>
    </form>
    <form method="POST" action="{{ route($route, [$model, 'down']) }}">
        @csrf
        <button class="btn-icon" title="Move down" aria-label="Move down" @disabled($last)>
            <svg viewBox="0 0 20 20" fill="currentColor" class="size-4" aria-hidden="true"><path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .75.75v10.64l3.96-4.18a.75.75 0 1 1 1.08 1.04l-5.25 5.5a.75.75 0 0 1-1.08 0l-5.25-5.5a.75.75 0 1 1 1.08-1.04l3.96 4.18V3.75A.75.75 0 0 1 10 3Z" clip-rule="evenodd"/></svg>
        </button>
    </form>
</div>
