<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Every record in Daftar belongs to exactly one user. The trait fills the
 * owner on create and gives the rest of the app one way to scope queries.
 */
trait BelongsToUser
{
    public static function bootBelongsToUser(): void
    {
        static::creating(function (self $model): void {
            if ($model->user_id === null && auth()->hasUser()) {
                $model->user_id = auth()->id();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @param  Builder<static>  $query */
    public function scopeOwnedBy(Builder $query, User $user): Builder
    {
        return $query->where($query->getModel()->getTable().'.user_id', $user->getKey());
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && (int) $this->user_id === (int) $user->getKey();
    }
}
