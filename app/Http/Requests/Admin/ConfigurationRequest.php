<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConfigurationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // permissions are enforced by the controller middleware / policy
    }

    protected function prepareForValidation(): void
    {
        // "Site name" / "site-name" -> SITE_NAME
        $key = strtoupper(preg_replace('/[\s\-]+/', '_', trim((string) $this->input('key'))));

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'key' => $key,
        ]);
    }

    public function rules(): array
    {
        $configuration = $this->route('configuration');

        return [
            'name' => ['required', 'string', 'max:150'],
            'key' => [
                'required', 'string', 'max:150', 'regex:/^[A-Z0-9_.]+$/',
                Rule::unique('configurations', 'key')->ignore($configuration?->id),
            ],
            'value' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'key.regex' => 'The key may only contain letters, numbers, underscores and dots (e.g. CONTACT_EMAIL).',
            'key.unique' => 'This key already exists. Edit the existing configuration instead.',
        ];
    }
}
