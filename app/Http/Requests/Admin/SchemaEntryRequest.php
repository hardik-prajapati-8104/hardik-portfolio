<?php

namespace App\Http\Requests\Admin;

use App\Models\SchemaEntry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SchemaEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // enforced by the controller middleware
    }

    private function text(string $key, bool $multiline = false): ?string
    {
        $v = $this->input($key);
        if (! is_string($v) || trim($v) === '') {
            return null;
        }

        return $multiline ? trim(preg_replace("/[ \t]+/u", ' ', str_replace("\r\n", "\n", $v))) : trim(preg_replace('/\s+/u', ' ', $v));
    }

    private function strings(string $key): array
    {
        $seen = [];
        foreach ((array) $this->input($key, []) as $t) {
            if (is_string($t) && trim($t) !== '' && ! isset($seen[mb_strtolower(trim($t))])) {
                $seen[mb_strtolower(trim($t))] = trim($t);
            }
        }

        return array_values($seen);
    }

    private function rows(string $key, array $keys, bool $multiline = false): array
    {
        $out = [];
        foreach ((array) $this->input($key, []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $clean = [];
            foreach ($keys as $k) {
                $v = $row[$k] ?? null;
                $clean[$k] = is_string($v) ? trim($multiline && $k !== 'name' && $k !== 'question' ? str_replace("\r\n", "\n", $v) : preg_replace('/\s+/u', ' ', $v)) : '';
            }
            if (array_filter($clean, fn ($v) => $v !== '')) {
                $out[] = $clean;
            }
        }

        return $out;
    }

    private function date(string $key): ?string
    {
        $v = $this->input($key);
        if (is_string($v) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', trim($v), $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return trim($v);
        }

        return null;
    }

    protected function prepareForValidation(): void
    {
        $path = $this->input('page_path');
        $path = is_string($path) && trim($path) !== '' ? '/'.trim(strtolower(preg_replace('/[?#].*$/', '', trim($path))), '/') : null;
        $custom = $this->input('custom_jsonld');

        $this->merge([
            'schema_name' => $this->text('schema_name'),
            'schema_type' => $this->text('schema_type'),
            'placement' => $this->text('placement') ?? 'page',
            'page_path' => $this->input('placement') === 'site' ? null : $path,
            'schema_description' => $this->text('schema_description', true),
            'schema_url' => $this->text('schema_url'),
            'schema_id' => $this->text('schema_id'),
            'author_name' => $this->text('author_name'),
            'publisher_name' => $this->text('publisher_name'),
            'image_url' => $this->text('image_url'),
            'date_published' => $this->date('date_published'),
            'date_modified' => $this->date('date_modified'),
            'same_as' => $this->strings('same_as'),
            'faq_items' => $this->rows('faq_items', ['question', 'answer'], true),
            'howto_steps' => $this->rows('howto_steps', ['name', 'text'], true),
            'breadcrumb_items' => $this->rows('breadcrumb_items', ['name', 'url']),
            'additional_properties' => $this->rows('additional_properties', ['key', 'value'], true),
            'custom_jsonld' => is_string($custom) && trim($custom) !== '' ? trim(str_replace("\r\n", "\n", $custom)) : null,
            'custom_only' => $this->boolean('custom_only'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    private function linkRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) {
            $v = (string) $value;
            $ok = (str_starts_with($v, '/') && ! str_starts_with($v, '//') && ! preg_match('/\s/', $v))
                || preg_match('#^https?://[^\s<>"\']+$#i', $v) === 1;
            if (! $ok) {
                $fail('The :attribute must be a site path like /about or a full http(s) URL.');
            }
        };
    }

    public function rules(): array
    {
        $link = $this->linkRule();
        $siteTypes = array_keys(array_filter(SchemaEntry::TYPES, fn ($t) => $t[1]));

        return [
            'schema_name' => ['required', 'string', 'max:150'],
            'schema_type' => ['required', Rule::in(array_keys(SchemaEntry::TYPES))],
            'placement' => ['required', Rule::in(['page', 'site'])],
            'page_path' => ['nullable', 'required_if:placement,page', 'string', 'max:191', 'regex:#^/[a-z0-9\-_./]*$#'],
            'schema_description' => ['nullable', 'string', 'max:2000'],
            'schema_url' => ['nullable', 'string', 'max:500', $link],
            'schema_id' => ['nullable', 'string', 'max:500', function ($a, $v, $fail) {
                if (! str_starts_with((string) $v, '#') && ! preg_match('#^(https?://[^\s<>"\']+|/[^\s/][^\s]*|/)$#i', (string) $v)) {
                    $fail('The schema ID must be a URL, a site path or a #fragment.');
                }
            }],
            'author_name' => ['nullable', 'string', 'max:150'],
            'publisher_name' => ['nullable', 'string', 'max:150'],
            'image_url' => ['nullable', 'string', 'max:500', $link],
            'date_published' => ['nullable', 'date_format:Y-m-d'],
            'date_modified' => ['nullable', 'date_format:Y-m-d'],
            'same_as' => ['array', 'max:25'],
            'same_as.*' => ['string', 'max:500', 'regex:#^https?://[^\s<>"\']+$#i'],
            'faq_items' => ['array', 'max:50'],
            'faq_items.*.question' => ['required', 'string', 'max:300'],
            'faq_items.*.answer' => ['required', 'string', 'max:3000'],
            'howto_steps' => ['array', 'max:50'],
            'howto_steps.*.name' => ['nullable', 'string', 'max:200'],
            'howto_steps.*.text' => ['required', 'string', 'max:2000'],
            'breadcrumb_items' => ['array', 'max:15'],
            'breadcrumb_items.*.name' => ['required', 'string', 'max:150'],
            'breadcrumb_items.*.url' => ['nullable', 'string', 'max:500', $link],
            'additional_properties' => ['array', 'max:40'],
            'additional_properties.*.key' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z][A-Za-z0-9]*$/', Rule::notIn(['context', 'type'])],
            'additional_properties.*.value' => ['required', 'string', 'max:3000', function ($a, $v, $fail) {
                $v = trim((string) $v);
                if (($v[0] ?? '') === '{' || ($v[0] ?? '') === '[') {
                    json_decode($v, true, 16);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $fail('A value starting with { or [ must be valid JSON.');
                    }
                }
            }],
            'custom_jsonld' => ['nullable', 'string', 'max:60000', function ($a, $v, $fail) {
                [, $err] = \App\Services\SchemaBuilder::parseCustom($v);
                if ($err) {
                    $fail($err);
                }
            }],
            'custom_only' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $type = $this->input('schema_type');
            if ($this->input('placement') === 'site' && isset(SchemaEntry::TYPES[$type]) && ! SchemaEntry::TYPES[$type][1]) {
                $v->errors()->add('placement', "$type describes one specific page, so it can't be applied site-wide. Choose a page.");
            }
            if ($this->input('custom_only') && blank($this->input('custom_jsonld'))) {
                $v->errors()->add('custom_jsonld', 'Paste your JSON-LD, or switch off "Use custom JSON-LD only".');
            }
        });
    }

    public function messages(): array
    {
        return [
            'page_path.required_if' => 'Choose the page this markup belongs to.',
            'faq_items.*.question.required' => 'Each FAQ needs a question.',
            'faq_items.*.answer.required' => 'Each FAQ needs an answer.',
            'howto_steps.*.text.required' => 'Each step needs instructions.',
            'breadcrumb_items.*.name.required' => 'Each breadcrumb needs a name.',
            'additional_properties.*.key.required' => 'Each additional property needs a name.',
            'additional_properties.*.key.regex' => 'Property names use letters and digits only (e.g. jobTitle).',
            'additional_properties.*.key.not_in' => 'That property name is reserved.',
            'additional_properties.*.value.required' => 'Each additional property needs a value.',
            'same_as.*.regex' => 'Each sameAs entry must be a full http(s) URL.',
        ];
    }

    public function attributes(): array
    {
        return [
            'schema_name' => 'schema name', 'schema_type' => 'schema type', 'page_path' => 'page', 'schema_description' => 'schema description',
            'schema_url' => 'schema URL', 'schema_id' => 'schema ID', 'author_name' => 'author name', 'publisher_name' => 'publisher name',
            'image_url' => 'image URL', 'date_published' => 'date published', 'date_modified' => 'date modified', 'custom_jsonld' => 'custom JSON-LD',
        ];
    }
}
