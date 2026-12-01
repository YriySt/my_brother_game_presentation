<?php

namespace App\Support;

/**
 * The site's locales (config/site.php) and helpers for translatable form fields.
 */
final class Locales
{
    /** @return array<string, string> locale code => language name */
    public static function all(): array
    {
        return config('site.locales');
    }

    /** @return list<string> */
    public static function codes(): array
    {
        return array_keys(self::all());
    }

    public static function fallback(): string
    {
        return config('app.fallback_locale');
    }

    /**
     * Validation rules for a field submitted as field[locale].
     * The fallback locale is required (when the field is required), the rest are optional.
     *
     * @param  list<mixed>  $rules  rules applied to every translation
     * @return array<string, list<mixed>>
     */
    public static function rules(string $field, array $rules, bool $required = true): array
    {
        $result = [
            $field => [$required ? 'required' : 'nullable', 'array:'.implode(',', self::codes())],
        ];

        foreach (self::codes() as $code) {
            $result["{$field}.{$code}"] = [
                $required && $code === self::fallback() ? 'required' : 'nullable',
                'string',
                ...$rules,
            ];
        }

        return $result;
    }

    /**
     * Readable names for validation messages: "title.ru" => "Title (Русский)".
     *
     * @return array<string, string>
     */
    public static function attributes(string $field, string $label): array
    {
        $result = [];

        foreach (self::all() as $code => $language) {
            $result["{$field}.{$code}"] = "{$label} ({$language})";
        }

        return $result;
    }
}
