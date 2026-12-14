<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $notes = Note::ownedBy($request->user())
            ->with('category')
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($inner) => $inner
                ->where('title', 'like', '%'.$request->string('q').'%')
                ->orWhere('body', 'like', '%'.$request->string('q').'%')))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->pinnedFirst()
            ->paginate(12)
            ->withQueryString();

        return view('notes.index', [
            'notes' => $notes,
            'categories' => $this->categories(),
        ]);
    }

    public function create(): View
    {
        return view('notes.create', [
            'note' => new Note,
            'categories' => $this->categories(),
        ]);
    }

    public function store(NoteRequest $request): RedirectResponse
    {
        Note::create($request->validated());

        return redirect()->route('notes.index')->with('status', 'تم حفظ الملاحظة.');
    }

    public function edit(Note $note): View
    {
        $this->authorize('update', $note);

        return view('notes.edit', [
            'note' => $note,
            'categories' => $this->categories(),
        ]);
    }

    public function update(NoteRequest $request, Note $note): RedirectResponse
    {
        $this->authorize('update', $note);
        $note->update($request->validated());

        return redirect()->route('notes.index')->with('status', 'تم تحديث الملاحظة.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $this->authorize('delete', $note);
        $note->delete();

        return redirect()->route('notes.index')->with('status', 'تم حذف الملاحظة.');
    }
}
