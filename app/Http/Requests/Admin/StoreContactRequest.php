<?php

namespace App\Http\Requests\Admin;

use App\Models\Contact;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route middleware (can:contacts.create) guards this
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s().]{6,30}$/'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
            'status' => ['nullable', Rule::in(array_keys(Contact::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
