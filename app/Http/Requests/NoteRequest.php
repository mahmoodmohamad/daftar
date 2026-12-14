<?php

namespace App\Http\Requests;

class NoteRequest extends FormRequest
{
    public function rules(): array
    {
        $this->nullify('body', 'color', 'category_id');

        return [
            'title' => ['required', 'string', 'max:160'],
            'body' => ['nullable', 'string', 'max:20000'],
            'category_id' => $this->categoryRule(),
            'color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'is_pinned' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_pinned' => $this->boolean('is_pinned')]);
    }
}
