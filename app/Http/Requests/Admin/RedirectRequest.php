<?php

namespace App\Http\Requests\Admin;

use App\Models\SeoRedirect;
use App\Services\RedirectGuard;
use Illuminate\Foundation\Http\FormRequest;

/** Save + "check" requests for a redirect. All rules live in App\Services\RedirectGuard (shared with the CSV import). */
class RedirectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // enforced by the controller middleware
    }

    private function ignoreId(): ?int
    {
        $m = $this->route('seoRedirect');
        if ($m instanceof SeoRedirect) {
            return $m->id;
        }

        // the "check" button posts the id of the redirect being edited so it ignores itself
        return $this->routeIs('admin.redirects.check') && $this->filled('redirect_id') ? (int) $this->input('redirect_id') : null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(RedirectGuard::normalizeInput($this->all()));
    }

    public function rules(): array
    {
        return RedirectGuard::rules($this->ignoreId(), $this->all());
    }

    public function withValidator($validator): void
    {
        RedirectGuard::addChecks($validator, $this->ignoreId());
    }

    public function messages(): array
    {
        return RedirectGuard::messages();
    }

    public function attributes(): array
    {
        return [
            'redirect_name' => 'redirect name', 'source_url' => 'source URL', 'destination_url' => 'destination URL',
            'redirect_type' => 'redirect type', 'redirect_status' => 'redirect status', 'match_type' => 'match type',
            'expires_at' => 'expiry date', 'preserve_query' => 'preserve query parameters', 'case_sensitive' => 'case sensitivity',
        ];
    }
}
