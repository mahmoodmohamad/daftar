<?php

namespace App\Http\Requests;

use App\Models\HouseholdRequest;
use App\Support\Money;
use Illuminate\Validation\Rule;

class HouseholdRequestRequest extends FormRequest
{
    public function rules(): array
    {
        $this->nullify('estimated_amount', 'assignee', 'notes', 'category_id', 'needed_by');

        return [
            'title' => ['required', 'string', 'max:160'],
            'estimated_amount' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'currency' => ['nullable', Rule::in(array_keys(Money::CURRENCIES))],
            'status' => ['required', Rule::in(array_keys(HouseholdRequest::STATUSES))],
            'assignee' => ['nullable', 'string', 'max:80'],
            'needed_by' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'category_id' => $this->categoryRule(),
        ];
    }
}
