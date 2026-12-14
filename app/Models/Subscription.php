<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    use BelongsToUser, HasFactory;

    public const CYCLES = [
        'weekly' => 'أسبوعي',
        'monthly' => 'شهري',
        'quarterly' => 'ربع سنوي',
        'yearly' => 'سنوي',
    ];

    protected $fillable = [
        'user_id',
        'category_id', 'name', 'amount', 'currency', 'cycle',
        'next_renewal_at', 'remind_days_before', 'is_active', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'next_renewal_at' => 'date',
            'remind_days_before' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @param  Builder<self>  $query */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Active subscriptions whose renewal window has already opened.
     *
     * @param  Builder<self>  $query
     */
    public function scopeDueSoon(Builder $query, int $days = 14): Builder
    {
        return $query->active()
            ->whereDate('next_renewal_at', '<=', now()->addDays($days)->toDateString())
            ->orderBy('next_renewal_at');
    }

    public function daysUntilRenewal(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->next_renewal_at->startOfDay(), false);
    }
}
