@php($editing = $book->exists)

<form method="POST"
      action="{{ $editing ? route('books.update', $book) : route('books.store') }}"
      class="space-y-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="title" label="اسم الكتاب">
            <x-input name="title" :value="$book->title" required autofocus />
        </x-field>

        <x-field name="author" label="المؤلف">
            <x-input name="author" :value="$book->author" />
        </x-field>

        <x-field name="status" label="الحالة">
            <x-select name="status" :options="\App\Models\Book::STATUSES" :selected="$book->status ?? 'want'" />
        </x-field>

        <x-field name="category_id" label="التصنيف">
            <x-select name="category_id" :options="$categories->pluck('name', 'id')->all()"
                      :selected="$book->category_id" placeholder="بدون تصنيف" />
        </x-field>

        <x-field name="total_pages" label="عدد الصفحات">
            <x-input name="total_pages" type="number" min="1" :value="$book->total_pages" />
        </x-field>

        <x-field name="current_page" label="واقف عند صفحة">
            <x-input name="current_page" type="number" min="0" :value="$book->current_page ?? 0" />
        </x-field>

        <x-field name="started_at" label="بدأت إمتى">
            <x-input name="started_at" type="date" :value="optional($book->started_at)->toDateString()" />
        </x-field>

        <x-field name="finished_at" label="خلصت إمتى">
            <x-input name="finished_at" type="date" :value="optional($book->finished_at)->toDateString()" />
        </x-field>

        <x-field name="rating" label="تقييمك" hint="من ١ لـ٥">
            <x-input name="rating" type="number" min="1" max="5" :value="$book->rating" />
        </x-field>
    </div>

    <x-field name="notes" label="ملاحظات">
        <x-textarea name="notes" :value="$book->notes" rows="3" />
    </x-field>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="btn-primary">{{ $editing ? 'حفظ التعديل' : 'أضف الكتاب' }}</button>
        <a href="{{ route('books.index') }}" class="btn-ghost">رجوع</a>
    </div>
</form>
