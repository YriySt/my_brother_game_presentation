<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class StoreScreenshotsRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $limits = config('site.screenshots');

        return [
            'images' => ['required', 'array', 'max:'.$limits['max_files_per_upload']],
            'images.*' => [
                'required',
                // File::image() checks the real content type and rejects SVG (which can carry scripts).
                File::image()
                    ->types(['jpg', 'jpeg', 'png', 'webp'])
                    ->max($limits['max_kilobytes'])
                    ->dimensions(Rule::dimensions()->minWidth($limits['min_width'])->minHeight($limits['min_height'])),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'images' => 'screenshots',
            'images.*' => 'screenshot',
        ];
    }
}
