<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    use BelongsToUser, HasFactory;

    public const STATUSES = [
        'want' => 'عايز أقرا',
        'reading' => 'بقرا',
        'finished' => 'خلصت',
        'paused' => 'موقوف',
    ];

    protected $fillable = [
        'user_id',
        'category_id', 'title', 'author', 'status', 'total_pages',
        'current_page', 'rating', 'started_at', 'finished_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'date',
            'finished_at' => 'date',
            'rating' => 'integer',
            'total_pages' => 'integer',
            'current_page' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** 0-100, or null when the book has no page count. */
    public function progress(): ?int
    {
        if (! $this->total_pages) {
            return null;
        }

        return (int) min(100, round($this->current_page / $this->total_pages * 100));
    }

    /** @param  Builder<self>  $query */
    public function scopeReading(Builder $query): Builder
    {
        return $query->where('status', 'reading');
    }
}
