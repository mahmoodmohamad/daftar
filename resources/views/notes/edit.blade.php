@extends('layouts.app')

@section('title', 'تعديل ملاحظة')

@section('content')
    <x-page-header title="تعديل ملاحظة" :subtitle="$note->title" />
    <x-card>@include('notes._form')</x-card>

    <form method="POST" action="{{ route('notes.destroy', $note) }}" class="mt-4"
          onsubmit="return confirm('حذف الملاحظة؟')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">حذف الملاحظة</button>
    </form>
@endsection
