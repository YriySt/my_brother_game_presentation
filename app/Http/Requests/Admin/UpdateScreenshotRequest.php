<?php

namespace App\Http\Requests\Admin;

use App\Support\Locales;
use Illuminate\Foundation\Http\FormRequest;

class UpdateScreenshotRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return Locales::rules('alt', ['max:200'], required: false);
    }

    public function attributes(): array
    {
        return Locales::attributes('alt', 'alt text');
    }
}
