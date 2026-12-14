<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class BudgetService
{
    /**
     * Everything the dashboard and the budgets screen need for one month.
     *
     * @return array{
     *     month: Carbon,
     *     budget: ?Budget,
     *     amount: ?float,
     *     spent: float,
     *     remaining: ?float,
     *     percent: ?int,
     *     over_budget: bool,
     *     by_category: Collection<int, array{name: string, color: string, total: float}>
     * }
     */
    public function summary(User $user, ?CarbonInterface $month = null): array
    {
        $month = $month
            ? Carbon::parse($month)->startOfMonth()
            : now()->startOfMonth();

        $budget = Budget::ownedBy($user)->forMonth($month)->first();
        $spent = (float) Expense::ownedBy($user)->inMonth($month)->sum('amount');
        $amount = $budget ? (float) $budget->amount : null;

        return [
            'month' => $month,
            'budget' => $budget,
            'amount' => $amount,
            'spent' => $spent,
            'remaining' => $amount !== null ? $amount - $spent : null,
            'percent' => $amount ? (int) round($spent / $amount * 100) : null,
            'over_budget' => $amount !== null && $spent > $amount,
            'by_category' => $this->byCategory($user, $month),
        ];
    }

    /** @return Collection<int, array{name: string, color: string, total: float}> */
    public function byCategory(User $user, CarbonInterface $month): Collection
    {
        return Expense::ownedBy($user)
            ->inMonth($month)
            ->join('categories', 'categories.id', '=', 'expenses.category_id')
            ->selectRaw('categories.name as name, categories.color as color, sum(expenses.amount) as total')
            ->groupBy('categories.id', 'categories.name', 'categories.color')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'name' => (string) $row->name,
                'color' => (string) $row->color,
                'total' => (float) $row->total,
            ]);
    }

    public function setBudget(User $user, CarbonInterface $month, float $amount, ?string $notes = null): Budget
    {
        $existing = Budget::ownedBy($user)->forMonth($month)->first();

        if ($existing) {
            $existing->update(['amount' => $amount, 'notes' => $notes]);

            return $existing;
        }

        return Budget::create([
            'user_id' => $user->getKey(),
            'month' => Carbon::parse($month)->startOfMonth()->toDateString(),
            'amount' => $amount,
            'notes' => $notes,
        ]);
    }
}
