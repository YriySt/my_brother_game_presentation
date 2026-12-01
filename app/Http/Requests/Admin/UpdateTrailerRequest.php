<?php

namespace App\Http\Requests\Admin;

use App\Rules\YouTubeUrl;
use App\Support\YouTube;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTrailerRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            // An empty field removes the trailer.
            'trailer_url' => ['nullable', 'string', 'max:255', new YouTubeUrl],
        ];
    }

    public function attributes(): array
    {
        return ['trailer_url' => 'trailer link'];
    }

    public function videoId(): ?string
    {
        $url = $this->validated('trailer_url');

        return $url === null ? null : YouTube::idFromUrl($url);
    }
}
