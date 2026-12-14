<?php

namespace App\Http\Controllers;

use App\Http\Requests\HouseholdRequestRequest;
use App\Models\HouseholdRequest;
use App\Services\HouseholdRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HouseholdRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $requests = HouseholdRequest::ownedBy($request->user())
            ->with(['category', 'expense'])
            ->when($status !== '' && array_key_exists($status, HouseholdRequest::STATUSES), fn ($query) => $query->where('status', $status))
            ->when($status === '', fn ($query) => $query->open())
            ->orderByRaw("case status when 'needed' then 0 when 'ordered' then 1 when 'bought' then 2 else 3 end")
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('household.index', [
            'requests' => $requests,
            'status' => $status,
            'counts' => HouseholdRequest::ownedBy($request->user())
                ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'openTotal' => (float) HouseholdRequest::ownedBy($request->user())->open()->sum('estimated_amount'),
        ]);
    }

    public function create(): View
    {
        return view('household.create', [
            'item' => new HouseholdRequest(['status' => 'needed']),
            'categories' => $this->categories(),
        ]);
    }

    public function store(HouseholdRequestRequest $request): RedirectResponse
    {
        HouseholdRequest::create($request->validated());

        return redirect()->route('household.index')->with('status', 'تم إضافة الطلب.');
    }

    public function edit(HouseholdRequest $householdRequest): View
    {
        $this->authorize('update', $householdRequest);

        return view('household.edit', [
            'item' => $householdRequest,
            'categories' => $this->categories(),
        ]);
    }

    public function update(HouseholdRequestRequest $request, HouseholdRequest $householdRequest): RedirectResponse
    {
        $this->authorize('update', $householdRequest);

        $data = $request->validated();
        $data['completed_at'] = $data['status'] === 'done' ? ($householdRequest->completed_at ?? now()) : null;

        $householdRequest->update($data);

        return redirect()->route('household.index')->with('status', 'تم تحديث الطلب.');
    }

    public function destroy(HouseholdRequest $householdRequest): RedirectResponse
    {
        $this->authorize('delete', $householdRequest);
        $householdRequest->delete();

        return redirect()->route('household.index')->with('status', 'تم حذف الطلب.');
    }

    /** Turns a closed request into the matching expense in one click. */
    public function convert(HouseholdRequest $householdRequest, HouseholdRequestService $service): RedirectResponse
    {
        $this->authorize('update', $householdRequest);

        $expense = $service->convertToExpense($householdRequest, auth()->user());

        return redirect()->route('household.index')
            ->with('status', 'اتحول لمصروف: '.$expense->title.' بمبلغ '.number_format((float) $expense->amount, 2).' '.$expense->currency.'.');
    }
}
