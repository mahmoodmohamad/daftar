@extends('layouts.app')

@section('title', 'المستخدمين')

@section('content')
    <x-page-header title="المستخدمين" subtitle="كل حساب وليه صلاحية. الحساب الموقوف مبيخشش خالص.">
        <x-slot:actions>
            <a href="{{ route('users.create') }}" class="btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> مستخدم جديد
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="space-y-3">
        @foreach ($users as $user)
            <div class="card flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="text-sm font-semibold text-stone-800">{{ $user->name }}</p>

                        @if ($user->isAdmin())
                            <span class="chip bg-brand-50 text-brand-800">أدمن</span>
                        @else
                            <span class="chip bg-stone-100 text-stone-700">مستخدم</span>
                        @endif

                        @if (! $user->is_active)
                            <span class="chip bg-red-50 text-red-700">موقوف</span>
                        @endif

                        @if ($user->id === auth()->id())
                            <span class="chip bg-stone-100 text-stone-600">ده حسابك</span>
                        @endif
                    </div>
                    <p class="mt-1 text-xs text-stone-500">{{ $user->email }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('users.edit', $user) }}" class="btn-ghost px-2.5 py-1.5 text-xs">
                        <x-icon name="pencil" class="h-4 w-4" /> تعديل
                    </a>

                    @if ($user->id !== auth()->id())
                        <form method="POST" action="{{ route('users.toggle', $user) }}"
                              onsubmit="return confirm('{{ $user->is_active ? 'إيقاف الحساب؟ مش هيعرف يدخل بعد كده.' : 'تفعيل الحساب؟' }}')">
                            @csrf
                            <button type="submit" class="{{ $user->is_active ? 'btn-danger' : 'btn-ghost' }} px-2.5 py-1.5 text-xs">
                                {{ $user->is_active ? 'إيقاف' : 'تفعيل' }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection
