@extends('layouts.app')

@section('title', 'كل الأقسام')

@section('content')
    @php
        $sections = [
            ['route' => 'expenses.index', 'label' => 'مصروفات', 'icon' => 'wallet', 'hint' => 'سجّل كل مليم'],
            ['route' => 'budgets.index', 'label' => 'الميزانية', 'icon' => 'chart', 'hint' => 'حدد سقف الشهر'],
            ['route' => 'household.index', 'label' => 'طلبات البيت', 'icon' => 'basket', 'hint' => 'مطلوب لحد ما يتشترى'],
            ['route' => 'reminders.index', 'label' => 'تذكيرات', 'icon' => 'bell', 'hint' => 'متنساش حاجة'],
            ['route' => 'notes.index', 'label' => 'ملاحظات', 'icon' => 'note', 'hint' => 'أي فكرة قبل ما تطير'],
            ['route' => 'books.index', 'label' => 'كتب', 'icon' => 'book', 'hint' => 'اللي عايز تقراه'],
            ['route' => 'ideas.index', 'label' => 'أفكار فيديو', 'icon' => 'video', 'hint' => 'لكل قناة وحالة'],
            ['route' => 'applications.index', 'label' => 'تقديمات وظائف', 'icon' => 'briefcase', 'hint' => 'راحوا فين؟'],
            ['route' => 'habits.index', 'label' => 'عادات', 'icon' => 'fire', 'hint' => 'سلسلة الأيام'],
            ['route' => 'subscriptions.index', 'label' => 'اشتراكات', 'icon' => 'card', 'hint' => 'بتتجدد إمتى'],
            ['route' => 'categories.index', 'label' => 'تصنيفات', 'icon' => 'tag', 'hint' => 'اللي بيربط كل حاجة'],
        ];
    @endphp

    <x-page-header title="كل الأقسام" subtitle="كل حاجة في دفتر، من مكان واحد." />

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($sections as $section)
            <a href="{{ route($section['route']) }}" class="card flex items-center gap-3 transition hover:ring-brand-300">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-700">
                    <x-icon :name="$section['icon']" class="h-5 w-5" />
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-stone-800">{{ $section['label'] }}</span>
                    <span class="block truncate text-xs text-stone-500">{{ $section['hint'] }}</span>
                </span>
            </a>
        @endforeach
    </div>

    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf
        <button type="submit" class="btn-ghost w-full">تسجيل الخروج</button>
    </form>
@endsection
