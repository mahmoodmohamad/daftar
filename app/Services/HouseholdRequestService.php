<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\HouseholdRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HouseholdRequestService
{
    /**
     * Closes a household request by recording the matching expense in one
     * transaction, so a request can never end up done without its expense.
     */
    public function convertToExpense(HouseholdRequest $request, User $user): Expense
    {
        if ($request->expense()->exists()) {
            throw ValidationException::withMessages([
                'estimated_amount' => 'الطلب ده اتحول لمصروف قبل كده.',
            ]);
        }

        if ($request->estimated_amount === null) {
            throw ValidationException::withMessages([
                'estimated_amount' => 'اكتب المبلغ التقديري الأول عشان يتحول لمصروف.',
            ]);
        }

        return DB::transaction(function () use ($request, $user): Expense {
            $expense = Expense::create([
                'user_id' => $user->getKey(),
                'category_id' => $request->category_id,
                'title' => $request->title,
                'amount' => $request->estimated_amount,
                'currency' => $request->currency,
                'spent_at' => now()->toDateString(),
                'notes' => 'من طلبات البيت'.($request->assignee ? ' — '.$request->assignee : ''),
                'household_request_id' => $request->getKey(),
            ]);

            $request->forceFill([
                'status' => 'done',
                'completed_at' => now(),
            ])->save();

            return $expense;
        });
    }
}
