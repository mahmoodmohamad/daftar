<?php

namespace App\Http\Requests;

use App\Models\VideoIdea;
use Illuminate\Validation\Rule;

class VideoIdeaRequest extends FormRequest
{
    public function rules(): array
    {
        $this->nullify('hook', 'notes', 'published_url', 'category_id', 'planned_for');

        return [
            'channel' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:160'],
            'hook' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(VideoIdea::STATUSES))],
            'planned_for' => ['nullable', 'date'],
            'published_url' => ['nullable', 'url', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'category_id' => $this->categoryRule(),
        ];
    }
}
