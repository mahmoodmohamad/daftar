<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use BelongsToUser, HasFactory;

    protected $fillable = ['user_id', 'name', 'slug', 'color', 'icon', 'description', 'sort_order'];

    /** A small palette shared by categories, habits and notes. */
    public const COLORS = [
        '#0f766e' => 'أخضر مزرق',
        '#b45309' => 'عسلي',
        '#9d174d' => 'وردي غامق',
        '#1d4ed8' => 'أزرق',
        '#7e22ce' => 'بنفسجي',
        '#4d7c0f' => 'زيتي',
        '#b91c1c' => 'أحمر',
        '#475569' => 'رمادي',
    ];

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /** @param  Builder<self>  $query */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
