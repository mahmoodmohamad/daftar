@php($editing = $note->exists)

<form method="POST"
      action="{{ $editing ? route('notes.update', $note) : route('notes.store') }}"
      class="space-y-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <x-field name="title" label="العنوان">
        <x-input name="title" :value="$note->title" required autofocus />
    </x-field>

    <x-field name="body" label="الملاحظة">
        <x-textarea name="body" :value="$note->body" rows="8" />
    </x-field>

    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="category_id" label="التصنيف">
            <x-select name="category_id" :options="$categories->pluck('name', 'id')->all()"
                      :selected="$note->category_id" placeholder="بدون تصنيف" />
        </x-field>

        <label class="flex items-center gap-2 self-end pb-2 text-sm text-stone-600">
            <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $note->is_pinned))
                   class="h-4 w-4 rounded border-stone-300 text-brand-700 focus:ring-brand-600">
            ثبّتها في الأول
        </label>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="btn-primary">{{ $editing ? 'حفظ التعديل' : 'احفظ الملاحظة' }}</button>
        <a href="{{ route('notes.index') }}" class="btn-ghost">رجوع</a>
    </div>
</form>
