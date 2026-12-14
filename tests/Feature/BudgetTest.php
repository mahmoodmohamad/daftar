<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_budget_screen_renders(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/budgets')->assertOk()->assertSee('الميزانية');
    }

    public function test_setting_a_budget_twice_updates_the_same_month(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/budgets', ['month' => '2026-02', 'amount' => 5000])
            ->assertRedirect(route('budgets.index', ['month' => '2026-02']));

        $this->actingAs($user)->put('/budgets', ['month' => '2026-02', 'amount' => 7000]);

        $this->assertSame(1, Budget::count());
        $this->assertSame('7000.00', Budget::first()->amount);
    }

    public function test_the_month_must_be_in_year_month_format(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/budgets', ['month' => 'فبراير', 'amount' => 5000])
            ->assertSessionHasErrors('month');
    }

    public function test_the_summary_compares_spending_with_the_budget(): void
    {
        $user = User::factory()->create();

        Budget::create(['user_id' => $user->id, 'month' => now()->startOfMonth()->toDateString(), 'amount' => 1000]);
        Expense::create(['user_id' => $user->id, 'title' => 'مصروف', 'amount' => 250, 'spent_at' => now()->toDateString()]);

        $this->actingAs($user)->get('/budgets')
            ->assertOk()
            ->assertSee('250.00')
            ->assertSee('750.00');
    }
}
