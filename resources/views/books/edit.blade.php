@extends('layouts.app')

@section('title', 'تعديل كتاب')

@section('content')
    <x-page-header title="تعديل كتاب" :subtitle="$book->title" />
    <x-card>@include('books._form')</x-card>

    <form method="POST" action="{{ route('books.destroy', $book) }}" class="mt-4"
          onsubmit="return confirm('حذف الكتاب؟')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">حذف الكتاب</button>
    </form>
@endsection
