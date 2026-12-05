<?php

namespace App\Http\Requests\Admin;

use App\Support\Locales;
use Illuminate\Foundation\Http\FormRequest;

class FaqRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...Locales::rules('question', ['max:200']),
            ...Locales::rules('answer', ['max:2000']),
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            ...Locales::attributes('question', 'question'),
            ...Locales::attributes('answer', 'answer'),
        ];
    }
}
