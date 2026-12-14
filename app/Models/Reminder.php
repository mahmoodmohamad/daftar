<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reminder extends Model
{
    use BelongsToUser, HasFactory;

    public const PRIORITIES = [
        'low' => 'منخفضة',
        'normal' => 'عادية',
        'high' => 'عالية',
    ];

    protected $fillable = ['user_id', 'category_id', 'title', 'notes', 'remind_at', 'priority', 'is_done', 'completed_at'];

    protected function casts(): array
    {
        return [
            'remind_at' => 'datetime',
            'is_done' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @param  Builder<self>  $query */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('is_done', false);
    }

    /** @param  Builder<self>  $query */
    public function scopeUpcoming(Builder $query, int $days = 7): Builder
    {
        return $query->pending()->where('remind_at', '<=', now()->addDays($days));
    }

    /** @param  Builder<self>  $query */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->pending()->where('remind_at', '<', now());
    }

    public function isOverdue(): bool
    {
        return ! $this->is_done && $this->remind_at->isPast();
    }
}
