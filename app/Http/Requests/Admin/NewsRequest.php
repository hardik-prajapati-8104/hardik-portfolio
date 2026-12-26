<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // permissions are enforced by the controller middleware / policy
    }

    /** The JSON-LD box accepts the full <script type="application/ld+json"> … </script> block or plain JSON. */
    private function ldJson(): ?string
    {
        $v = trim((string) $this->input('ld_json'));
        $v = trim(preg_replace('#^\s*<script\b[^>]*>|</script>\s*$#i', '', $v) ?? '');

        return $v === '' ? null : $v;
    }

    protected function prepareForValidation(): void
    {
        $nullable = fn (string $key) => ($v = trim((string) $this->input($key))) === '' ? null : $v;

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'image_alt' => $nullable('image_alt'),
            'short_description' => $nullable('short_description'),
            'start_date' => $nullable('start_date'),
            'end_date' => $nullable('end_date'),
            'company_name' => $nullable('company_name'),
            'analyst_view' => $nullable('analyst_view'),
            'meta_title' => $nullable('meta_title'),
            'meta_description' => $nullable('meta_description'),
            'keyword' => $nullable('keyword'),
            'ld_json' => $this->ldJson(),
            'description' => trim((string) $this->input('description')),
        ]);
    }

    public function rules(): array
    {
        return [
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'name' => ['required', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', function (string $attribute, mixed $value, \Closure $fail) {
                $start = $this->input('start_date');
                if ($value && $start && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $start) && $value < $start) {
                    $fail('The end date must be on or after the start date.');
                }
            }],
            'company_name' => ['nullable', 'string', 'max:255'],
            'analyst_view' => ['nullable', 'string', 'max:255'],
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
                if ($value === null) {
                    return;
                }
                $decoded = json_decode($value, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $fail('The LD JSON content must be valid JSON ('.json_last_error_msg().').');
                } elseif (! is_array($decoded)) {
                    $fail('The LD JSON content must be a JSON object, like { "@context": "https://schema.org", … }.');
                }
            }],
        ];
    }

    public function attributes(): array
    {
        return [
            'is_active' => 'status', 'ld_json' => 'LD JSON content', 'meta_title' => 'meta title', 'meta_description' => 'meta description',
            'analyst_view' => 'analyst view', 'short_description' => 'short description', 'image_alt' => 'image ALT text',
            'start_date' => 'start date', 'end_date' => 'end date', 'company_name' => 'relevant company name',
        ];
    }
}
