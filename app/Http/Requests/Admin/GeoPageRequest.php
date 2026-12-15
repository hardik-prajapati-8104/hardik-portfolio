<?php

namespace App\Http\Requests\Admin;

use App\Models\GeoPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GeoPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // enforced by the controller middleware
    }

    private function current(): ?GeoPage
    {
        $m = $this->route('geoPage');

        return $m instanceof GeoPage ? $m : null;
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

    protected function prepareForValidation(): void
    {
        $path = strtolower(trim(preg_replace('/[?#].*$/', '', trim((string) $this->input('page_path')))));

        $this->merge([
            'page_name' => $this->text('page_name'),
            'page_path' => '/'.trim($path, '/'),
            'primary_topic' => $this->text('primary_topic'),
            'entity_name' => $this->text('entity_name'),
            'entity_type' => $this->text('entity_type'),
            'brand_identity' => $this->text('brand_identity'),
            'topic_authority' => $this->text('topic_authority'),
            'content_summary' => $this->text('content_summary'),
            'ai_overview_summary' => $this->text('ai_overview_summary'),
            'key_facts' => $this->strings('key_facts'),
            'unique_insights' => $this->strings('unique_insights'),
            'supporting_evidence' => $this->rows('supporting_evidence', ['text', 'url']),
            'statistics' => $this->rows('statistics', ['label', 'value', 'source']),
            'trusted_sources' => $this->rows('trusted_sources', ['name', 'url']),
            'reference_urls' => $this->strings('reference_urls'),
            'related_entities' => $this->strings('related_entities', true),
            'contextual_keywords' => $this->strings('contextual_keywords', true),
            'semantic_topics' => $this->strings('semantic_topics', true),
            'expert_author' => $this->text('expert_author', true),
            'citation_statements' => $this->strings('citation_statements'),
            'content_freshness_date' => $this->text('content_freshness_date'),
            'last_verified_date' => $this->text('last_verified_date'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $url = ['nullable', 'string', 'max:500', 'url:http,https'];

        return [
            'page_name' => ['required', 'string', 'max:120'],
            'page_path' => ['required', 'string', 'max:191', 'regex:#^/[a-z0-9\-_./]*$#', Rule::unique('geo_pages', 'page_path')->ignore($this->current()?->id)],
            'primary_topic' => ['nullable', 'string', 'max:255'],
            'entity_name' => ['nullable', 'string', 'max:255'],
            'entity_type' => ['nullable', Rule::in(array_keys(GeoPage::ENTITY_TYPES))],
            'brand_identity' => ['nullable', 'string', 'max:255'],
            'topic_authority' => ['nullable', Rule::in(array_keys(GeoPage::AUTHORITY))],
            'content_summary' => ['nullable', 'string', 'max:2000'],
            'ai_overview_summary' => ['nullable', 'string', 'max:1000'],
            'key_facts' => ['array', 'max:30'], 'key_facts.*' => ['string', 'max:500'],
            'unique_insights' => ['array', 'max:30'], 'unique_insights.*' => ['string', 'max:1000'],
            'supporting_evidence' => ['array', 'max:30'],
            'supporting_evidence.*.text' => ['required', 'string', 'max:1000'],
            'supporting_evidence.*.url' => $url,
            'statistics' => ['array', 'max:40'],
            'statistics.*.label' => ['required', 'string', 'max:255'],
            'statistics.*.value' => ['required', 'string', 'max:120'],
            'statistics.*.source' => $url,
            'trusted_sources' => ['array', 'max:30'],
            'trusted_sources.*.name' => ['required', 'string', 'max:255'],
            'trusted_sources.*.url' => ['required', 'string', 'max:500', 'url:http,https'],
            'reference_urls' => ['array', 'max:50'], 'reference_urls.*' => ['string', 'max:500', 'url:http,https'],
            'related_entities' => ['array', 'max:50'], 'related_entities.*' => ['string', 'max:120'],
            'contextual_keywords' => ['array', 'max:50'], 'contextual_keywords.*' => ['string', 'max:120'],
            'semantic_topics' => ['array', 'max:50'], 'semantic_topics.*' => ['string', 'max:120'],
            'expert_author' => ['nullable', 'string', 'max:2000'],
            'citation_statements' => ['array', 'max:30'], 'citation_statements.*' => ['string', 'max:500'],
            'content_freshness_date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'last_verified_date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'supporting_evidence.*.text.required' => 'Each evidence entry needs a description.',
            'statistics.*.label.required' => 'Each statistic needs a label.',
            'statistics.*.value.required' => 'Each statistic needs a value.',
            'trusted_sources.*.name.required' => 'Each trusted source needs a name.',
            'trusted_sources.*.url.required' => 'Each trusted source needs a URL.',
            'reference_urls.*.url' => 'Each reference must be a full URL starting with http:// or https://.',
            '*.*.source.url' => 'The source must be a full URL starting with http:// or https://.',
        ];
    }

    public function attributes(): array
    {
        return [
            'page_name' => 'page name', 'page_path' => 'page path', 'primary_topic' => 'primary topic', 'entity_name' => 'entity name',
            'entity_type' => 'entity type', 'brand_identity' => 'brand / personal identity', 'topic_authority' => 'topic authority',
            'content_summary' => 'content summary', 'ai_overview_summary' => 'AI overview summary', 'expert_author' => 'expert author information',
            'content_freshness_date' => 'content freshness date', 'last_verified_date' => 'last verified date',
            'reference_urls.*' => 'reference URL', 'key_facts.*' => 'key fact', 'unique_insights.*' => 'unique insight',
            'citation_statements.*' => 'citation-worthy statement',
        ];
    }
}
