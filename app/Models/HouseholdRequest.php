<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HouseholdRequest extends Model
{
    use BelongsToUser, HasFactory;

    public const STATUSES = [
        'needed' => 'مطلوب',
        'ordered' => 'اتطلب',
        'bought' => 'اتشترى',
        'done' => 'خلص',
    ];

    protected $fillable = [
        'user_id',
        'category_id', 'title', 'estimated_amount', 'currency', 'status',
        'assignee', 'needed_by', 'notes', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_amount' => 'decimal:2',
            'needed_by' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function expense(): HasOne
    {
        return $this->hasOne(Expense::class);
    }

    /** @param  Builder<self>  $query */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', ['needed', 'ordered', 'bought']);
    }

    public function isOpen(): bool
    {
        return $this->status !== 'done';
    }
}
