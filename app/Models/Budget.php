<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use BelongsToUser, HasFactory;

    protected $fillable = ['user_id', 'month', 'amount', 'notes'];

    protected function casts(): array
    {
        return [
            'month' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    /** A budget month is a label, not a moment: keep it as Y-m-d in JSON. */
    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d');
    }

    /** @param  Builder<self>  $query */
    public function scopeForMonth(Builder $query, CarbonInterface $month): Builder
    {
        return $query->whereDate('month', $month->copy()->startOfMonth()->toDateString());
    }
}
