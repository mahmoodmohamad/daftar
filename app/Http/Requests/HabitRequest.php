<?php

namespace App\Http\Requests;

class HabitRequest extends FormRequest
{
    public function rules(): array
    {
        $this->nullify('description');

        return [
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'target_per_week' => ['required', 'integer', 'min:1', 'max:7'],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }
}
