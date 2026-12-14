<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReminderRequest;
use App\Models\Reminder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReminderController extends Controller
{
    public function index(Request $request): View
    {
        $base = Reminder::ownedBy($request->user())->with('category');

        $pending = (clone $base)->pending()->orderBy('remind_at')->get();
        $done = (clone $base)->where('is_done', true)->orderByDesc('completed_at')->limit(20)->get();

        return view('reminders.index', [
            'pending' => $pending,
            'done' => $done,
            'categories' => $this->categories(),
        ]);
    }

    public function create(): View
    {
        return view('reminders.create', [
            'reminder' => new Reminder(['remind_at' => now()->addDay()->startOfHour(), 'priority' => 'normal']),
            'categories' => $this->categories(),
        ]);
    }

    public function store(ReminderRequest $request): RedirectResponse
    {
        Reminder::create($request->validated());

        return redirect()->route('reminders.index')->with('status', 'تم حفظ التذكير.');
    }

    public function edit(Reminder $reminder): View
    {
        $this->authorize('update', $reminder);

        return view('reminders.edit', [
            'reminder' => $reminder,
            'categories' => $this->categories(),
        ]);
    }

    public function update(ReminderRequest $request, Reminder $reminder): RedirectResponse
    {
        $this->authorize('update', $reminder);
        $reminder->update($request->validated());

        return redirect()->route('reminders.index')->with('status', 'تم تحديث التذكير.');
    }

    public function destroy(Reminder $reminder): RedirectResponse
    {
        $this->authorize('delete', $reminder);
        $reminder->delete();

        return redirect()->route('reminders.index')->with('status', 'تم حذف التذكير.');
    }

    /** Marks a reminder done, or opens it again. */
    public function toggle(Reminder $reminder): RedirectResponse
    {
        $this->authorize('update', $reminder);

        $done = ! $reminder->is_done;

        $reminder->forceFill([
            'is_done' => $done,
            'completed_at' => $done ? now() : null,
        ])->save();

        return back()->with('status', $done ? 'تم إنهاء التذكير.' : 'تم إرجاع التذكير.');
    }
}
