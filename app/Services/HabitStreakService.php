<?php

namespace App\Services;

use App\Models\Habit;
use App\Models\HabitLog;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class HabitStreakService
{
    /** Consecutive days ending today (or yesterday, if today is still open). */
    public function currentStreak(Habit $habit, ?CarbonInterface $today = null): int
    {
        $today = $today ? Carbon::parse($today)->startOfDay() : now()->startOfDay();
        $done = $this->doneDates($habit);

        $cursor = $done->contains($today->toDateString())
            ? $today->copy()
            : $today->copy()->subDay();

        $streak = 0;

        while ($done->contains($cursor->toDateString())) {
            $streak++;
            $cursor->subDay();
        }

        return $streak;
    }

    public function longestStreak(Habit $habit): int
    {
        $dates = $this->doneDates($habit)->sort()->values();
        $longest = 0;
        $run = 0;
        $previous = null;

        foreach ($dates as $date) {
            $current = Carbon::parse($date);

            $run = $previous && $previous->copy()->addDay()->isSameDay($current) ? $run + 1 : 1;
            $longest = max($longest, $run);
            $previous = $current;
        }

        return $longest;
    }

    /** @return array{done: int, target: int, percent: int} */
    public function weekProgress(Habit $habit, ?CarbonInterface $today = null): array
    {
        $today = $today ? Carbon::parse($today) : now();
        $start = $today->copy()->startOfWeek(Carbon::SATURDAY)->startOfDay();
        $end = $today->copy()->endOfDay();

        $done = (int) $habit->logs()
            ->whereBetween('done_on', [$start->toDateString(), $end->toDateString()])
            ->count();

        $target = max(1, (int) $habit->target_per_week);

        return [
            'done' => $done,
            'target' => $target,
            'percent' => (int) min(100, round($done / $target * 100)),
        ];
    }

    /** Marks today done, or removes the mark when it already exists. */
    public function toggle(Habit $habit, ?CarbonInterface $day = null): bool
    {
        $date = ($day ? Carbon::parse($day) : now())->toDateString();

        $existing = $habit->logs()->whereDate('done_on', $date)->first();

        if ($existing) {
            $existing->delete();

            return false;
        }

        HabitLog::create([
            'habit_id' => $habit->getKey(),
            'user_id' => $habit->user_id,
            'done_on' => $date,
        ]);

        return true;
    }

    /** @return Collection<int, string> */
    private function doneDates(Habit $habit): Collection
    {
        return $habit->logs()->pluck('done_on')
            ->map(fn ($date) => Carbon::parse($date)->toDateString());
    }
}
