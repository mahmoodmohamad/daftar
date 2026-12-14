<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $books = Book::ownedBy($request->user())
            ->with('category')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($inner) => $inner
                ->where('title', 'like', '%'.$request->string('q').'%')
                ->orWhere('author', 'like', '%'.$request->string('q').'%')))
            ->orderByRaw("case status when 'reading' then 0 when 'want' then 1 when 'paused' then 2 else 3 end")
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'counts' => Book::ownedBy($request->user())
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }

    public function create(): View
    {
        return view('books.create', [
            'book' => new Book(['status' => 'want']),
            'categories' => $this->categories(),
        ]);
    }

    public function store(BookRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (($data['status'] ?? null) === 'reading' && empty($data['started_at'])) {
            $data['started_at'] = now()->toDateString();
        }

        if (($data['status'] ?? null) === 'finished' && empty($data['finished_at'])) {
            $data['finished_at'] = now()->toDateString();
        }

        Book::create($data);

        return redirect()->route('books.index')->with('status', 'تم إضافة الكتاب.');
    }

    public function edit(Book $book): View
    {
        $this->authorize('update', $book);

        return view('books.edit', [
            'book' => $book,
            'categories' => $this->categories(),
        ]);
    }

    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        $this->authorize('update', $book);

        $data = $request->validated();

        if (($data['status'] ?? null) === 'finished' && empty($book->finished_at)) {
            $data['finished_at'] = now()->toDateString();
        }

        $book->update($data);

        return redirect()->route('books.index')->with('status', 'تم تحديث الكتاب.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $this->authorize('delete', $book);
        $book->delete();

        return redirect()->route('books.index')->with('status', 'تم حذف الكتاب.');
    }
}
