@extends('layouts.app')

@section('title', 'تعديل مصروف')

@section('content')
    <x-page-header title="تعديل مصروف" :subtitle="$expense->title" />

    <x-card>
        @include('expenses._form')
    </x-card>

    <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="mt-4"
          onsubmit="return confirm('متأكد إنك عايز تحذف المصروف ده؟')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">حذف المصروف</button>
    </form>
@endsection
