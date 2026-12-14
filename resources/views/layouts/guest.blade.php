<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f766e">
    <title>@yield('title', 'دخول') — دفتر</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon-192.png" sizes="192x192">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-stone-100 px-4 py-10 text-stone-800 antialiased">
    <div class="w-full max-w-sm">
        <div class="mb-6 flex flex-col items-center gap-2 text-center">
            <span class="grid h-14 w-14 place-items-center rounded-3xl bg-brand-700 text-2xl font-black text-white">د</span>
            <h1 class="text-2xl font-bold text-stone-900">دفتر</h1>
            <p class="text-sm text-stone-500">مصروفاتك، ملاحظاتك، تذكيراتك، وكتبك في مكان واحد.</p>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200/70">
            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 px-3 py-2 text-sm text-red-700 ring-1 ring-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
