<?php

namespace App\Http\Requests\Admin;

/** Same normalisation as the save request, but never rejects: the preview shows what is wrong instead. */
class SchemaPreviewRequest extends SchemaEntryRequest
{
    public function rules(): array
    {
        return [];
    }

    public function withValidator($validator): void {}
}
