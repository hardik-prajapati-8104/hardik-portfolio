<?php

namespace App\Http\Requests\Admin;

use App\Models\LlmoSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LlmoRequest extends FormRequest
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
        $policy = [];
        foreach ((array) $this->input('bot_policy', []) as $token => $v) {
            if (isset(LlmoSetting::BOTS[$token]) && in_array($v, ['allow', 'block'], true)) {
                $policy[$token] = $v;
            }
        }
        $paths = [];
        foreach (preg_split('/\R/u', (string) $this->input('robots_disallow')) as $line) {
            $line = trim($line);
            if ($line !== '') {
                $paths[] = $line;
            }
        }

        $this->merge([
            'llm_content_summary' => $this->text('llm_content_summary'),
            'brand_identity' => $this->text('brand_identity'),
            'brand_description' => $this->text('brand_description'),
            'about_author' => $this->text('about_author', true),
            'professional_expertise' => $this->strings('professional_expertise', true),
            'technical_skills' => $this->strings('technical_skills', true),
            'industry_expertise' => $this->strings('industry_expertise', true),
            'core_topics' => $this->strings('core_topics', true),
            'related_topics' => $this->strings('related_topics', true),
            'entity_definition' => $this->text('entity_definition'),
            'entity_relationships' => $this->rows('entity_relationships', ['entity', 'relation', 'related']),
            'faqs' => $this->rows('faqs', ['question', 'answer']),
            'author_credentials' => $this->text('author_credentials', true),
            'official_website' => $this->text('official_website'),
            'professional_profiles' => $this->rows('professional_profiles', ['platform', 'url']),
            'reference_sources' => $this->rows('reference_sources', ['name', 'url', 'note']),
            'content_attribution' => $this->text('content_attribution'),
            'last_content_verification' => $this->text('last_content_verification'),
            'llms_txt_content' => is_string($this->input('llms_txt_content')) && trim($this->input('llms_txt_content')) !== '' ? str_replace("\r\n", "\n", trim($this->input('llms_txt_content'))) : null,
            'ai_crawler_instructions' => is_string($this->input('ai_crawler_instructions')) && trim($this->input('ai_crawler_instructions')) !== '' ? str_replace("\r\n", "\n", trim($this->input('ai_crawler_instructions'))) : null,
            'llms_enabled' => $this->boolean('llms_enabled'),
            'robots_enabled' => $this->boolean('robots_enabled'),
            'robots_disallow' => implode("\n", $paths),
            'robots_include_sitemap' => $this->boolean('robots_include_sitemap'),
            'bot_policy' => $policy,
            'sitemap_enabled' => $this->boolean('sitemap_enabled'),
            'force_canonical_host' => $this->boolean('force_canonical_host'),
            'structured_data_enabled' => $this->boolean('structured_data_enabled'),
            'identity_type' => $this->text('identity_type') ?? 'person',
            'structured_data_scope' => $this->text('structured_data_scope') ?? 'home',
            'monitor_crawlers' => $this->boolean('monitor_crawlers'),
        ]);
    }

    public function rules(): array
    {
        $url = ['nullable', 'string', 'max:500', 'url:http,https'];

        return [
            'llm_content_summary' => ['nullable', 'string', 'max:2000'],
            'brand_identity' => ['nullable', 'string', 'max:255'],
            'brand_description' => ['nullable', 'string', 'max:2000'],
            'about_author' => ['nullable', 'string', 'max:4000'],
            'professional_expertise' => ['array', 'max:50'], 'professional_expertise.*' => ['string', 'max:120'],
            'technical_skills' => ['array', 'max:80'], 'technical_skills.*' => ['string', 'max:120'],
            'industry_expertise' => ['array', 'max:50'], 'industry_expertise.*' => ['string', 'max:120'],
            'core_topics' => ['array', 'max:50'], 'core_topics.*' => ['string', 'max:120'],
            'related_topics' => ['array', 'max:50'], 'related_topics.*' => ['string', 'max:120'],
            'entity_definition' => ['nullable', 'string', 'max:2000'],
            'entity_relationships' => ['array', 'max:40'],
            'entity_relationships.*.entity' => ['required', 'string', 'max:255'],
            'entity_relationships.*.relation' => ['required', 'string', 'max:120'],
            'entity_relationships.*.related' => ['required', 'string', 'max:255'],
            'faqs' => ['array', 'max:40'],
            'faqs.*.question' => ['required', 'string', 'max:255'],
            'faqs.*.answer' => ['required', 'string', 'max:2000'],
            'author_credentials' => ['nullable', 'string', 'max:3000'],
            'official_website' => $url,
            'professional_profiles' => ['array', 'max:30'],
            'professional_profiles.*.platform' => ['required', Rule::in(array_keys(LlmoSetting::PLATFORMS))],
            'professional_profiles.*.url' => ['required', 'string', 'max:500', 'url:http,https'],
            'reference_sources' => ['array', 'max:40'],
            'reference_sources.*.name' => ['required', 'string', 'max:255'],
            'reference_sources.*.url' => $url,
            'reference_sources.*.note' => ['nullable', 'string', 'max:255'],
            'content_attribution' => ['nullable', 'string', 'max:255'],
            'last_content_verification' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'llms_txt_content' => ['nullable', 'string', 'max:60000'],
            'ai_crawler_instructions' => ['nullable', 'string', 'max:10000', function (string $attribute, mixed $value, \Closure $fail) {
                foreach (preg_split('/\n/', (string) $value) as $i => $line) {
                    $line = trim($line);
                    if ($line === '' || str_starts_with($line, '#')) {
                        continue;
                    }
                    if (! preg_match('/^(user-agent:\s*\S.*|allow:.*|disallow:.*|crawl-delay:\s*\d+(\.\d+)?|sitemap:\s*https?:\/\/\S+|host:\s*\S+)$/i', $line)) {
                        $fail('Line '.($i + 1).' is not valid robots.txt syntax. Use User-agent, Allow, Disallow, Crawl-delay or Sitemap lines (or # comments).');

                        return;
                    }
                }
            }],
            'llms_enabled' => ['boolean'], 'robots_enabled' => ['boolean'],
            'robots_disallow' => ['nullable', 'string', 'max:3000', function (string $attribute, mixed $value, \Closure $fail) {
                foreach (preg_split('/\n/', (string) $value) as $line) {
                    if (trim($line) !== '' && ! preg_match('#^/[^\s]*$#', trim($line))) {
                        $fail('Each blocked path must start with "/" and contain no spaces (e.g. /admin or /private/).');

                        return;
                    }
                }
            }],
            'robots_include_sitemap' => ['boolean'],
            'bot_policy' => ['array'],
            'sitemap_enabled' => ['boolean'], 'force_canonical_host' => ['boolean'], 'structured_data_enabled' => ['boolean'],
            'identity_type' => ['required', Rule::in(array_keys(LlmoSetting::IDENTITY_TYPES))],
            'structured_data_scope' => ['required', Rule::in(array_keys(LlmoSetting::SCOPES))],
            'monitor_crawlers' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'entity_relationships.*.entity.required' => 'Each relationship needs a subject entity.',
            'entity_relationships.*.relation.required' => 'Each relationship needs a relation (e.g. "founded").',
            'entity_relationships.*.related.required' => 'Each relationship needs a related entity.',
            'faqs.*.question.required' => 'Each FAQ needs a question.',
            'faqs.*.answer.required' => 'Each FAQ needs an answer.',
            'professional_profiles.*.url.required' => 'Each professional profile needs a URL.',
            'professional_profiles.*.url.url' => 'The profile URL must start with http:// or https://.',
            'reference_sources.*.name.required' => 'Each reference source needs a name.',
            'reference_sources.*.url.url' => 'The source URL must start with http:// or https://.',
        ];
    }

    public function attributes(): array
    {
        return [
            'llm_content_summary' => 'LLM content summary', 'brand_identity' => 'brand identity', 'brand_description' => 'brand description',
            'about_author' => 'about the author', 'entity_definition' => 'entity definition', 'author_credentials' => 'author credentials',
            'official_website' => 'official website', 'content_attribution' => 'content attribution',
            'last_content_verification' => 'last content verification', 'llms_txt_content' => 'llms.txt content',
            'ai_crawler_instructions' => 'custom AI crawler instructions', 'robots_disallow' => 'blocked paths',
            'professional_expertise.*' => 'professional expertise', 'technical_skills.*' => 'technical skill',
            'industry_expertise.*' => 'industry expertise', 'core_topics.*' => 'core topic', 'related_topics.*' => 'related topic',
        ];
    }
}
