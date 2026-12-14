<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoIdea extends Model
{
    use BelongsToUser, HasFactory;

    public const STATUSES = [
        'idea' => 'فكرة',
        'script' => 'سكريبت',
        'filming' => 'تصوير',
        'published' => 'منشور',
    ];

    protected $fillable = [
        'user_id',
        'category_id', 'channel', 'title', 'hook', 'status',
        'planned_for', 'published_url', 'notes',
    ];

    protected function casts(): array
    {
        return ['planned_for' => 'date'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
