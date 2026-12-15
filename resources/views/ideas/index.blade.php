@extends('layouts.app')

@section('title', 'أفكار الفيديوهات')

@section('content')
    <x-page-header title="بنك أفكار الفيديوهات" subtitle="لكل قناة، ومن الفكرة للنشر.">
        <x-slot:actions>
            <a href="{{ route('ideas.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> فكرة جديدة
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 flex flex-wrap items-center gap-2">
        <a href="{{ route('ideas.index') }}" @class(['chip', 'bg-brand-700 text-white' => ! request('status'), 'bg-white text-stone-600 ring-1 ring-stone-200' => (bool) request('status')])>الكل</a>
        @foreach (\App\Models\VideoIdea::STATUSES as $key => $label)
            <a href="{{ route('ideas.index', ['status' => $key]) }}"
               @class(['chip', 'bg-brand-700 text-white' => request('status') === $key, 'bg-white text-stone-600 ring-1 ring-stone-200' => request('status') !== $key])>
                {{ $label }} ({{ $counts[$key] ?? 0 }})
            </a>
        @endforeach

        @if ($channels->isNotEmpty())
            <form method="GET" class="ms-auto">
                <select name="channel" class="field-input py-1.5 text-xs" onchange="this.form.submit()">
                    <option value="">كل القنوات</option>
                    @foreach ($channels as $channel)
                        <option value="{{ $channel }}" @selected(request('channel') === $channel)>{{ $channel }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    @if ($ideas->isEmpty())
        <x-empty title="مفيش أفكار" hint="سجّل الفكرة أول ما تيجي، مش لما تحتاجها." icon="video" />
    @else
        <div class="space-y-2">
            @foreach ($ideas as $idea)
                <div class="card flex flex-wrap items-center gap-3 py-3">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('ideas.edit', $idea) }}" class="block truncate text-sm font-semibold text-stone-800 hover:text-brand-700">{{ $idea->title }}</a>
                        <p class="truncate text-xs text-stone-500">
                            {{ $idea->channel }}
                            @if ($idea->hook) · {{ $idea->hook }} @endif
                            @if ($idea->planned_for) · مخطط {{ $idea->planned_for->translatedFormat('j M') }} @endif
                        </p>
                    </div>

                    <x-status :value="$idea->status" :map="\App\Models\VideoIdea::STATUSES" :tones="['published' => 'bg-emerald-50 text-emerald-700', 'filming' => 'bg-amber-50 text-amber-700', 'script' => 'bg-sky-50 text-sky-700', 'idea' => 'bg-stone-100 text-stone-600']" />

                    @if ($idea->published_url)
                        <a href="{{ $idea->published_url }}" target="_blank" rel="noopener" class="text-xs font-semibold text-brand-700 hover:underline">الفيديو</a>
                    @endif

                    <x-row-actions :edit="route('ideas.edit', $idea)" :destroy="route('ideas.destroy', $idea)" label="الفكرة" />
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $ideas->links() }}</div>
    @endif
@endsection
