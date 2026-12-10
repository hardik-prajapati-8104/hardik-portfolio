<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // permissions are enforced by the controller middleware / policy
    }

    protected function prepareForValidation(): void
    {
        $nullable = fn (string $key) => ($v = trim((string) $this->input($key))) === '' ? null : $v;

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'short_description' => $nullable('short_description'),
            'analyst_view' => $nullable('analyst_view'),
            'meta_title' => $nullable('meta_title'),
            'meta_description' => $nullable('meta_description'),
            'keyword' => $nullable('keyword'),
            'ld_json' => $nullable('ld_json'),
            'description' => trim((string) $this->input('description')),
        ]);
    }

    public function rules(): array
    {
        return [
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'analyst_view' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'keyword' => ['nullable', 'string', 'max:1000'],
            'description' => ['required', 'string', 'max:500000', function (string $attribute, mixed $value, \Closure $fail) {
                // the editor sends "<p>&nbsp;</p>" for an empty box - treat text-less content as empty (images / embeds count as content)
                $text = trim(str_replace("\xc2\xa0", ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5)));
                if ($text === '' && ! preg_match('/<(img|oembed)\b/i', (string) $value)) {
                    $fail('The description field is required.');
                }
            }],
            'ld_json' => ['nullable', 'string', 'max:50000', function (string $attribute, mixed $value, \Closure $fail) {
                if ($value !== null && json_decode($value) === null && json_last_error() !== JSON_ERROR_NONE) {
                    $fail('The LD JSON content must be valid JSON ('.json_last_error_msg().').');
                }
            }],
        ];
    }

    public function attributes(): array
    {
        return [
            'is_active' => 'status',
            'ld_json' => 'LD JSON content',
            'meta_title' => 'meta title',
            'meta_description' => 'meta description',
            'analyst_view' => 'analyst view',
            'short_description' => 'short description',
        ];
    }
}
