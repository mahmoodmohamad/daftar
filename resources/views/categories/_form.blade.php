@php($editing = $category->exists)

<form method="POST"
      action="{{ $editing ? route('categories.update', $category) : route('categories.store') }}"
      class="space-y-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="name" label="اسم التصنيف">
            <x-input name="name" :value="$category->name" required autofocus placeholder="مثال: البيت" />
        </x-field>

        <x-field name="color" label="اللون">
            <x-select name="color" :options="$colors" :selected="$category->color" />
        </x-field>

        <x-field name="icon" label="أيقونة" hint="اختياري، اسم قصير للتمييز.">
            <x-input name="icon" :value="$category->icon" />
        </x-field>

        <x-field name="sort_order" label="الترتيب">
            <x-input name="sort_order" type="number" min="0" :value="$category->sort_order ?? 0" />
        </x-field>
    </div>

    <x-field name="description" label="وصف قصير">
        <x-input name="description" :value="$category->description" />
    </x-field>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="btn-primary">{{ $editing ? 'حفظ التعديل' : 'أضف التصنيف' }}</button>
        <a href="{{ route('categories.index') }}" class="btn-ghost">رجوع</a>
    </div>
</form>
