@php($editing = $idea->exists)

<form method="POST"
      action="{{ $editing ? route('ideas.update', $idea) : route('ideas.store') }}"
      class="space-y-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="title" label="الفكرة">
            <x-input name="title" :value="$idea->title" required autofocus />
        </x-field>

        <x-field name="channel" label="القناة">
            <x-input name="channel" :value="$idea->channel" list="channels" required placeholder="مثال: ألف ومضة" />
            <datalist id="channels">
                @foreach ($channels as $channel)
                    <option value="{{ $channel }}"></option>
                @endforeach
            </datalist>
        </x-field>

        <x-field name="status" label="الحالة">
            <x-select name="status" :options="\App\Models\VideoIdea::STATUSES" :selected="$idea->status ?? 'idea'" />
        </x-field>

        <x-field name="planned_for" label="مخطط تنزل إمتى">
            <x-input name="planned_for" type="date" :value="optional($idea->planned_for)->toDateString()" />
        </x-field>

        <x-field name="category_id" label="التصنيف">
            <x-select name="category_id" :options="$categories->pluck('name', 'id')->all()"
                      :selected="$idea->category_id" placeholder="بدون تصنيف" />
        </x-field>

        <x-field name="published_url" label="لينك الفيديو بعد النشر">
            <x-input name="published_url" :value="$idea->published_url" placeholder="https://…" />
        </x-field>
    </div>

    <x-field name="hook" label="الجملة الافتتاحية" hint="أول ٣ ثواني اللي بتوقف السكرول.">
        <x-input name="hook" :value="$idea->hook" />
    </x-field>

    <x-field name="notes" label="ملاحظات وسكريبت">
        <x-textarea name="notes" :value="$idea->notes" rows="4" />
    </x-field>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="btn-primary">{{ $editing ? 'حفظ التعديل' : 'احفظ الفكرة' }}</button>
        <a href="{{ route('ideas.index') }}" class="btn-ghost">رجوع</a>
    </div>
</form>
