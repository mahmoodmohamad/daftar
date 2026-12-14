<?php

namespace App\Http\Requests;

use App\Support\Money;
use Illuminate\Validation\Rule;

class ExpenseRequest extends FormRequest
{
    public function rules(): array
    {
        $this->nullify('payment_method', 'notes', 'category_id');

        return [
            'title' => ['required', 'string', 'max:160'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'currency' => ['nullable', Rule::in(array_keys(Money::CURRENCIES))],
            'spent_at' => ['required', 'date'],
            'category_id' => $this->categoryRule(),
            'payment_method' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
