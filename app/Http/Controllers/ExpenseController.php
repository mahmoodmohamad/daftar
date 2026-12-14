<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $expenses = Expense::ownedBy($request->user())
            ->with('category')
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('spent_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('spent_at', '<=', $request->date('to')))
            ->latestFirst()
            ->paginate(15)
            ->withQueryString();

        return view('expenses.index', [
            'expenses' => $expenses,
            'categories' => $this->categories(),
            'total' => (float) $expenses->getCollection()->sum('amount'),
        ]);
    }

    public function create(): View
    {
        return view('expenses.create', [
            'expense' => new Expense(['spent_at' => now(), 'currency' => Money::DEFAULT]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(ExpenseRequest $request): RedirectResponse
    {
        Expense::create($request->validated());

        return redirect()->route('expenses.index')->with('status', 'تم تسجيل المصروف.');
    }

    public function edit(Expense $expense): View
    {
        $this->authorize('update', $expense);

        return view('expenses.edit', [
            'expense' => $expense,
            'categories' => $this->categories(),
        ]);
    }

    public function update(ExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $this->authorize('update', $expense);
        $expense->update($request->validated());

        return redirect()->route('expenses.index')->with('status', 'تم تحديث المصروف.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $this->authorize('delete', $expense);
        $expense->delete();

        return redirect()->route('expenses.index')->with('status', 'تم حذف المصروف.');
    }
}
