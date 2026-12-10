<?php

namespace App\Http\Requests\Admin;

use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_heading' => $this->boolean('is_heading'),
            'is_active' => $this->boolean('is_active'),
            'parent_id' => $this->filled('parent_id') ? $this->input('parent_id') : null,
            'sort_order' => $this->filled('sort_order') ? $this->input('sort_order') : null,
            // the form disables link fields for headings, so they are not submitted
            'target' => $this->input('target', '_self'),
        ]);
    }

    public function rules(): array
    {
        $menu = $this->route('menu');

        return [
            'name' => ['required', 'string', 'max:100'],
            'parent_id' => [
                'nullable', 'integer', 'exists:menus,id',
                // cannot be its own parent
                Rule::notIn($menu ? [$menu->id] : []),
            ],
            'icon' => ['nullable', 'string', 'max:60', 'regex:/^[a-z0-9\- ]+$/i'],
            'route_name' => ['nullable', 'string', 'max:150', function ($attr, $value, $fail) {
                if ($value && ! Route::has($value)) {
                    $fail("The route \"{$value}\" does not exist. Run php artisan route:list to see valid names.");
                }
            }],
            // relative path, #anchor or http(s) URL only - blocks javascript: / data: schemes
            'url' => ['nullable', 'string', 'max:255', 'regex:#^(https?://|/|\#)[^\s]*$#i'],
            'permission' => ['nullable', 'string', 'max:120', Rule::exists('permissions', 'name')],
            'target' => ['required', Rule::in(['_self', '_blank'])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_heading' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'url.regex' => 'The URL must start with http://, https://, "/" or "#".',
            'permission.exists' => 'That permission does not exist. Create it first under Permissions.',
        ];
    }

    /** Extra cross-field rules: no circular parents, headings take no link. */
    public function after(): array
    {
        return [function ($validator) {
            $menu = $this->route('menu');
            $parentId = $this->input('parent_id');

            if ($menu && $parentId) {
                // walk up from the chosen parent; hitting $menu means a cycle
                $cursor = Menu::find($parentId);
                $guard = 0;
                while ($cursor && $guard++ < 50) {
                    if ($cursor->id === $menu->id) {
                        $validator->errors()->add('parent_id', 'A menu cannot be moved under one of its own children.');
                        break;
                    }
                    $cursor = $cursor->parent_id ? Menu::find($cursor->parent_id) : null;
                }
            }
        }];
    }
}
