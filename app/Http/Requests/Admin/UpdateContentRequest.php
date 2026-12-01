<?php

namespace App\Http\Requests\Admin;

use App\Support\Locales;
use Illuminate\Foundation\Http\FormRequest;

class UpdateContentRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...Locales::rules('title', ['max:80']),
            ...Locales::rules('tagline', ['max:160'], required: false),
            ...Locales::rules('description', ['max:5000'], required: false),
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            ...Locales::attributes('title', 'title'),
            ...Locales::attributes('tagline', 'tagline'),
            ...Locales::attributes('description', 'description'),
        ];
    }
}
