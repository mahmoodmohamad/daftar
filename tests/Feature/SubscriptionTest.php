<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_subscriptions_screen_renders(): void
    {
        $user = User::factory()->create();
        Subscription::create([
            'user_id' => $user->id,
            'name' => 'Google Flow',
            'amount' => 550,
            'cycle' => 'monthly',
            'next_renewal_at' => now()->addDays(5)->toDateString(),
        ]);

        $this->actingAs($user)->get('/subscriptions')->assertOk()->assertSee('Google Flow');
    }

    public function test_a_subscription_can_be_created(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/subscriptions', [
            'name' => 'GitHub Pro',
            'amount' => 4,
            'currency' => 'USD',
            'cycle' => 'monthly',
            'next_renewal_at' => now()->addDays(10)->toDateString(),
            'remind_days_before' => 3,
            'is_active' => '1',
        ])->assertRedirect(route('subscriptions.index'));

        $this->assertDatabaseHas('subscriptions', ['user_id' => $user->id, 'name' => 'GitHub Pro']);
    }

    public function test_the_cycle_must_be_known(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/subscriptions', [
            'name' => 'اشتراك',
            'amount' => 10,
            'cycle' => 'كل يوم',
            'next_renewal_at' => now()->toDateString(),
            'remind_days_before' => 3,
        ])->assertSessionHasErrors('cycle');
    }

    public function test_renewals_due_soon_are_listed(): void
    {
        $user = User::factory()->create();
        Subscription::create([
            'user_id' => $user->id,
            'name' => 'قريب',
            'amount' => 100,
            'cycle' => 'monthly',
            'next_renewal_at' => now()->addDays(4)->toDateString(),
        ]);
        Subscription::create([
            'user_id' => $user->id,
            'name' => 'بعيد',
            'amount' => 100,
            'cycle' => 'yearly',
            'next_renewal_at' => now()->addDays(120)->toDateString(),
        ]);

        $this->actingAs($user)->get('/subscriptions')->assertOk()->assertSee('قريب');
    }

    public function test_a_subscription_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'name' => 'قديم',
            'amount' => 100,
            'cycle' => 'monthly',
            'next_renewal_at' => now()->toDateString(),
        ]);

        $this->actingAs($user)->put("/subscriptions/{$subscription->id}", [
            'name' => 'جديد',
            'amount' => 120,
            'cycle' => 'yearly',
            'next_renewal_at' => now()->toDateString(),
            'remind_days_before' => 5,
        ])->assertRedirect(route('subscriptions.index'));

        $this->assertSame('جديد', $subscription->fresh()->name);

        $this->actingAs($user)->delete("/subscriptions/{$subscription->id}")->assertRedirect(route('subscriptions.index'));
        $this->assertDatabaseMissing('subscriptions', ['id' => $subscription->id]);
    }
}
