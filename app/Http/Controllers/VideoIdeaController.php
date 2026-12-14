<?php

namespace App\Http\Controllers;

use App\Http\Requests\VideoIdeaRequest;
use App\Models\VideoIdea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoIdeaController extends Controller
{
    public function index(Request $request): View
    {
        $ideas = VideoIdea::ownedBy($request->user())
            ->with('category')
            ->when($request->filled('channel'), fn ($query) => $query->where('channel', $request->string('channel')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->orderByRaw("case status when 'filming' then 0 when 'script' then 1 when 'idea' then 2 else 3 end")
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('ideas.index', [
            'ideas' => $ideas,
            'channels' => VideoIdea::ownedBy($request->user())->distinct()->orderBy('channel')->pluck('channel'),
            'counts' => VideoIdea::ownedBy($request->user())
                ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function create(): View
    {
        return view('ideas.create', [
            'idea' => new VideoIdea(['status' => 'idea']),
            'categories' => $this->categories(),
            'channels' => VideoIdea::ownedBy(auth()->user())->distinct()->orderBy('channel')->pluck('channel'),
        ]);
    }

    public function store(VideoIdeaRequest $request): RedirectResponse
    {
        VideoIdea::create($request->validated());

        return redirect()->route('ideas.index')->with('status', 'تم حفظ الفكرة.');
    }

    public function edit(VideoIdea $idea): View
    {
        $this->authorize('update', $idea);

        return view('ideas.edit', [
            'idea' => $idea,
            'categories' => $this->categories(),
            'channels' => VideoIdea::ownedBy(auth()->user())->distinct()->orderBy('channel')->pluck('channel'),
        ]);
    }

    public function update(VideoIdeaRequest $request, VideoIdea $idea): RedirectResponse
    {
        $this->authorize('update', $idea);
        $idea->update($request->validated());

        return redirect()->route('ideas.index')->with('status', 'تم تحديث الفكرة.');
    }

    public function destroy(VideoIdea $idea): RedirectResponse
    {
        $this->authorize('delete', $idea);
        $idea->delete();

        return redirect()->route('ideas.index')->with('status', 'تم حذف الفكرة.');
    }
}
