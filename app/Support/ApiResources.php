<?php

namespace App\Support;

use App\Http\Requests\BookRequest;
use App\Http\Requests\BudgetRequest;
use App\Http\Requests\CategoryRequest;
use App\Http\Requests\ExpenseRequest;
use App\Http\Requests\HabitRequest;
use App\Http\Requests\HouseholdRequestRequest;
use App\Http\Requests\JobApplicationRequest;
use App\Http\Requests\NoteRequest;
use App\Http\Requests\ReminderRequest;
use App\Http\Requests\SubscriptionRequest;
use App\Http\Requests\VideoIdeaRequest;
use App\Models\Book;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Habit;
use App\Models\HouseholdRequest;
use App\Models\JobApplication;
use App\Models\Note;
use App\Models\Reminder;
use App\Models\Subscription;
use App\Models\VideoIdea;

/**
 * The JSON API mirrors the web screens. Instead of eleven near-identical
 * controllers, each endpoint is described once here and served by
 * Api\ResourceController.
 */
class ApiResources
{
    /**
     * @return array<string, array{model: class-string, request: class-string, with: array<int, string>, order: array{0: string, 1: string}}>
     */
    private static function map(): array
    {
        return [
            'categories' => [
                'model' => Category::class,
                'request' => CategoryRequest::class,
                'with' => [],
                'order' => ['sort_order', 'asc'],
            ],
            'expenses' => [
                'model' => Expense::class,
                'request' => ExpenseRequest::class,
                'with' => ['category'],
                'order' => ['spent_at', 'desc'],
            ],
            'budgets' => [
                'model' => Budget::class,
                'request' => BudgetRequest::class,
                'with' => [],
                'order' => ['month', 'desc'],
                // The API takes "2026-01"; the column stores the first of the month.
                'transform' => static fn (array $data): array => ['month' => $data['month'].'-01'] + $data,
            ],
            'notes' => [
                'model' => Note::class,
                'request' => NoteRequest::class,
                'with' => ['category'],
                'order' => ['updated_at', 'desc'],
            ],
            'reminders' => [
                'model' => Reminder::class,
                'request' => ReminderRequest::class,
                'with' => ['category'],
                'order' => ['remind_at', 'asc'],
            ],
            'books' => [
                'model' => Book::class,
                'request' => BookRequest::class,
                'with' => ['category'],
                'order' => ['created_at', 'desc'],
            ],
            'ideas' => [
                'model' => VideoIdea::class,
                'request' => VideoIdeaRequest::class,
                'with' => ['category'],
                'order' => ['created_at', 'desc'],
            ],
            'applications' => [
                'model' => JobApplication::class,
                'request' => JobApplicationRequest::class,
                'with' => ['category'],
                'order' => ['applied_at', 'desc'],
            ],
            'habits' => [
                'model' => Habit::class,
                'request' => HabitRequest::class,
                'with' => [],
                'order' => ['name', 'asc'],
            ],
            'subscriptions' => [
                'model' => Subscription::class,
                'request' => SubscriptionRequest::class,
                'with' => ['category'],
                'order' => ['next_renewal_at', 'asc'],
            ],
            'household' => [
                'model' => HouseholdRequest::class,
                'request' => HouseholdRequestRequest::class,
                'with' => ['category'],
                'order' => ['created_at', 'desc'],
            ],
        ];
    }

    /** @return array<int, string> */
    public static function names(): array
    {
        return array_keys(self::map());
    }

    /** @return array{model: class-string, request: class-string, with: array<int, string>, order: array{0: string, 1: string}} */
    public static function definition(string $name): array
    {
        $map = self::map();

        abort_unless(isset($map[$name]), 404);

        return $map[$name];
    }
}
