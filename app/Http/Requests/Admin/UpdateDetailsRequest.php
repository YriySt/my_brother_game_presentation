<?php

namespace App\Http\Requests\Admin;

use App\Support\Locales;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDetailsRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...Locales::rules('genre', ['max:60'], required: false),
            ...Locales::rules('release_info', ['max:60'], required: false),
            'platforms' => ['nullable', 'array'],
            'platforms.*' => ['string', Rule::in(array_keys(config('site.platforms')))],
            ...Locales::rules('requirements_minimum', ['max:1500'], required: false),
            ...Locales::rules('requirements_recommended', ['max:1500'], required: false),
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            ...Locales::attributes('genre', 'genre'),
            ...Locales::attributes('release_info', 'release'),
            'platforms.*' => 'platform',
            ...Locales::attributes('requirements_minimum', 'minimum requirements'),
            ...Locales::attributes('requirements_recommended', 'recommended requirements'),
        ];
    }
}
