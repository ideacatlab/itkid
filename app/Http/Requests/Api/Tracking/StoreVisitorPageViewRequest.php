<?php

namespace App\Http\Requests\Api\Tracking;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitorPageViewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $url = $this->input('url');

        $parsed = is_string($url) ? parse_url($url) : null;
        $path = $parsed['path'] ?? null;
        $query = isset($parsed['query']) ? ('?'.$parsed['query']) : '';
        $normalizedPath = $path ? ($path.$query) : null;

        $this->merge([
            'path' => $normalizedPath,
        ]);
    }

    public function rules(): array
    {
        return [
            'url' => ['required', 'string', 'max:4096'],
            'referrer' => ['nullable', 'string', 'max:4096'],
            'path' => ['nullable', 'string', 'max:2048'],
        ];
    }
}
