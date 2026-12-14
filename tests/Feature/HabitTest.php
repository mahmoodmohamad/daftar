<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_habits_screen_renders(): void
    {
        $user = User::factory()->create();
        Habit::create(['user_id' => $user->id, 'name' => 'قراءة', 'target_per_week' => 7]);

        $this->actingAs($user)->get('/habits')->assertOk()->assertSee('قراءة');
    }

    public function test_a_habit_can_be_created(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/habits', [
            'name' => 'رياضة',
            'target_per_week' => 4,
            'is_active' => '1',
        ])->assertRedirect(route('habits.index'));

        $this->assertDatabaseHas('habits', ['user_id' => $user->id, 'name' => 'رياضة', 'target_per_week' => 4]);
    }

    public function test_the_weekly_target_must_be_between_one_and_seven(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/habits', ['name' => 'رياضة', 'target_per_week' => 9])
            ->assertSessionHasErrors('target_per_week');
    }

    public function test_toggling_a_habit_records_today_once(): void
    {
        $user = User::factory()->create();
        $habit = Habit::create(['user_id' => $user->id, 'name' => 'قراءة', 'target_per_week' => 7]);

        $this->actingAs($user)->post("/habits/{$habit->id}/toggle")->assertRedirect();
        $this->assertDatabaseCount('habit_logs', 1);

        $this->actingAs($user)->post("/habits/{$habit->id}/toggle")->assertRedirect();
        $this->assertDatabaseCount('habit_logs', 0);
    }

    public function test_another_users_habit_cannot_be_toggled(): void
    {
        $user = User::factory()->create();
        $habit = Habit::create([
            'user_id' => User::factory()->create()->id,
            'name' => 'ملك غيري',
            'target_per_week' => 7,
        ]);

        $this->actingAs($user)->post("/habits/{$habit->id}/toggle")->assertForbidden();
        $this->assertDatabaseCount('habit_logs', 0);
    }

    public function test_deleting_a_habit_removes_its_logs(): void
    {
        $user = User::factory()->create();
        $habit = Habit::create(['user_id' => $user->id, 'name' => 'قراءة', 'target_per_week' => 7]);

        $this->actingAs($user)->post("/habits/{$habit->id}/toggle");

        $this->actingAs($user)->delete("/habits/{$habit->id}")->assertRedirect(route('habits.index'));

        $this->assertDatabaseCount('habit_logs', 0);
    }
}
