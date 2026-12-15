<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $to = $this->parseDate($request->query('to')) ?? now()->startOfDay();

        $firstMonth = Expense::ownedBy($user)->min('spent_at');
        $earliest = $firstMonth ? Carbon::parse($firstMonth)->startOfMonth() : $to->copy()->subMonths(5)->startOfMonth();
        $sixMonthsBack = $to->copy()->subMonths(5)->startOfMonth();
        $defaultFrom = $earliest->greaterThan($sixMonthsBack) ? $earliest : $sixMonthsBack;

        $from = $this->parseDate($request->query('from')) ?? $defaultFrom;
        if ($from->greaterThan($to)) {
            [$from, $to] = [$to->copy(), $from->copy()];
        }

        $expenses = Expense::ownedBy($user)
            ->whereBetween('spent_at', [$from->toDateString(), $to->toDateString()]);

        $total = (float) (clone $expenses)->sum('amount');
        $count = (clone $expenses)->count();
        $average = $count > 0 ? $total / $count : 0.0;

        $monthlyRows = (clone $expenses)
            ->selectRaw("DATE_FORMAT(spent_at, '%Y-%m') as ym, SUM(amount) as total, COUNT(*) as c")
            ->groupBy('ym')
            ->get()
            ->keyBy('ym');

        $monthly = collect();
        $cursor = $from->copy()->startOfMonth();
        $lastMonth = $to->copy()->startOfMonth();
        while ($cursor->lessThanOrEqualTo($lastMonth)) {
            $key = $cursor->format('Y-m');
            $monthly->push([
                'label' => $cursor->translatedFormat('M Y'),
                'short' => $cursor->translatedFormat('M'),
                'year' => $cursor->translatedFormat('Y'),
                'value' => (float) ($monthlyRows[$key]->total ?? 0),
                'count' => (int) ($monthlyRows[$key]->c ?? 0),
            ]);
            $cursor->addMonth();
        }

        $byCategory = (clone $expenses)
            ->join('categories', 'categories.id', '=', 'expenses.category_id')
            ->selectRaw('categories.name as name, categories.color as color, SUM(expenses.amount) as total, COUNT(*) as c')
            ->groupBy('categories.name', 'categories.color')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'name' => $row->name,
                'color' => $row->color ?: '#0f766e',
                'value' => (float) $row->total,
                'count' => (int) $row->c,
            ]);

        $dayTo = now()->startOfDay();
        $dayFrom = $dayTo->copy()->subDays(29);
        $dailyRows = Expense::ownedBy($user)
            ->whereBetween('spent_at', [$dayFrom->toDateString(), $dayTo->toDateString()])
            ->selectRaw('spent_at as d, SUM(amount) as total')
            ->groupBy('spent_at')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->d)->toDateString());

        $daily = collect();
        for ($i = 0; $i < 30; $i++) {
            $day = $dayFrom->copy()->addDays($i);
            $daily->push([
                'label' => $day->translatedFormat('j M'),
                'value' => (float) ($dailyRows[$day->toDateString()]->total ?? 0),
            ]);
        }

        $budgetSeries = Budget::ownedBy($user)
            ->whereBetween('month', [$from->toDateString(), $to->toDateString()])
            ->orderBy('month')
            ->get()
            ->map(fn (Budget $budget) => [
                'label' => $budget->month->translatedFormat('M Y'),
                'budget' => (float) $budget->amount,
                'actual' => (float) ($monthlyRows[$budget->month->format('Y-m')]->total ?? 0),
            ]);

        $habits = Habit::ownedBy($user)->where('is_active', true)->get();
        $logs = HabitLog::whereIn('habit_id', $habits->pluck('id'))
            ->whereBetween('done_on', [$dayFrom->toDateString(), $dayTo->toDateString()])
            ->get();

        $habitStats = $habits->map(function (Habit $habit) use ($logs) {
            $done = $logs->where('habit_id', $habit->id)->count();

            return [
                'name' => $habit->name,
                'color' => $habit->color ?: '#0f766e',
                'done' => $done,
                'rate' => (int) round($done / 30 * 100),
            ];
        })->sortByDesc('rate')->values();

        $applicationStats = collect(JobApplication::STATUSES)
            ->map(fn (string $label, string $key) => [
                'name' => $label,
                'count' => JobApplication::ownedBy($user)->where('status', $key)->count(),
            ])
            ->values();

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'total' => $total,
            'count' => $count,
            'average' => $average,
            'monthly' => $monthly,
            'byCategory' => $byCategory,
            'daily' => $daily,
            'budgetSeries' => $budgetSeries,
            'habitStats' => $habitStats,
            'applicationStats' => $applicationStats,
        ]);
    }

    private function parseDate(mixed $value): ?Carbon
    {
        $raw = trim((string) $value);

        if ($raw === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            return null;
        }

        return Carbon::createFromFormat('Y-m-d', $raw)->startOfDay();
    }
}
