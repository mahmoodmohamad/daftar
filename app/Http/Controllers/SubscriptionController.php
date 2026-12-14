<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubscriptionRequest;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request, SubscriptionService $subscriptions): View
    {
        $items = Subscription::ownedBy($request->user())
            ->with('category')
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q').'%'))
            ->orderByDesc('is_active')
            ->orderBy('next_renewal_at')
            ->paginate(15)
            ->withQueryString();

        return view('subscriptions.index', [
            'subscriptions' => $items,
            'monthly' => $subscriptions->monthlyCost($request->user()),
            'upcoming' => $subscriptions->upcoming($request->user(), 30),
        ]);
    }

    public function create(): View
    {
        return view('subscriptions.create', [
            'subscription' => new Subscription([
                'cycle' => 'monthly',
                'remind_days_before' => 3,
                'is_active' => true,
                'next_renewal_at' => now()->addMonth(),
            ]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(SubscriptionRequest $request): RedirectResponse
    {
        Subscription::create($request->validated());

        return redirect()->route('subscriptions.index')->with('status', 'تم إضافة الاشتراك.');
    }

    public function edit(Subscription $subscription): View
    {
        $this->authorize('update', $subscription);

        return view('subscriptions.edit', [
            'subscription' => $subscription,
            'categories' => $this->categories(),
        ]);
    }

    public function update(SubscriptionRequest $request, Subscription $subscription): RedirectResponse
    {
        $this->authorize('update', $subscription);
        $subscription->update($request->validated());

        return redirect()->route('subscriptions.index')->with('status', 'تم تحديث الاشتراك.');
    }

    public function destroy(Subscription $subscription): RedirectResponse
    {
        $this->authorize('delete', $subscription);
        $subscription->delete();

        return redirect()->route('subscriptions.index')->with('status', 'تم حذف الاشتراك.');
    }
}
