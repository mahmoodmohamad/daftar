<?php

namespace Tests\Unit;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Expense;
use App\Models\User;
use App\Services\BudgetService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_sums_the_month_and_reports_the_remaining_amount(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'أكل', 'slug' => 'food', 'color' => '#b45309']);

        Budget::create(['user_id' => $user->id, 'month' => now()->startOfMonth()->toDateString(), 'amount' => 1000]);
        Expense::create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'أ', 'amount' => 300, 'spent_at' => now()->toDateString()]);
        Expense::create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'ب', 'amount' => 200, 'spent_at' => now()->toDateString()]);
        Expense::create(['user_id' => $user->id, 'title' => 'الشهر اللي فات', 'amount' => 900, 'spent_at' => now()->subMonth()->toDateString()]);

        $summary = (new BudgetService)->summary($user);

        $this->assertSame(500.0, $summary['spent']);
        $this->assertSame(500.0, $summary['remaining']);
        $this->assertSame(50, $summary['percent']);
        $this->assertFalse($summary['over_budget']);
        $this->assertCount(1, $summary['by_category']);
        $this->assertSame(500.0, $summary['by_category']->first()['total']);
    }

    public function test_without_a_budget_there_is_no_remaining_amount(): void
    {
        $user = User::factory()->create();
        Expense::create(['user_id' => $user->id, 'title' => 'مصروف', 'amount' => 100, 'spent_at' => now()->toDateString()]);

        $summary = (new BudgetService)->summary($user);

        $this->assertNull($summary['amount']);
        $this->assertNull($summary['remaining']);
        $this->assertNull($summary['percent']);
        $this->assertSame(100.0, $summary['spent']);
    }

    public function test_overspending_is_flagged(): void
    {
        $user = User::factory()->create();
        Budget::create(['user_id' => $user->id, 'month' => now()->startOfMonth()->toDateString(), 'amount' => 100]);
        Expense::create(['user_id' => $user->id, 'title' => 'مصروف', 'amount' => 250, 'spent_at' => now()->toDateString()]);

        $summary = (new BudgetService)->summary($user);

        $this->assertTrue($summary['over_budget']);
        $this->assertSame(-150.0, $summary['remaining']);
        $this->assertSame(250, $summary['percent']);
    }

    public function test_setting_a_budget_for_the_same_month_updates_it(): void
    {
        $user = User::factory()->create();
        $service = new BudgetService;

        $service->setBudget($user, now(), 1000);
        $service->setBudget($user, now(), 2500);

        $this->assertSame(1, Budget::count());
        $this->assertSame('2500.00', Budget::first()->amount);
    }
}
