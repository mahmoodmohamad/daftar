<?php

namespace App\Http\Requests;

use App\Models\JobApplication;
use Illuminate\Validation\Rule;

class JobApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        $this->nullify('url', 'source', 'salary_note', 'notes', 'category_id', 'applied_at', 'follow_up_at');

        return [
            'company' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:120'],
            'url' => ['nullable', 'url', 'max:255'],
            'source' => ['nullable', 'string', 'max:60'],
            'status' => ['required', Rule::in(array_keys(JobApplication::STATUSES))],
            'applied_at' => ['nullable', 'date'],
            'follow_up_at' => ['nullable', 'date', 'after_or_equal:applied_at'],
            'salary_note' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'category_id' => $this->categoryRule(),
        ];
    }
}
