<?php

namespace App\Http\Requests\Admin;

use App\Models\Banner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // permissions are enforced by the controller middleware / policy
    }

    protected function prepareForValidation(): void
    {
        $nullable = fn (string $key) => ($v = trim((string) $this->input($key))) === '' ? null : $v;
        $isNews = $this->input('is_news') === '1' || $this->input('is_news') === 1;
        $isAnimate = $this->input('is_animate') === '1' || $this->input('is_animate') === 1;

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'sort_order' => $nullable('sort_order') ?? 0,
            'news_id' => $isNews ? $nullable('news_id') : null,
            'link_url' => $isNews ? null : $nullable('link_url'),
            'animate_name' => $isAnimate ? (strtolower((string) $nullable('animate_name')) ?: null) : null,
        ]);
    }

    public function rules(): array
    {
        $creating = ! $this->route('banner');

        return [
            // required on create, and on edit only when the current image is being removed without a replacement
            'image' => [Rule::requiredIf($creating || $this->boolean('remove_image')), 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_image' => ['nullable', 'boolean'],
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'between:0,99999'],
            'type' => ['required', Rule::in(array_keys(Banner::TYPES))],
            'is_active' => ['required', 'boolean'],
            'is_news' => ['required', 'boolean'],
            'news_id' => ['nullable', 'required_if:is_news,1', 'integer', Rule::exists('news', 'id')],
            'event_action' => ['required', Rule::in(array_keys(Banner::EVENTS))],
            'link_url' => ['nullable', 'string', 'max:500', function (string $attribute, mixed $value, \Closure $fail) {
                $v = (string) $value;
                $ok = (str_starts_with($v, '/') && ! str_starts_with($v, '//') && ! preg_match('/[\s\\\\]/', $v))
                    || preg_match('#^https?://[^\s<>"\']+$#i', $v) === 1;
                if (! $ok) {
                    $fail('The link URL must be a site path like /contact or a full http(s) URL.');
                }
            }],
            'is_animate' => ['required', 'boolean'],
            'animate_name' => ['nullable', 'required_if:is_animate,1', 'string', 'max:60', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Please choose a banner image.',
            'news_id.required_if' => 'Select the news this banner should open.',
            'animate_name.required_if' => 'Enter the animation name, e.g. fade-up.',
            'animate_name.regex' => 'Use lowercase letters, digits and hyphens only, e.g. fade-up or zoom-in.',
        ];
    }

    public function attributes(): array
    {
        return [
            'is_active' => 'status', 'is_news' => 'is news', 'is_animate' => 'is animate', 'news_id' => 'news',
            'event_action' => 'is event', 'link_url' => 'link URL', 'animate_name' => 'animate name', 'sort_order' => 'sort order',
        ];
    }
}
