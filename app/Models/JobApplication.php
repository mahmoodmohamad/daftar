<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    use BelongsToUser, HasFactory;

    public const STATUSES = [
        'applied' => 'قدمت',
        'screening' => 'فرز',
        'interview' => 'مقابلة',
        'offer' => 'عرض',
        'rejected' => 'مرفوض',
        'withdrawn' => 'سحبت',
    ];

    protected $fillable = [
        'user_id',
        'category_id', 'company', 'role', 'url', 'source', 'status',
        'applied_at', 'follow_up_at', 'salary_note', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'applied_at' => 'date',
            'follow_up_at' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isOpen(): bool
    {
        return ! in_array($this->status, ['rejected', 'withdrawn'], true);
    }
}
