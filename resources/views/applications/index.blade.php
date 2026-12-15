@extends('layouts.app')

@section('title', 'تقديمات الوظائف')

@section('content')
    <x-page-header title="تقديمات الوظائف" :subtitle="'إجمالي: '.array_sum($counts->all()).' تقديم'">
        <x-slot:actions>
            <a href="{{ route('applications.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> تقديم جديد
            </a>
        </x-slot:actions>
    </x-page-header>

    @if ($followUps->isNotEmpty())
        <div class="mb-4 rounded-2xl bg-amber-50 p-4 ring-1 ring-amber-200">
            <p class="mb-2 text-sm font-semibold text-amber-800">محتاج متابعة</p>
            <ul class="space-y-1 text-sm text-amber-900">
                @foreach ($followUps as $item)
                    <li class="flex items-center justify-between gap-2">
                        <span>{{ $item->company }} — {{ $item->role }}</span>
                        <a href="{{ route('applications.edit', $item) }}" class="text-xs font-semibold underline">
                            {{ $item->follow_up_at->translatedFormat('j M') }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-4 flex flex-wrap items-center gap-2">
        <a href="{{ route('applications.index') }}" @class(['chip', 'bg-brand-700 text-white' => ! request('status'), 'bg-white text-stone-600 ring-1 ring-stone-200' => (bool) request('status')])>الكل</a>
        @foreach (\App\Models\JobApplication::STATUSES as $key => $label)
            <a href="{{ route('applications.index', ['status' => $key]) }}"
               @class(['chip', 'bg-brand-700 text-white' => request('status') === $key, 'bg-white text-stone-600 ring-1 ring-stone-200' => request('status') !== $key])>
                {{ $label }} ({{ $counts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    @if ($applications->isEmpty())
        <x-empty title="مفيش تقديمات مسجلة" hint="سجّل كل تقديم، عشان تعرف مين رد ومين سكت." icon="briefcase" />
    @else
        <div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-stone-200/70">
            <table class="min-w-full divide-y divide-stone-100 text-sm">
                <thead class="bg-stone-50 text-xs text-stone-500">
                    <tr>
                        <th class="px-4 py-2.5 text-start font-medium">الشركة</th>
                        <th class="px-4 py-2.5 text-start font-medium">الوظيفة</th>
                        <th class="px-4 py-2.5 text-start font-medium">قدمت</th>
                        <th class="px-4 py-2.5 text-start font-medium">الحالة</th>
                        <th class="px-4 py-2.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($applications as $application)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-4 py-2.5 font-medium text-stone-800">{{ $application->company }}</td>
                            <td class="px-4 py-2.5 text-stone-600">
                                <a href="{{ route('applications.edit', $application) }}" class="hover:text-brand-700">{{ $application->role }}</a>
                            </td>
                            <td class="px-4 py-2.5 text-stone-600">{{ optional($application->applied_at)->translatedFormat('j M') ?? '—' }}</td>
                            <td class="px-4 py-2.5">
                                <x-status :value="$application->status" :map="\App\Models\JobApplication::STATUSES" :tones="['offer' => 'bg-emerald-50 text-emerald-700', 'interview' => 'bg-amber-50 text-amber-700', 'rejected' => 'bg-red-50 text-red-700', 'screening' => 'bg-sky-50 text-sky-700', 'applied' => 'bg-stone-100 text-stone-600', 'withdrawn' => 'bg-stone-100 text-stone-500']" />
                            </td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($application->url)
                                        <a href="{{ $application->url }}" target="_blank" rel="noopener" class="text-xs font-semibold text-brand-700 hover:underline">الإعلان</a>
                                    @endif
                                    <x-row-actions :edit="route('applications.edit', $application)" :destroy="route('applications.destroy', $application)" label="التقديم" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $applications->links() }}</div>
    @endif
@endsection
