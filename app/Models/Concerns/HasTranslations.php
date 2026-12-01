<?php

namespace App\Models\Concerns;

use App\Support\Locales;

/**
 * Translatable attributes are JSON columns cast to arrays: ['en' => '...', 'ru' => '...'].
 */
trait HasTranslations
{
    /**
     * Get the attribute in the given (or current) locale,
     * falling back to the fallback locale when the translation is empty.
     */
    public function translate(string $attribute, ?string $locale = null): string
    {
        $values = $this->getAttribute($attribute);

        if (! is_array($values)) {
            return '';
        }

        $locale ??= app()->getLocale();

        return $values[$locale] ?? $values[Locales::fallback()] ?? '';
    }

    /**
     * Locales that have no translation for the attribute yet (shown as hints in the admin panel).
     *
     * @return list<string>
     */
    public function missingTranslations(string $attribute): array
    {
        $values = $this->getAttribute($attribute) ?? [];

        return array_values(array_filter(
            Locales::codes(),
            fn (string $locale) => blank($values[$locale] ?? null),
        ));
    }
}
