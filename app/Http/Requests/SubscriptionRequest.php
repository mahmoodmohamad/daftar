<?php

namespace App\Http\Requests;

use App\Models\Subscription;
use App\Support\Money;
use Illuminate\Validation\Rule;

class SubscriptionRequest extends FormRequest
{
    public function rules(): array
    {
        $this->nullify('notes', 'category_id');

        return [
            'name' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'currency' => ['nullable', Rule::in(array_keys(Money::CURRENCIES))],
            'cycle' => ['required', Rule::in(array_keys(Subscription::CYCLES))],
            'next_renewal_at' => ['required', 'date'],
            'remind_days_before' => ['required', 'integer', 'min:0', 'max:60'],
            'is_active' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'category_id' => $this->categoryRule(),
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }
}
