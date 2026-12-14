<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitRequest;
use App\Models\Habit;
use App\Services\HabitStreakService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HabitController extends Controller
{
    public function __construct(private readonly HabitStreakService $streaks) {}

    public function index(Request $request): View
    {
        $habits = Habit::ownedBy($request->user())
            ->with('logs')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get()
            ->map(fn (Habit $habit) => [
                'habit' => $habit,
                'streak' => $this->streaks->currentStreak($habit),
                'longest' => $this->streaks->longestStreak($habit),
                'week' => $this->streaks->weekProgress($habit),
                'done_today' => $habit->doneOn(now()),
                'last7' => collect(range(6, 0))->map(fn (int $days) => [
                    'date' => now()->subDays($days),
                    'done' => $habit->doneOn(now()->subDays($days)),
                ]),
            ]);

        return view('habits.index', ['habits' => $habits]);
    }

    public function create(): View
    {
        return view('habits.create', ['habit' => new Habit(['target_per_week' => 7, 'color' => '#0f766e'])]);
    }

    public function store(HabitRequest $request): RedirectResponse
    {
        Habit::create($request->validated());

        return redirect()->route('habits.index')->with('status', 'تم إضافة العادة.');
    }

    public function edit(Habit $habit): View
    {
        $this->authorize('update', $habit);

        return view('habits.edit', ['habit' => $habit]);
    }

    public function update(HabitRequest $request, Habit $habit): RedirectResponse
    {
        $this->authorize('update', $habit);
        $habit->update($request->validated());

        return redirect()->route('habits.index')->with('status', 'تم تحديث العادة.');
    }

    public function destroy(Habit $habit): RedirectResponse
    {
        $this->authorize('delete', $habit);
        $habit->delete();

        return redirect()->route('habits.index')->with('status', 'تم حذف العادة.');
    }

    /** Ticks today's box for a habit, or unticks it. */
    public function toggle(Habit $habit): RedirectResponse
    {
        $this->authorize('update', $habit);

        $done = $this->streaks->toggle($habit);

        return back()->with('status', $done ? 'تمام، اتسجلت النهاردة.' : 'اتشالت علامة النهاردة.');
    }
}
