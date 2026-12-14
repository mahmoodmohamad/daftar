<?php

namespace App\Providers;

use App\Models\Book;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\HouseholdRequest;
use App\Models\JobApplication;
use App\Models\Note;
use App\Models\Reminder;
use App\Models\Subscription;
use App\Models\VideoIdea;
use App\Policies\OwnedModelPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** Every model guarded by the shared ownership policy. */
    private const OWNED_MODELS = [
        Category::class,
        Expense::class,
        Budget::class,
        Note::class,
        Reminder::class,
        Book::class,
        VideoIdea::class,
        JobApplication::class,
        Habit::class,
        HabitLog::class,
        Subscription::class,
        HouseholdRequest::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        foreach (self::OWNED_MODELS as $model) {
            Gate::policy($model, OwnedModelPolicy::class);
        }

        Paginator::useTailwind();
        Carbon::setLocale(config('app.locale'));
    }
}
