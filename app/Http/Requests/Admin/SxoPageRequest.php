<?php

namespace App\Http\Requests\Admin;

use App\Models\SxoPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SxoPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // enforced by the controller middleware
    }

    private function current(): ?SxoPage
    {
        $m = $this->route('sxoPage');

        return $m instanceof SxoPage ? $m : null;
    }

    private function text(string $key, bool $multiline = false): ?string
    {
        $v = $this->input($key);
        if (! is_string($v) || trim($v) === '') {
            return null;
        }

        return $multiline ? trim(preg_replace("/[ \t]+/u", ' ', str_replace("\r\n", "\n", $v))) : trim(preg_replace('/\s+/u', ' ', $v));
    }

    private function strings(string $key, bool $splitCommas = false): array
    {
        $seen = [];
        foreach ((array) $this->input($key, []) as $t) {
            if (! is_string($t)) {
                continue;
            }
            $t = trim(preg_replace('/\s+/u', ' ', $splitCommas ? str_replace(',', ' ', $t) : $t));
            if ($t !== '' && ! isset($seen[mb_strtolower($t)])) {
                $seen[mb_strtolower($t)] = $t;
            }
        }

        return array_values($seen);
    }

    private function rows(string $key, array $keys): array
    {
        $out = [];
        foreach ((array) $this->input($key, []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $clean = [];
            foreach ($keys as $k) {
                $clean[$k] = is_string($row[$k] ?? null) ? trim(preg_replace('/\s+/u', ' ', $row[$k])) : '';
            }
            if (array_filter($clean, fn ($v) => $v !== '')) {
                $out[] = $clean;
            }
        }

        return $out;
    }

    private function number(string $key): int|float|string|null
    {
        $v = $this->input($key);

        return is_string($v) && trim($v) !== '' ? trim($v) : null;
    }

    protected function prepareForValidation(): void
    {
        $path = strtolower(trim(preg_replace('/[?#].*$/', '', trim((string) $this->input('page_path')))));

        $this->merge([
            'page_name' => $this->text('page_name'),
            'page_path' => '/'.trim($path, '/'),
            'page_experience_score' => $this->number('page_experience_score'),
            'target_page_speed' => $this->number('target_page_speed'),
            'cwv_target' => $this->text('cwv_target'),
            'mobile_status' => $this->text('mobile_status'),
            'desktop_status' => $this->text('desktop_status'),
            'page_readability' => $this->text('page_readability'),
            'content_readability_score' => $this->number('content_readability_score'),
            'heading_structure' => $this->text('heading_structure'),
            'internal_links' => $this->rows('internal_links', ['anchor', 'target', 'note']),
            'related_links' => $this->rows('related_links', ['title', 'url']),
            'cta_text' => $this->text('cta_text'),
            'cta_destination' => $this->text('cta_destination'),
            'primary_goal' => $this->text('primary_goal'),
            'secondary_goal' => $this->text('secondary_goal'),
            'user_journey' => $this->text('user_journey', true),
            'image_alt_text' => $this->rows('image_alt_text', ['image', 'alt']),
            'accessibility_notes' => $this->text('accessibility_notes', true),
            'breadcrumb_navigation' => $this->boolean('breadcrumb_navigation'),
            'table_of_contents' => $this->boolean('table_of_contents'),
            'lazy_loading' => $this->boolean('lazy_loading'),
            'mobile_friendly_content' => $this->boolean('mobile_friendly_content'),
            'monitor_vitals' => $this->boolean('monitor_vitals'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /** A link target: an absolute http(s) URL or a site path starting with a single "/". */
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
        $status = Rule::in(array_keys(SxoPage::STATUSES));
        $goal = Rule::in(array_keys(SxoPage::GOALS));

        return [
            'page_name' => ['required', 'string', 'max:120'],
            'page_path' => ['required', 'string', 'max:191', 'regex:#^/[a-z0-9\-_./]*$#', Rule::unique('sxo_pages', 'page_path')->ignore($this->current()?->id)],
            'page_experience_score' => ['nullable', 'integer', 'between:0,100'],
            'target_page_speed' => ['nullable', 'numeric', 'between:0.1,30'],
            'cwv_target' => ['nullable', Rule::in(array_keys(SxoPage::CWV_TARGETS))],
            'mobile_status' => ['nullable', $status],
            'desktop_status' => ['nullable', $status],
            'page_readability' => ['nullable', Rule::in(array_keys(SxoPage::READABILITY))],
            'content_readability_score' => ['nullable', 'integer', 'between:0,100'],
            'heading_structure' => ['nullable', Rule::in(array_keys(SxoPage::HEADINGS))],
            'internal_links' => ['array', 'max:50'],
            'internal_links.*.anchor' => ['required', 'string', 'max:255'],
            'internal_links.*.target' => ['required', 'string', 'max:500', $link],
            'internal_links.*.note' => ['nullable', 'string', 'max:255'],
            'related_links' => ['array', 'max:30'],
            'related_links.*.title' => ['required', 'string', 'max:255'],
            'related_links.*.url' => ['required', 'string', 'max:500', $link],
            'cta_text' => ['nullable', 'string', 'max:120'],
            'cta_destination' => ['nullable', 'string', 'max:500', $link],
            'primary_goal' => ['nullable', $goal],
            'secondary_goal' => ['nullable', $goal, 'different:primary_goal'],
            'user_journey' => ['nullable', 'string', 'max:3000'],
            'image_alt_text' => ['array', 'max:60'],
            'image_alt_text.*.image' => ['required', 'string', 'max:255'],
            'image_alt_text.*.alt' => ['required', 'string', 'max:255'],
            'accessibility_notes' => ['nullable', 'string', 'max:3000'],
            'breadcrumb_navigation' => ['boolean'], 'table_of_contents' => ['boolean'], 'lazy_loading' => ['boolean'],
            'mobile_friendly_content' => ['boolean'], 'monitor_vitals' => ['boolean'], 'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'internal_links.*.anchor.required' => 'Each internal link needs anchor text.',
            'internal_links.*.target.required' => 'Each internal link needs a target page.',
            'related_links.*.title.required' => 'Each related link needs a title.',
            'related_links.*.url.required' => 'Each related link needs a URL.',
            'image_alt_text.*.image.required' => 'Each alt text entry needs an image name or URL.',
            'image_alt_text.*.alt.required' => 'Each alt text entry needs the alt text.',
            'secondary_goal.different' => 'The secondary goal must differ from the primary goal.',
        ];
    }

    public function attributes(): array
    {
        return [
            'page_name' => 'page name', 'page_path' => 'page path', 'page_experience_score' => 'page experience score',
            'target_page_speed' => 'target page speed', 'content_readability_score' => 'content readability score',
            'cta_text' => 'CTA text', 'cta_destination' => 'CTA destination', 'primary_goal' => 'primary conversion goal',
            'secondary_goal' => 'secondary conversion goal', 'user_journey' => 'user journey description',
            'internal_links.*.target' => 'internal link target', 'related_links.*.url' => 'related link URL',
        ];
    }
}
