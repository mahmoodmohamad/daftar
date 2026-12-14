<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Expense;
use App\Models\Habit;
use App\Models\HouseholdRequest;
use App\Models\JobApplication;
use App\Models\Note;
use App\Models\Reminder;
use App\Models\User;
use App\Models\VideoIdea;
use Illuminate\Support\Collection;

class DashboardService
{
    public function __construct(
        private readonly BudgetService $budgets,
        private readonly SubscriptionService $subscriptions,
        private readonly HabitStreakService $habits,
    ) {}

    /** @return array<string, mixed> */
    public function for(User $user): array
    {
        return [
            'budget' => $this->budgets->summary($user),
            'reminders' => Reminder::ownedBy($user)->upcoming(7)->orderBy('remind_at')->limit(6)->get(),
            'overdue_count' => Reminder::ownedBy($user)->overdue()->count(),
            'renewals' => $this->subscriptions->upcoming($user, 30),
            'subscriptions_monthly' => $this->subscriptions->monthlyCost($user),
            'household' => HouseholdRequest::ownedBy($user)->open()->orderByDesc('created_at')->limit(6)->get(),
            'household_count' => HouseholdRequest::ownedBy($user)->open()->count(),
            'reading' => Book::ownedBy($user)->reading()->limit(4)->get(),
            'recent_expenses' => Expense::ownedBy($user)->with('category')->latestFirst()->limit(6)->get(),
            'idea_counts' => VideoIdea::ownedBy($user)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'application_counts' => JobApplication::ownedBy($user)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'habits' => $this->habitsToday($user),
            'notes' => Note::ownedBy($user)->pinnedFirst()->limit(4)->get(),
        ];
    }

    /** @return Collection<int, array{habit: Habit, streak: int, week: array{done: int, target: int, percent: int}, done_today: bool}> */
    private function habitsToday(User $user): Collection
    {
        return Habit::ownedBy($user)->active()->orderBy('name')->get()
            ->map(fn (Habit $habit) => [
                'habit' => $habit,
                'streak' => $this->habits->currentStreak($habit),
                'week' => $this->habits->weekProgress($habit),
                'done_today' => $habit->logs()->whereDate('done_on', now()->toDateString())->exists(),
            ]);
    }
}
