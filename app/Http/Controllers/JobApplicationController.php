<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobApplicationRequest;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = JobApplication::ownedBy($request->user())
            ->with('category')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($inner) => $inner
                ->where('company', 'like', '%'.$request->string('q').'%')
                ->orWhere('role', 'like', '%'.$request->string('q').'%')))
            ->orderByDesc('applied_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('applications.index', [
            'applications' => $applications,
            'counts' => JobApplication::ownedBy($request->user())
                ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'followUps' => JobApplication::ownedBy($request->user())
                ->whereNotNull('follow_up_at')
                ->whereDate('follow_up_at', '<=', now()->addDays(3)->toDateString())
                ->whereNotIn('status', ['rejected', 'withdrawn'])
                ->orderBy('follow_up_at')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('applications.create', [
            'application' => new JobApplication(['status' => 'applied', 'applied_at' => now()]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(JobApplicationRequest $request): RedirectResponse
    {
        JobApplication::create($request->validated());

        return redirect()->route('applications.index')->with('status', 'تم تسجيل التقديم.');
    }

    public function edit(JobApplication $application): View
    {
        $this->authorize('update', $application);

        return view('applications.edit', [
            'application' => $application,
            'categories' => $this->categories(),
        ]);
    }

    public function update(JobApplicationRequest $request, JobApplication $application): RedirectResponse
    {
        $this->authorize('update', $application);
        $application->update($request->validated());

        return redirect()->route('applications.index')->with('status', 'تم تحديث التقديم.');
    }

    public function destroy(JobApplication $application): RedirectResponse
    {
        $this->authorize('delete', $application);
        $application->delete();

        return redirect()->route('applications.index')->with('status', 'تم حذف التقديم.');
    }
}
