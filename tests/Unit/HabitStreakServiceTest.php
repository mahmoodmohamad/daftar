<?php

namespace Tests\Unit;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use App\Services\HabitStreakService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class HabitStreakServiceTest extends TestCase
{
    use RefreshDatabase;

    private function habitWithDays(User $user, array $days): Habit
    {
        $habit = Habit::create(['user_id' => $user->id, 'name' => 'قراءة', 'target_per_week' => 7]);

        foreach ($days as $daysAgo) {
            HabitLog::create([
                'habit_id' => $habit->id,
                'user_id' => $user->id,
                'done_on' => Carbon::today()->subDays($daysAgo)->toDateString(),
            ]);
        }

        return $habit;
    }

    public function test_it_counts_a_streak_that_ends_today(): void
    {
        $habit = $this->habitWithDays(User::factory()->create(), [0, 1, 2]);

        $this->assertSame(3, (new HabitStreakService)->currentStreak($habit));
    }

    public function test_a_missing_today_still_keeps_yesterdays_streak(): void
    {
        $habit = $this->habitWithDays(User::factory()->create(), [1, 2, 3]);

        $this->assertSame(3, (new HabitStreakService)->currentStreak($habit));
    }

    public function test_a_gap_resets_the_streak(): void
    {
        $habit = $this->habitWithDays(User::factory()->create(), [0, 2, 3]);

        $this->assertSame(1, (new HabitStreakService)->currentStreak($habit));
    }

    public function test_it_finds_the_longest_streak(): void
    {
        $habit = $this->habitWithDays(User::factory()->create(), [10, 9, 8, 7, 5, 4]);

        $this->assertSame(4, (new HabitStreakService)->longestStreak($habit));
    }

    public function test_weekly_progress_counts_this_week_only(): void
    {
        $user = User::factory()->create();
        $habit = $this->habitWithDays($user, [0, 1]);
        $habit->forceFill(['target_per_week' => 4])->save();

        $progress = (new HabitStreakService)->weekProgress($habit);

        $this->assertSame(4, $progress['target']);
        $this->assertGreaterThanOrEqual(1, $progress['done']);
        $this->assertLessThanOrEqual(100, $progress['percent']);
    }

    public function test_toggling_twice_returns_to_empty(): void
    {
        $user = User::factory()->create();
        $habit = $this->habitWithDays($user, []);
        $service = new HabitStreakService;

        $this->assertTrue($service->toggle($habit));
        $this->assertFalse($service->toggle($habit));
        $this->assertSame(0, $habit->logs()->count());
    }
}
