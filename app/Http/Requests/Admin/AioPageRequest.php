<?php

namespace App\Http\Requests\Admin;

use App\Models\AioPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AioPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // enforced by the controller middleware
    }

    private function current(): ?AioPage
    {
        $m = $this->route('aioPage');

        return $m instanceof AioPage ? $m : null;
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
            'ai_content_title' => $this->text('ai_content_title'),
            'ai_content_summary' => $this->text('ai_content_summary'),
            'ai_overview_description' => $this->text('ai_overview_description'),
            'primary_ai_topic' => $this->text('primary_ai_topic'),
            'ai_context_keywords' => $this->strings('ai_context_keywords', true),
            'entity_description' => $this->text('entity_description'),
            'entity_relationships' => $this->rows('entity_relationships', ['entity', 'relation', 'related']),
            'knowledge_graph_entities' => $this->rows('knowledge_graph_entities', ['name', 'type', 'url']),
            'content_classification' => $this->text('content_classification'),
            'content_category' => $this->text('content_category'),
            'ai_friendly_intro' => $this->text('ai_friendly_intro', true),
            'key_takeaways' => $this->strings('key_takeaways'),
            'important_facts' => $this->strings('important_facts'),
            'ai_content_instructions' => $this->text('ai_content_instructions', true),
            'source_attribution' => $this->rows('source_attribution', ['name', 'url', 'note']),
            'content_update_frequency' => $this->text('content_update_frequency'),
            'machine_readable_summary' => $this->text('machine_readable_summary', true),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $url = ['nullable', 'string', 'max:500', 'url:http,https'];

        return [
            'page_name' => ['required', 'string', 'max:120'],
            'page_path' => ['required', 'string', 'max:191', 'regex:#^/[a-z0-9\-_./]*$#', Rule::unique('aio_pages', 'page_path')->ignore($this->current()?->id)],
            'ai_content_title' => ['nullable', 'string', 'max:255'],
            'ai_content_summary' => ['nullable', 'string', 'max:2000'],
            'ai_overview_description' => ['nullable', 'string', 'max:2000'],
            'primary_ai_topic' => ['nullable', 'string', 'max:255'],
            'ai_context_keywords' => ['array', 'max:50'], 'ai_context_keywords.*' => ['string', 'max:120'],
            'entity_description' => ['nullable', 'string', 'max:2000'],
            'entity_relationships' => ['array', 'max:40'],
            'entity_relationships.*.entity' => ['required', 'string', 'max:255'],
            'entity_relationships.*.relation' => ['required', 'string', 'max:120'],
            'entity_relationships.*.related' => ['required', 'string', 'max:255'],
            'knowledge_graph_entities' => ['array', 'max:40'],
            'knowledge_graph_entities.*.name' => ['required', 'string', 'max:255'],
            'knowledge_graph_entities.*.type' => ['nullable', Rule::in(array_keys(AioPage::ENTITY_TYPES))],
            'knowledge_graph_entities.*.url' => $url,
            'content_classification' => ['nullable', Rule::in(array_keys(AioPage::CLASSIFICATIONS))],
            'content_category' => ['nullable', Rule::in(array_keys(AioPage::CATEGORIES))],
            'ai_friendly_intro' => ['nullable', 'string', 'max:3000'],
            'key_takeaways' => ['array', 'max:30'], 'key_takeaways.*' => ['string', 'max:500'],
            'important_facts' => ['array', 'max:30'], 'important_facts.*' => ['string', 'max:500'],
            'ai_content_instructions' => ['nullable', 'string', 'max:2000'],
            'source_attribution' => ['array', 'max:30'],
            'source_attribution.*.name' => ['required', 'string', 'max:255'],
            'source_attribution.*.url' => $url,
            'source_attribution.*.note' => ['nullable', 'string', 'max:255'],
            'content_update_frequency' => ['nullable', Rule::in(array_keys(AioPage::FREQUENCIES))],
            'machine_readable_summary' => ['nullable', 'string', 'max:3000'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'entity_relationships.*.entity.required' => 'Each relationship needs a subject entity.',
            'entity_relationships.*.relation.required' => 'Each relationship needs a relation (e.g. "founded by").',
            'entity_relationships.*.related.required' => 'Each relationship needs a related entity.',
            'knowledge_graph_entities.*.name.required' => 'Each knowledge graph entity needs a name.',
            'knowledge_graph_entities.*.url.url' => 'The entity URL must start with http:// or https://.',
            'source_attribution.*.name.required' => 'Each source needs a name.',
            'source_attribution.*.url.url' => 'The source URL must start with http:// or https://.',
        ];
    }

    public function attributes(): array
    {
        return [
            'page_name' => 'page name', 'page_path' => 'page path', 'ai_content_title' => 'AI content title',
            'ai_content_summary' => 'AI content summary', 'ai_overview_description' => 'AI overview description',
            'primary_ai_topic' => 'primary AI topic', 'ai_context_keywords.*' => 'context keyword',
            'entity_description' => 'entity description', 'content_classification' => 'content classification',
            'content_category' => 'content category', 'ai_friendly_intro' => 'AI-friendly introduction',
            'key_takeaways.*' => 'key takeaway', 'important_facts.*' => 'important fact',
            'ai_content_instructions' => 'AI content instructions', 'content_update_frequency' => 'content update frequency',
            'machine_readable_summary' => 'machine readable summary',
        ];
    }
}
