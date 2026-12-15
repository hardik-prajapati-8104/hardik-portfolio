<?php

namespace App\Http\Requests\Admin;

use App\Models\AeoPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AeoPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // enforced by the controller middleware
    }

    private function current(): ?AeoPage
    {
        $m = $this->route('aeoPage');

        return $m instanceof AeoPage ? $m : null;
    }

    private function text(string $key): ?string
    {
        $v = $this->input($key);

        return is_string($v) && trim($v) !== '' ? trim(preg_replace('/\s+/u', ' ', $v)) : null;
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

    /** Keep only rows where at least one of $keys has real content; trim every value. */
    private function rows(string $key, array $keys, array $htmlKeys = []): array
    {
        $out = [];
        foreach ((array) $this->input($key, []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $clean = [];
            foreach ($keys as $k) {
                $v = is_string($row[$k] ?? null) ? trim($row[$k]) : '';
                $clean[$k] = in_array($k, $htmlKeys, true) ? (trim(strip_tags($v)) === '' && ! str_contains($v, '<img') ? '' : $v) : trim(preg_replace('/\s+/u', ' ', $v));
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
        $path = '/'.trim($path, '/');

        $this->merge([
            'page_name' => $this->text('page_name'),
            'page_path' => $path,
            'primary_question' => $this->text('primary_question'),
            'secondary_questions' => $this->strings('secondary_questions'),
            'direct_answer' => $this->text('direct_answer'),
            'short_answer' => $this->text('short_answer'),
            'detailed_answer' => is_string($this->input('detailed_answer')) && trim(strip_tags($this->input('detailed_answer'))) !== '' ? trim($this->input('detailed_answer')) : null,
            'faqs' => $this->rows('faqs', ['question', 'answer'], ['answer']),
            'question_intent' => $this->text('question_intent'),
            'answer_format' => $this->text('answer_format'),
            'featured_snippet_target' => $this->text('featured_snippet_target'),
            'voice_search_query' => $this->text('voice_search_query'),
            'conversational_keywords' => $this->strings('conversational_keywords', true),
            'people_also_ask' => $this->rows('people_also_ask', ['question', 'answer']),
            'how_to' => $this->rows('how_to', ['title', 'text']),
            'answer_summary' => $this->text('answer_summary'),
            'answer_source' => $this->text('answer_source'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'page_name' => ['required', 'string', 'max:120'],
            'page_path' => [
                'required', 'string', 'max:191', 'regex:#^/[a-z0-9\-_./]*$#',
                Rule::unique('aeo_pages', 'page_path')->ignore($this->current()?->id),
            ],
            'primary_question' => ['nullable', 'string', 'max:255'],
            'secondary_questions' => ['array', 'max:30'],
            'secondary_questions.*' => ['string', 'max:255'],
            'direct_answer' => ['nullable', 'string', 'max:1000'],
            'short_answer' => ['nullable', 'string', 'max:400'],
            'detailed_answer' => ['nullable', 'string', 'max:60000'],
            'faqs' => ['array', 'max:30'],
            'faqs.*.question' => ['required', 'string', 'max:255'],
            'faqs.*.answer' => ['required', 'string', 'max:10000'],
            'question_intent' => ['nullable', Rule::in(array_keys(AeoPage::INTENTS))],
            'answer_format' => ['nullable', Rule::in(array_keys(AeoPage::FORMATS))],
            'featured_snippet_target' => ['nullable', Rule::in(array_keys(AeoPage::SNIPPETS))],
            'voice_search_query' => ['nullable', 'string', 'max:255'],
            'conversational_keywords' => ['array', 'max:50'],
            'conversational_keywords.*' => ['string', 'max:100'],
            'people_also_ask' => ['array', 'max:30'],
            'people_also_ask.*.question' => ['required', 'string', 'max:255'],
            'people_also_ask.*.answer' => ['nullable', 'string', 'max:1000'],
            'how_to' => ['array', 'max:30'],
            'how_to.*.title' => ['nullable', 'string', 'max:255'],
            'how_to.*.text' => ['required', 'string', 'max:2000'],
            'answer_summary' => ['nullable', 'string', 'max:600'],
            'answer_source' => ['nullable', 'string', 'max:500', 'url:http,https'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'faqs.*.question.required' => 'Each FAQ needs a question.',
            'faqs.*.answer.required' => 'Each FAQ needs an answer.',
            'people_also_ask.*.question.required' => 'Each People Also Ask entry needs a question.',
            'how_to.*.text.required' => 'Each how-to step needs instructions.',
        ];
    }

    public function attributes(): array
    {
        return [
            'page_name' => 'page name', 'page_path' => 'page path', 'primary_question' => 'primary user question',
            'secondary_questions.*' => 'secondary question', 'direct_answer' => 'direct answer', 'short_answer' => 'short answer',
            'detailed_answer' => 'detailed answer', 'question_intent' => 'question intent', 'answer_format' => 'answer format',
            'featured_snippet_target' => 'featured snippet target', 'voice_search_query' => 'voice search query',
            'conversational_keywords.*' => 'conversational keyword', 'answer_summary' => 'answer summary', 'answer_source' => 'answer source',
        ];
    }
}
