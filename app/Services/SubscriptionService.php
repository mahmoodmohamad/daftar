<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Collection;

class SubscriptionService
{
    /** @return Collection<int, Subscription> */
    public function upcoming(User $user, int $days = 30): Collection
    {
        return Subscription::ownedBy($user)
            ->dueSoon($days)
            ->get();
    }

    /** Normalises every cycle to an estimated monthly cost. */
    public function monthlyCost(User $user): float
    {
        $divisors = ['weekly' => 4.33, 'monthly' => 1, 'quarterly' => 3, 'yearly' => 12];

        return (float) Subscription::ownedBy($user)->active()->get()
            ->sum(fn (Subscription $subscription) => (float) $subscription->amount / ($divisors[$subscription->cycle] ?? 1));
    }
}
