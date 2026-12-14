<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function rules(): array
    {
        $this->nullify('author', 'notes', 'category_id', 'started_at', 'finished_at', 'rating', 'total_pages');

        return [
            'title' => ['required', 'string', 'max:160'],
            'author' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::in(array_keys(Book::STATUSES))],
            'total_pages' => ['nullable', 'integer', 'min:1', 'max:20000'],
            'current_page' => ['nullable', 'integer', 'min:0', Rule::when($this->filled('total_pages'), ['lte:total_pages'])],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'started_at' => ['nullable', 'date'],
            'finished_at' => ['nullable', 'date', 'after_or_equal:started_at'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'category_id' => $this->categoryRule(),
        ];
    }
}
