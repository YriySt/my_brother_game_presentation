@use('App\Support\Locales')
@props([
    'name',
    'label',
    'values' => [],
    'type' => 'text',
    'rows' => 4,
    'maxlength' => null,
    'required' => false,
    'hint' => null,
])

{{-- One input per site locale, submitted as name[locale]. --}}
<fieldset>
    <legend class="text-sm font-semibold text-zinc-900">{{ $label }}</legend>
    @if ($hint)
        <p class="mt-1 text-sm text-zinc-500">{{ $hint }}</p>
    @endif

    <div class="mt-3 grid gap-4 md:grid-cols-2">
        @foreach (Locales::all() as $code => $language)
            @php
                $key = "{$name}.{$code}";
                $id = "{$name}-{$code}";
                $isFallback = $code === Locales::fallback();
                $value = old($key, ($values ?? [])[$code] ?? '');
            @endphp

            <div>
                <label for="{{ $id }}" class="field-label flex items-center gap-2">
                    {{ $language }}
                    @if ($isFallback)
                        <span class="font-normal tracking-normal normal-case text-zinc-400">{{ $required ? 'required' : 'default' }}</span>
                    @endif
                </label>

                @if ($type === 'textarea')
                    <textarea id="{{ $id }}" name="{{ $name }}[{{ $code }}]" rows="{{ $rows }}" lang="{{ $code }}"
                              @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                              @required($required && $isFallback)
                              @class(['input mt-1.5', 'input-error' => $errors->has($key)])>{{ $value }}</textarea>
                @else
                    <input id="{{ $id }}" type="text" name="{{ $name }}[{{ $code }}]" value="{{ $value }}" lang="{{ $code }}"
                           @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                           @required($required && $isFallback)
                           @class(['input mt-1.5', 'input-error' => $errors->has($key)])>
                @endif

                @error($key)
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @endforeach
    </div>

    @error($name)
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</fieldset>
