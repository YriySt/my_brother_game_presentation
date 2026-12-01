<?php

namespace App\Http\Requests\Admin;

use App\Support\Locales;
use Illuminate\Foundation\Http\FormRequest;

class FeatureRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...Locales::rules('title', ['max:80']),
            ...Locales::rules('body', ['max:400'], required: false),
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            ...Locales::attributes('title', 'title'),
            ...Locales::attributes('body', 'text'),
        ];
    }
}
