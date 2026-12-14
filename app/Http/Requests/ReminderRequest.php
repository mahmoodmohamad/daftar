<?php

namespace App\Http\Requests;

use App\Models\Reminder;
use Illuminate\Validation\Rule;

class ReminderRequest extends FormRequest
{
    public function rules(): array
    {
        $this->nullify('notes', 'category_id');

        return [
            'title' => ['required', 'string', 'max:160'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'remind_at' => ['required', 'date'],
            'priority' => ['nullable', Rule::in(array_keys(Reminder::PRIORITIES))],
            'category_id' => $this->categoryRule(),
            'is_done' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_done' => $this->boolean('is_done')]);
    }
}
