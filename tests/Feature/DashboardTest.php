<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\Habit;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_dashboard_renders_for_a_signed_in_user(): void
    {
        $user = User::factory()->create(['name' => 'محمود']);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('محمود')
            ->assertSee('مصروف الشهر');
    }

    public function test_the_dashboard_shows_the_month_spending_against_the_budget(): void
    {
        $user = User::factory()->create();

        Budget::create([
            'user_id' => $user->id,
            'month' => now()->startOfMonth()->toDateString(),
            'amount' => 2000,
        ]);

        Expense::create([
            'user_id' => $user->id,
            'title' => 'مصروف الشهر',
            'amount' => 500,
            'spent_at' => now()->toDateString(),
        ]);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('500.00')
            ->assertSee('1,500.00');
    }

    public function test_upcoming_reminders_and_habits_are_visible(): void
    {
        $user = User::factory()->create();

        Reminder::create([
            'user_id' => $user->id,
            'title' => 'تذكير قريب',
            'remind_at' => now()->addHours(4),
        ]);

        Habit::create(['user_id' => $user->id, 'name' => 'عادة الصبح', 'target_per_week' => 7]);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('تذكير قريب')
            ->assertSee('عادة الصبح');
    }

    public function test_the_root_url_sends_a_guest_to_login(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
