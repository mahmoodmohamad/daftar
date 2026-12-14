<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habit extends Model
{
    use BelongsToUser, HasFactory;

    protected $fillable = ['user_id', 'name', 'description', 'color', 'target_per_week', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'target_per_week' => 'integer',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(HabitLog::class);
    }

    /** @param  Builder<self>  $query */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function doneOn(\DateTimeInterface|string $date): bool
    {
        $day = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : $date;

        return $this->logs->contains(fn (HabitLog $log) => $log->done_on->toDateString() === $day);
    }
}
