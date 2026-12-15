@php
    $links = [
        ['route' => 'dashboard', 'label' => 'الرئيسية', 'icon' => 'home'],
        ['route' => 'expenses.index', 'label' => 'مصروفات', 'icon' => 'wallet'],
        ['route' => 'household.index', 'label' => 'طلبات البيت', 'icon' => 'basket'],
        ['route' => 'reminders.index', 'label' => 'تذكيرات', 'icon' => 'bell'],
        ['route' => 'notes.index', 'label' => 'ملاحظات', 'icon' => 'note'],
        ['route' => 'books.index', 'label' => 'كتب', 'icon' => 'book'],
        ['route' => 'ideas.index', 'label' => 'أفكار فيديو', 'icon' => 'video'],
        ['route' => 'applications.index', 'label' => 'تقديمات وظائف', 'icon' => 'briefcase'],
        ['route' => 'habits.index', 'label' => 'عادات', 'icon' => 'fire'],
        ['route' => 'subscriptions.index', 'label' => 'اشتراكات', 'icon' => 'card'],
        ['route' => 'reports.index', 'label' => 'تقارير', 'icon' => 'chart'],
        ['route' => 'budgets.index', 'label' => 'الميزانية', 'icon' => 'chart'],
        ['route' => 'categories.index', 'label' => 'تصنيفات', 'icon' => 'tag'],
        ['route' => 'projects.index', 'label' => 'المشاريع', 'icon' => 'briefcase'],
        ['route' => 'account.edit', 'label' => 'الحساب', 'icon' => 'card'],
    ];

    if (auth()->check() && auth()->user()->isAdmin()) {
        $links[] = ['route' => 'users.index', 'label' => 'المستخدمين', 'icon' => 'grid'];
    }

    $isActive = fn (string $route) => request()->routeIs($route) || request()->routeIs(str_replace('.index', '.*', $route));
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f766e">
    <meta name="description" content="دفتر — مساحة واحدة لمصروفاتك وملاحظاتك وتذكيراتك وكل تفاصيل يومك.">
    <title>@yield('title', $title ?? 'دفتر') — دفتر</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon-192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="دفتر">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800 antialiased">
<div class="mx-auto flex min-h-screen w-full max-w-[1500px]">
    <aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col border-e border-stone-200 bg-white px-4 py-6 lg:flex">
        <a href="{{ route('dashboard') }}" class="mb-6 flex items-center gap-2 px-2">
            <span class="grid h-10 w-10 place-items-center rounded-2xl bg-brand-700 text-lg font-black text-white">د</span>
            <span>
                <span class="block text-lg font-bold text-stone-900">دفتر</span>
                <span class="block text-xs text-stone-500">كل حاجة في مكان واحد</span>
            </span>
        </a>

        <nav class="flex-1 space-y-1 overflow-y-auto pe-1">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   @class([
                       'flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition',
                       'bg-brand-50 text-brand-800' => $isActive($link['route']),
                       'text-stone-600 hover:bg-stone-100' => ! $isActive($link['route']),
                   ])>
                    <x-icon :name="$link['icon']" class="h-5 w-5 shrink-0" />
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="mt-4 border-t border-stone-200 pt-4">
            <p class="px-2 text-sm font-semibold text-stone-800">{{ auth()->user()->name }}</p>
            <p class="px-2 text-xs text-stone-500">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn-ghost w-full">تسجيل الخروج</button>
            </form>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 border-b border-stone-200 bg-stone-100/90 backdrop-blur">
            <div class="flex items-center gap-3 px-4 py-3">
                <a href="{{ route('dashboard') }}" class="grid h-9 w-9 place-items-center rounded-xl bg-brand-700 text-sm font-black text-white lg:hidden">د</a>

                <form method="GET" action="{{ route('search') }}" class="relative min-w-0 flex-1">
                    <span class="pointer-events-none absolute inset-y-0 start-3 grid place-items-center text-stone-400">
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    <input type="search" name="q" value="{{ request('q') }}"
                           placeholder="دوّر في كل حاجة…"
                           class="field-input ps-9" />
                </form>

                <a href="{{ route('more') }}" class="btn-ghost lg:hidden" aria-label="كل الأقسام">
                    <x-icon name="grid" class="h-5 w-5" />
                </a>
            </div>
        </header>

        <main class="flex-1 px-4 pb-28 pt-5 lg:pb-10">
            @if (session('status'))
                <div class="mb-4 rounded-xl bg-brand-50 px-4 py-3 text-sm font-medium text-brand-800 ring-1 ring-brand-200">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-700 ring-1 ring-red-200">
                    في حاجة محتاجة تصحيح تحت في الفورم.
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<nav class="fixed inset-x-0 bottom-0 z-30 border-t border-stone-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden">
    <div class="grid grid-cols-5">
        @foreach (array_slice($links, 0, 4) as $link)
            <a href="{{ route($link['route']) }}"
               @class([
                   'flex flex-col items-center gap-1 py-2.5 text-[11px] font-medium',
                   'text-brand-700' => $isActive($link['route']),
                   'text-stone-500' => ! $isActive($link['route']),
               ])>
                <x-icon :name="$link['icon']" class="h-5 w-5" />
                {{ $link['label'] }}
            </a>
        @endforeach
        <a href="{{ route('more') }}"
           @class([
               'flex flex-col items-center gap-1 py-2.5 text-[11px] font-medium',
               'text-brand-700' => request()->routeIs('more'),
               'text-stone-500' => ! request()->routeIs('more'),
           ])>
            <x-icon name="grid" class="h-5 w-5" />
            المزيد
        </a>
    </div>
</nav>
</body>
</html>
