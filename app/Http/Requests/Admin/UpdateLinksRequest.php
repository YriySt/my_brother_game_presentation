<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLinksRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $keys = $this->linkKeys();

        $rules = [
            'links' => ['nullable', 'array:'.implode(',', [...$keys, 'press_email'])],
            'links.press_email' => ['nullable', 'string', 'email', 'max:255'],
        ];

        foreach ($keys as $key) {
            // Only http(s): "javascript:" and other schemes never reach the page.
            $rules["links.{$key}"] = ['nullable', 'string', 'max:255', 'url:http,https'];
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        $labels = [...config('site.links.stores'), ...config('site.links.community')];
        $attributes = ['links.press_email' => 'press email'];

        foreach ($labels as $key => $label) {
            $attributes["links.{$key}"] = "{$label} link";
        }

        return $attributes;
    }

    /** @return list<string> */
    private function linkKeys(): array
    {
        return [...array_keys(config('site.links.stores')), ...array_keys(config('site.links.community'))];
    }
}
