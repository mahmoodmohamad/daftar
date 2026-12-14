@extends('layouts.app')

@section('title', 'تعديل عادة')

@section('content')
    <x-page-header title="تعديل عادة" :subtitle="$habit->name" />
    <x-card>@include('habits._form')</x-card>

    <form method="POST" action="{{ route('habits.destroy', $habit) }}" class="mt-4"
          onsubmit="return confirm('حذف العادة وكل سجلها؟')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">حذف العادة</button>
    </form>
@endsection
