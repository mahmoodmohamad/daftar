<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use BelongsToUser, HasFactory;

    protected $fillable = [
        'user_id',
        'category_id', 'title', 'amount', 'currency', 'spent_at',
        'payment_method', 'notes', 'household_request_id',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'spent_at' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function householdRequest(): BelongsTo
    {
        return $this->belongsTo(HouseholdRequest::class);
    }

    /** @param  Builder<self>  $query */
    public function scopeInMonth(Builder $query, CarbonInterface $month): Builder
    {
        return $query->whereBetween('spent_at', [
            $month->copy()->startOfMonth()->toDateString(),
            $month->copy()->endOfMonth()->toDateString(),
        ]);
    }

    /** @param  Builder<self>  $query */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('spent_at')->orderByDesc('id');
    }

    /** What to show as the row title: the note when there is one, else the stored title. */
    public function displayTitle(): string
    {
        $note = trim(preg_replace('/\s+/u', ' ', (string) $this->notes));

        if ($note !== '') {
            return \Illuminate\Support\Str::limit($note, 80);
        }

        return $this->title;
    }
}
