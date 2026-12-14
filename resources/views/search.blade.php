@extends('layouts.app')

@section('title', 'بحث')

@section('content')
    <x-page-header title="نتائج البحث" :subtitle="$term !== '' ? 'عن: '.$term : 'اكتب كلمتين على الأقل.'" />

    @if (mb_strlen(trim($term)) < 2)
        <x-empty title="اكتب حاجة في خانة البحث فوق" hint="البحث بيمشي على المصروفات والملاحظات والتذكيرات والكتب والأفكار والتقديمات والاشتراكات وطلبات البيت." icon="search" />
    @elseif ($sections === [])
        <x-empty title="مفيش نتائج" :hint="'مفيش حاجة فيها «'.$term.'».'" icon="search" />
    @else
        <div class="space-y-4">
            @foreach ($sections as $section)
                <x-card :title="$section['label']">
                    <ul class="divide-y divide-stone-100">
                        @foreach ($section['items'] as $item)
                            <li>
                                <a href="{{ $item['url'] }}" class="flex items-center justify-between gap-3 py-2.5 hover:text-brand-700">
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-medium text-stone-800">{{ $item['title'] }}</span>
                                        <span class="block truncate text-xs text-stone-500">{{ $item['subtitle'] }}</span>
                                    </span>
                                    <x-icon name="arrow-left" class="h-4 w-4 shrink-0 text-stone-400" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </x-card>
            @endforeach
        </div>
    @endif
@endsection
