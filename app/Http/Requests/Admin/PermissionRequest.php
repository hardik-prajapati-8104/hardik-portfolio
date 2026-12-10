<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PermissionRequest extends FormRequest
{
    public const NAME_REGEX = '/^[a-z0-9]+(-[a-z0-9]+)*(\.[a-z0-9]+(-[a-z0-9]+)*)+$/';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $permission = $this->route('permission');

        return [
            // Either a single "module.action" name ...
            'name' => ['required_without:module', 'nullable', 'string', 'max:100', 'regex:'.self::NAME_REGEX,
                Rule::unique('permissions', 'name')->where('guard_name', 'web')->ignore($permission?->id)],
            // ... or the module generator (module + ticked actions) on the create form.
            'module' => ['nullable', 'string', 'max:60', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'],
            'actions' => ['required_with:module', 'nullable', 'array', 'min:1'],
            'actions.*' => ['string', Rule::in(['view', 'create', 'edit', 'delete', 'export'])],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Use lowercase "module.action" format, e.g. reports.view or contact-details.edit.',
            'module.regex' => 'Module must be lowercase letters, numbers and hyphens, e.g. reports or contact-details.',
        ];
    }
}
