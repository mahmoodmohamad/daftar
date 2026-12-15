<?php

namespace App\Http\Controllers;

use App\Http\Requests\BudgetRequest;
use App\Models\Budget;
use App\Services\BudgetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request, BudgetService $budgets): View
    {
        $month = $this->month($request);

        return view('budgets.index', [
            'summary' => $budgets->summary($request->user(), $month),
            'month' => $month,
            'history' => Budget::ownedBy($request->user())->orderByDesc('month')->limit(12)->get(),
        ]);
    }

    public function update(BudgetRequest $request, BudgetService $budgets): RedirectResponse
    {
        $month = Carbon::createFromFormat('Y-m', $request->string('month')->toString())->startOfMonth();

        $budgets->setBudget($request->user(), $month, (float) $request->input('amount'), $request->input('notes'));

        return redirect()->route('budgets.index', ['month' => $month->format('Y-m')])
            ->with('status', 'تم تحديث ميزانية '.$month->translatedFormat('F Y').'.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $month = Carbon::createFromFormat('Y-m', $request->string('month')->toString())->startOfMonth();

        Budget::ownedBy($request->user())->forMonth($month)->delete();

        return redirect()->route('budgets.index', ['month' => $month->format('Y-m')])
            ->with('status', 'تم حذف ميزانية '.$month->translatedFormat('F Y').'.');
    }

    private function month(Request $request): Carbon
    {
        $raw = (string) $request->query('month', '');

        if (preg_match('/^\d{4}-\d{2}$/', $raw) === 1) {
            return Carbon::createFromFormat('Y-m', $raw)->startOfMonth();
        }

        return now()->startOfMonth();
    }
}
