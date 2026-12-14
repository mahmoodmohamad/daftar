<?php

namespace App\Http\Requests;

class CategoryRequest extends FormRequest
{
    public function rules(): array
    {
        $this->nullify('description', 'icon');

        return [
            'name' => ['required', 'string', 'max:60'],
            'color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'icon' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }
}
