<?php

namespace App\Http\Requests\Admin;

use App\Support\Locales;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class PostRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $limits = config('site.screenshots');

        return [
            ...Locales::rules('title', ['max:150']),
            ...Locales::rules('excerpt', ['max:300'], required: false),
            ...Locales::rules('body', ['max:20000']),
            'slug' => [
                'nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('posts', 'slug')->ignore($this->route('post')),
            ],
            'publish' => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'cover' => [
                'nullable',
                File::image()
                    ->types(['jpg', 'jpeg', 'png', 'webp'])
                    ->max($limits['max_kilobytes'])
                    ->dimensions(Rule::dimensions()->minWidth($limits['min_width'])->minHeight($limits['min_height'])),
            ],
            'remove_cover' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'slug.regex' => 'The address may only contain lowercase latin letters, digits and single hyphens.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            ...Locales::attributes('title', 'title'),
            ...Locales::attributes('excerpt', 'short description'),
            ...Locales::attributes('body', 'text'),
            'slug' => 'address',
            'published_at' => 'publication date',
        ];
    }

    /**
     * Texts and the publication date. Unticked "Published" makes a draft;
     * ticked without a date publishes right now.
     *
     * @return array<string, mixed>
     */
    public function postAttributes(): array
    {
        $publishedAt = null;

        if ($this->boolean('publish')) {
            $date = $this->validated('published_at');
            $publishedAt = $date ? Carbon::parse($date) : now();
        }

        return [
            'title' => $this->validated('title'),
            'excerpt' => $this->validated('excerpt'),
            'body' => $this->validated('body'),
            'published_at' => $publishedAt,
        ];
    }
}
